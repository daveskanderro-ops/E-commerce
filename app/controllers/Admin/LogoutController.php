<?php
require_once __DIR__."/../../models/Admin/AdminModel.php";

class LogoutController {
    private AdminModel $model;
    public function __construct() {
        $this->model = new AdminModel();
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function logout(): void{
        unset($_SESSION['admin']);
        session_regenerate_id(true);
        header("Location:/public/index.php?page=admin/login");
        exit;
    }
}