<?php
use App\Models\Users\UsersModel;
require_once __DIR__ . "/../../models/Users/UsersModel.php";

class CartController
{
    private UsersModel $usersmodel;
    public function __construct()
    {
        $this->usersmodel = new UsersModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->index();
            return;
        }
        switch ($_POST['action'] ?? '') {
            case 'add':
                $this->addItem();
                break;
            case 'update':
                $this->updateQuantity();
                break;
            case 'remove':
                $this->removeItem();
                break;
            case 'remove_selected':
                $this->removeSelected();
                break;
            case 'clear':
                $this->clearCart();
                break;
            default:
                $this->json(['success' => false, 'message' => 'Unknown action'], 400);
        }
    }

    public function index(): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $_SESSION['error'] = "Please log in to see your cart";
            header("Location:/public/index.php?page=users/login");
            exit;
        }
        $items = $this->usersmodel->get_cart_items($userId);
        $total = array_sum(array_column($items, 'subtotal'));
        $cartCount = $this->usersmodel->cart_count($userId);
        require_once __DIR__ . '/../../views/Users/cart.php';
    }

    private function addItem(): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->json(['success' => false, 'message' => 'Please log in to add items to your cart'], 401);
        }
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($productId <= 0 || !$this->usersmodel->product_exists($productId)) {
            $this->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        if ($quantity < 1 || $quantity > 99) {
            $this->json(['success' => false, 'message' => 'Quantity must be between 1 and 99'], 422);
        }
        $inCart = $this->usersmodel->check_cart_for_quantity($userId, $productId);
        if ($inCart) {
            $newQuantity = (int) $inCart[0]['quantity'] + $quantity;
            $ok = $this->usersmodel->update_cart_quantity($productId, $userId, $newQuantity);
        } else {
            $newQuantity = $quantity;
            $ok = $this->usersmodel->add_to_cart($productId, $userId, $quantity);
        }
        $this->json([
            'success' => $ok,
            'quantity' => $newQuantity,
            'cart_count' => $this->usersmodel->cart_count($userId),
        ], $ok ? 200 : 500);
    }

    private function updateQuantity(): void
    {
        $userId = $this->requireUser();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($quantity < 1 || $quantity > 99) {
            $this->json(['success' => false, 'message' => 'Quantity must be between 1 and 99'], 422);
        }
        if (!$this->usersmodel->check_cart_for_quantity($userId, $productId)) {
            $this->json(['success' => false, 'message' => 'This item is not in your cart'], 404);
        }
        $ok = $this->usersmodel->update_cart_quantity($productId, $userId, $quantity);
        $this->json(['success' => $ok, 'cart_count' => $this->usersmodel->cart_count($userId)], $ok ? 200 : 500);
    }

    private function removeItem(): void
    {
        $userId = $this->requireUser();
        $productId = (int) ($_POST['product_id'] ?? 0);
        if (!$this->usersmodel->remove_cart_item($userId, $productId)) {
            $this->json(['success' => false, 'message' => 'This item is not in your cart'], 404);
        }
        $this->json(['success' => true, 'cart_count' => $this->usersmodel->cart_count($userId)]);
    }

    private function removeSelected(): void
    {
        $userId = $this->requireUser();
        $ids = array_filter(array_map('intval', (array) ($_POST['product_ids'] ?? [])), fn($id) => $id > 0);
        if (!$ids) {
            $this->json(['success' => false, 'message' => 'No items selected'], 422);
        }
        foreach ($ids as $productId) {
            $this->usersmodel->remove_cart_item($userId, $productId);
        }
        $this->json(['success' => true, 'cart_count' => $this->usersmodel->cart_count($userId)]);
    }

    private function clearCart(): void
    {
        $userId = $this->requireUser();
        $ok = $this->usersmodel->clear_cart($userId);
        $this->json(['success' => $ok, 'cart_count' => 0], $ok ? 200 : 500);
    }

    private function requireUser(): int
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->json(['success' => false, 'message' => 'Please log in first'], 401);
        }
        return $userId;
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}