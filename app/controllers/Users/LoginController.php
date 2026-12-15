<?php
use App\Models\Users\UsersModel;
require_once __DIR__ . "/../../models/Users/UsersModel.php";

class LoginController
{
    private UsersModel $usersmodel;
    public function __construct()
    {
        $this->usersmodel = new UsersModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login()
    {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        if ($action === 'sign in') {
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
                $_SESSION['error'] = "Invalid form submission";
                header("Location:/public/index.php?page=users/login");
                exit;

            }
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $pass = $_POST['pass'] ?? '';
            if (empty($email) || empty($pass)) {
                $_SESSION['error'] = "Please fill all fields";
                header("Location:/public/index.php?page=users/login");
                exit;
            }
            $user = $this->usersmodel->check_login($email, $pass);
            if (!$user) {
                $_SESSION['error'] = "Wrong login or password";
                header("Location:/public/index.php?page=users/login");
                exit;
            }
            session_regenerate_id(true);
            if (isset($_POST['ischecked'])) {
                setcookie('user_id', $user['id'], [
                    'expires' => time() + (86400 * 30),
                    'path' => '/',
                    'httponly' => true
                ]);
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            unset($_SESSION['csrf_token']);
            header("Location:/public/index.php?page=home");
            exit;

        }
    }
}