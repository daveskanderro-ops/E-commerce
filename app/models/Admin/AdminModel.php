<?php

use App\Models\Admin;

include_once __DIR__ . "/../../../config.php";
class AdminModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if ($this->conn->connect_error) {
            die("Connect failed " . $this->conn->connect_error);
        }
    }
    public function __destruct()
    {
        $this->conn->close();
    }
    public function admin(string $login, string $pass)
    {
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE login =? AND password =?");
        $stmt->bind_param('ss', $login, $pass);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->num_rows;
    }
    public function add_category(string $name)
    {
        $stmt = $this->conn->prepare("INSERT INTO categories (title) VALUES (?)");
        $stmt->bind_param('s', $name);
        $stmt->execute();

    }
    public function get_categories(): array
    {
        $res = $this->conn->query("SELECT id, title FROM categories ORDER BY id DESC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }
    public function update_category(int $id, string $name): bool
    {
        $stmt = $this->conn->prepare("UPDATE categories SET title =? WHERE id =?");
        $stmt->bind_param('si', $name, $id);
        return $stmt->execute();
    }
    public function delete_categories(array $ids): int
    {
        $ids = array_values(array_filter(array_map('intval', $ids), fn($id) => $id > 0));
        if (empty($ids)) {
            return 0;
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt->execute();
        return $stmt->affected_rows;
    }
    public function delete_category(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id =?");
        $stmt->bind_param('i', $id);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }


    public function get_products(?int $categoryId = null): array
    {
        $sql = "SELECT p.id, p.name, p.description, p.image, p.price, p.category_id, c.title AS category_title
 FROM products p LEFT JOIN categories c ON c.id = p.category_id";
        if ($categoryId !== null) {
            $stmt = $this->conn->prepare($sql . " WHERE p.category_id =? ORDER BY p.id DESC");
            $stmt->bind_param('i', $categoryId);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        return $this->conn->query($sql . " ORDER BY p.id DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function get_products_by_ids(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids), fn($id) => $id > 0));
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->conn->prepare("SELECT id, image FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function add_product(string $name, string $description, string $image, int $price, int $categoryId): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO products (name, description, image, price, category_id) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssii', $name, $description, $image, $price, $categoryId);
        return $stmt->execute();
    }
    public function update_product(int $id, string $name, string $description, int $price, int $categoryId, ?string $image = null): bool
    {
        if ($image === null) {
            $stmt = $this->conn->prepare("UPDATE products SET name =?, description =?, price =?, category_id =? WHERE id =?");
            $stmt->bind_param('ssiii', $name, $description, $price, $categoryId, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE products SET name =?, description =?, price =?, category_id =?, image =? WHERE id =?");
            $stmt->bind_param('ssiisi', $name, $description, $price, $categoryId, $image, $id);
        }
        return $stmt->execute();
    }
    public function delete_products(array $ids): int
    {
        $ids = array_values(array_filter(array_map('intval', $ids), fn($id) => $id > 0));
        if (empty($ids)) {
            return 0;
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    private function range_sql(string $column, ?int $from, ?int $to, bool $datetime = false): array
    {
        $where = [];
        $params = [];
        if ($from !== null) {
            $where[] = "$column >=?";
            $params[] = $datetime ? date('Y-m-d H:i:s', $from) : $from;
        }
        if ($to !== null) {
            $where[] = "$column <=?";
            $params[] = $datetime ? date('Y-m-d H:i:s', $to) : $to;
        }
        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    private function fetch_all_params(string $sql, array $params): array
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = implode('', array_map(fn($p) => is_int($p) ? 'i' : 's', $params));
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_dashboard_stats(?int $from, ?int $to): array
    {
        [$w, $p] = $this->range_sql('created_date', $from, $to);
        $sales = $this->fetch_all_params(
            "SELECT COALESCE(SUM(price * quantity), 0) AS revenue,
 COUNT(DISTINCT user_id, created_date) AS orders,
 COALESCE(SUM(quantity), 0) AS units,
 COUNT(DISTINCT user_id) AS buyers
 FROM orders$w",
            $p
        )[0];

        [$w, $p] = $this->range_sql('created_at', $from, $to, true);
        $newCustomers = (int) $this->fetch_all_params("SELECT COUNT(*) AS n FROM users$w", $p)[0]['n'];

        $totals = $this->conn->query(
            "SELECT (SELECT COUNT(*) FROM products) AS products,
 (SELECT COUNT(*) FROM users) AS customers"
        )->fetch_assoc();

        return [
            'revenue' => (int) $sales['revenue'],
            'orders' => (int) $sales['orders'],
            'units' => (int) $sales['units'],
            'buyers' => (int) $sales['buyers'],
            'new_customers' => $newCustomers,
            'products' => (int) $totals['products'],
            'customers' => (int) $totals['customers'],
        ];
    }

    public function get_daily_stats(?int $from, ?int $to): array
    {
        [$w, $p] = $this->range_sql('created_date', $from, $to);
        $days = [];
        foreach ($this->fetch_all_params(
            "SELECT DATE(FROM_UNIXTIME(created_date)) AS day,
 COUNT(DISTINCT user_id, created_date) AS orders,
 SUM(price * quantity) AS revenue,
 SUM(quantity) AS units
 FROM orders$w GROUP BY day",
            $p
        ) as $row) {
            $days[$row['day']] = ['day' => $row['day'], 'orders' => (int) $row['orders'], 'revenue' => (int) $row['revenue'], 'units' => (int) $row['units'], 'new_customers' => 0];
        }
        [$w, $p] = $this->range_sql('created_at', $from, $to, true);
        foreach ($this->fetch_all_params("SELECT DATE(created_at) AS day, COUNT(*) AS n FROM users$w GROUP BY day", $p) as $row) {
            $days[$row['day']] ??= ['day' => $row['day'], 'orders' => 0, 'revenue' => 0, 'units' => 0, 'new_customers' => 0];
            $days[$row['day']]['new_customers'] = (int) $row['n'];
        }
        krsort($days);
        return array_values($days);
    }

    public function get_recent_orders(int $limit = 5): array
    {
        return $this->fetch_all_params(
            "SELECT o.user_id, o.created_date, u.full_name,
 SUM(o.quantity) AS units, SUM(o.price * o.quantity) AS total
 FROM orders o LEFT JOIN users u ON u.id = o.user_id
 GROUP BY o.user_id, o.created_date, u.full_name
 ORDER BY o.created_date DESC LIMIT?",
            [$limit]
        );
    }

    public function get_recent_activity(int $limit = 6): array
    {
        return $this->fetch_all_params(
            "(SELECT 'payment' AS type, u.full_name, SUM(o.price * o.quantity) AS amount,
 FROM_UNIXTIME(o.created_date) AS happened_at
 FROM orders o LEFT JOIN users u ON u.id = o.user_id
 GROUP BY o.user_id, o.created_date, u.full_name)
 UNION ALL
 (SELECT 'signup', full_name, NULL, created_at FROM users)
 ORDER BY happened_at DESC LIMIT?",
            [$limit]
        );
    }

    public function get_customers(): array
    {
        $customers = [];
        $users = $this->conn->query(
            "SELECT id, full_name, login, email, created_at FROM users ORDER BY id DESC"
        )->fetch_all(MYSQLI_ASSOC);
        foreach ($users as $u) {
            $customers[$u['id']] = $u + ['orders' => [], 'total_paid' => 0, 'units' => 0];
        }
        $rows = $this->conn->query(
            "SELECT o.user_id, o.created_date, p.name AS product, o.quantity, o.price
 FROM orders o LEFT JOIN products p ON p.id = o.prod_id
 ORDER BY o.created_date DESC, o.id"
        )->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as $r) {
            $uid = $r['user_id'];
            if (!isset($customers[$uid])) {
                continue;
            }
            $key = $r['created_date'];
            $customers[$uid]['orders'][$key] ??= ['date' => (int) $key, 'total' => 0, 'items' => []];
            $line = (int) $r['price'] * (int) $r['quantity'];
            $customers[$uid]['orders'][$key]['total'] += $line;
            $customers[$uid]['orders'][$key]['items'][] = [
                'product' => $r['product'] ?? 'Deleted product',
                'quantity' => (int) $r['quantity'],
                'price' => (int) $r['price'],
            ];
            $customers[$uid]['total_paid'] += $line;
            $customers[$uid]['units'] += (int) $r['quantity'];
        }
        return array_values($customers);
    }
}
