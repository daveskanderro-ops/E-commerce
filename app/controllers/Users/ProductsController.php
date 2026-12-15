<?php
use App\Models\Users\UsersModel;
require_once __DIR__ . "/../../models/Users/UsersModel.php";

class ProductsController
{
    private UsersModel $usersmodel;
    public function __construct()
    {
        $this->usersmodel = new UsersModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index(): void
    {
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $category = $categoryId > 0 ? $this->usersmodel->get_category($categoryId) : null;
        if ($category === null) {
            header("Location:/public/index.php?page=home");
            exit;
        }
        $products = $this->usersmodel->get_products_by_category($categoryId);
        $cartCount = isset($_SESSION['user_id']) ? $this->usersmodel->cart_count((int)$_SESSION['user_id']) : 0;
        $cartQuantities = isset($_SESSION['user_id']) ? $this->usersmodel->get_cart_quantities((int)$_SESSION['user_id']) : [];
        require_once __DIR__ . '/../../views/Users/products.php';
    }
}
