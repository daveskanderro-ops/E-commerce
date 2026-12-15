<?php
use App\Models\Users\UsersModel;
    require_once __DIR__ . "/../../models/Users/UsersModel.php";

    class RegisterController
    {
        private UsersModel $usersmodel;
        public function __construct()
        {
            $this->usersmodel = new UsersModel();
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        }

        public function register() {
            $action = isset($_POST['action']) ? $_POST['action']:'';
            if($action === 'sign up') {
                if(!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])){
                    $_SESSION['error'] = "Invalid form submission";
                    header("Location:/public/index.php?page=users/register");
                exit;
                
            }
            $login = trim($_POST['login'] ?? '');
            $name = trim($_POST['name'] ??'');
            $email = filter_var($_POST['email']?? '', FILTER_SANITIZE_EMAIL);
            $pass = trim($_POST['pass'] ??'');
            $conf_pass = trim($_POST['conf_pass'] ??'');
            if(empty($name) || empty($login) || empty($pass) || empty($conf_pass)) {
                $_SESSION['error'] = "Please fill all fields";
                header("Location:public/index.php?page=users/register");
                exit;
            }
              if($pass !== $conf_pass) {
                $_SESSION['error'] = "Password does not match";
                header("Location:public/index.php?page=users/register");
                exit;
            }
            if($this->usersmodel->check_email($email) > 0) {
                $_SESSION['error'] = 'Account with this email already exists';
                header("Location:/public/index.php?page=users/register");
                exit;
            }
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            try{
                $add_user = $this->usersmodel->add_users($name, $login, $hashed_pass, $email);
                if($add_user) {
                    unset($_SESSION['csrf_token']);
                    $_SESSION['success'] = 'registration completed successfully.';
                    header('Location:public/index.php?page=users/register');
                    exit;
                }else {
                    $_SESSION['error'] = 'Failed to register.';
                    header("Location:public/index.php?page=users/login");
                    exit;
                }
            } catch(\Exeption $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location:public/index.php?page=users/register');
                exit;
            }
         }
    }
}

