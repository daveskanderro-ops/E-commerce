<?php
use App\Models\Users\UsersModel;
    require_once __DIR__ . "/../../models/Users/UsersModel.php";

    class LogoutController
    {
        private UsersModel $usersmodel;
        public function __construct()
        {
            $this->usersmodel = new UsersModel();
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        }

        public function logout() {
                 session_unset();
                 session_destroy();
                 header("Location:/public/index.php?page=users/login");
                 exit;

        }
    }