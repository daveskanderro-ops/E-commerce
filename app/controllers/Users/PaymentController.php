<?php

require_once __DIR__."/../../models/Users/UsersModel.php";
use App\Models\Users\UsersModel;
class PaymentController{
    private UsersModel $usersModel;
    private int $userId;
    public function __construct() {
        $this->usersModel = new UsersModel();
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] :0;
    }

    public function index():void{
        if(empty($this->userId)) {
            header("Location: /public/index.php?page=users/login");
            exit;
        }
        $chosen = array_filter(array_map('intval', explode(',', $_GET['items'] ?? '')));
        $items = array_values(array_filter(
            $this->usersModel->get_cart_items($this->userId),
            fn($item) => in_array((int)$item['product_id'], $chosen, true)
        ));
        $_SESSION['checkout_items'] = array_map(fn($item) => (int)$item['product_id'], $items);
        if(empty($items)) {
            header("Location: /public/index.php?page=cart");
            exit;
        }
        $totalAmount = array_sum(array_column($items, 'subtotal'));
        $cartCount = $this->usersModel->cart_count($this->userId);
        $pageTitle = 'Payment';
        require_once __DIR__.'/../../views/Users/payment_form.php';
    }
}
