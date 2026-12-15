<?php
use App\Models\Users\UsersModel;
require_once __DIR__ . "/../../models/Users/UsersModel.php";

class HomeController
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
        $categories = $this->usersmodel->get_categories();
        $cartCount = isset($_SESSION['user_id']) ? $this->usersmodel->cart_count((int)$_SESSION['user_id']) : 0;
        require_once __DIR__ . '/../../views/Users/home.php';
    }
}
