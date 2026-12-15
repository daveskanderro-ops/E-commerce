<?php

namespace App\Models\Users;

include_once __DIR__ . "/../../../config.php";
class UsersModel
{
    public $conn;
    public function __construct()
    {
        
        $this->conn = new \mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if ($this->conn->connect_error) {
            die("Connect failed " . $this->conn->connect_error);
        }
    }
    public function __destruct()
    {
        $this->conn->close();
    }
    public function add_users($name, $login, $hash_pass, $email) {
        $stmt = $this->conn->prepare("INSERT INTO users(full_name, login, password, email) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $login, $hash_pass, $email);
        return $stmt->execute();
    }

     public function check_email($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email =?"); 
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows;
    }

       public function check_login($email, $pass) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email =?"); 
        $stmt->bind_param('s', $email);
        $stmt->execute();
     $res = $stmt->get_result();
     $user = $res->fetch_assoc();
     if($user && password_verify($pass, $user['password'])) {
        return $user;
     }
     return null;
    }

    public function get_categories(): array
    {
        $res = $this->conn->query("SELECT id, title FROM categories ORDER BY title");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function get_category(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, title FROM categories WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function get_products_by_category(int $categoryId): array
    {
        $stmt = $this->conn->prepare("SELECT id, name, description, image, price FROM products WHERE category_id = ? ORDER BY id DESC");
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function add_to_cart($product_id,$user_id,$quantity){
        $stmt = $this->conn->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES(?,?,?)");
        $stmt->bind_param('iii',$user_id,$product_id,$quantity);
        return $stmt->execute();
    }
    public function check_cart_for_quantity(int $user_id,int $id){
        $stmt = $this->conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id=?");
        $stmt->bind_param('ii',$user_id,$id);
        $stmt->execute();
        $result= $stmt->get_result();
        $res = $result->fetch_all(MYSQLI_ASSOC);
        if($res){
            return $res;
        }else{
            return 0;
        }
    }
    public function update_cart_quantity($id,$user_id,$quantity){
        $stmt = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE user_id =? AND product_id=?");
        $stmt->bind_param('iii',$quantity,$user_id,$id);
        return $stmt->execute();
    }

    public function product_exists(int $productId): bool
    {
        $stmt = $this->conn->prepare("SELECT 1 FROM products WHERE id = ?");
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function cart_count(int $userId): int
    {
        $stmt = $this->conn->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_row()[0];
    }

    public function get_cart_items(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT p.id, p.name, p.image, p.price, c.quantity, c.product_id, c.id AS cart_id, c.user_id,
                    p.price * c.quantity AS subtotal
             FROM cart c JOIN products p ON p.id = c.product_id
             WHERE c.user_id = ? ORDER BY c.id DESC"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_product_by_id(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT id, name, description, image, price, category_id FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function get_cart_quantities(int $userId): array
    {
        $stmt = $this->conn->prepare("SELECT product_id, quantity FROM cart WHERE user_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'quantity', 'product_id');
    }

    public function clear_cart(int $userId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param('i', $userId);
        return $stmt->execute();
    }

    public function remove_cart_item(int $userId, int $productId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function get_orders(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT o.id, o.prod_id, o.quantity, o.price, o.price * o.quantity AS subtotal, o.created_date,
                    p.name, p.image
             FROM orders o LEFT JOIN products p ON p.id = o.prod_id
             WHERE o.user_id = ?
             ORDER BY o.created_date DESC, o.id"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function place_order(int $userId, array $items): bool
    {
        $this->conn->begin_transaction();
        try {
            $now = time();
            $stmt = $this->conn->prepare("INSERT INTO orders (user_id, prod_id, quantity, price, created_date) VALUES (?, ?, ?, ?, ?)");
            foreach ($items as $item) {
                $productId = (int)$item['product_id'];
                $quantity = (int)$item['quantity'];
                $price = (int)$item['price'];
                $stmt->bind_param('iiiii', $userId, $productId, $quantity, $price, $now);
                $stmt->execute();
            }
            $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            foreach ($items as $item) {
                $productId = (int)$item['product_id'];
                $stmt->bind_param('ii', $userId, $productId);
                $stmt->execute();
            }
            $this->conn->commit();
            return true;
        } catch (\Throwable $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
