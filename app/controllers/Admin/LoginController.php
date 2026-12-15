<?php
require_once __DIR__ ."/../../models/Admin/AdminModel.php";

class LoginController{
    private AdminModel $model;

    public function __construct() {
        $this->model = new AdminModel();
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login(): void{
        if($_SERVER['REQUEST_METHOD'] !=="POST") {
            header("Location:/public/index.php?page=admin/login");
            exit;
        }
        $login = $_POST['login'] ??'';
        $password = $_POST['password'] ?? '';
        if(empty($login) || empty($password)) {
            $_SESSION['error'] = "Please fill all the fields";
            header("Location:/public/index.php?page=admin/login");
            exit;

        }

        $count = $this->model->admin($login, $password);
        if($count > 0) {
            $_SESSION['admin'] = $login;
            header("Location:/public/index.php?page=admin/dashboard");
            exit;
        }else{
            $_SESSION['error'] = "Wrong username or password";
            header("Location:/public/index.php?page=admin/login");
            exit;
        }
    }
}