<?php
class UserController {
    private $model;

    public function __construct($db) {
        require_once dirname(__DIR__) . "/models/User.php";
        $this->model = new User($db);
    }

    public function authentication($data) {
        $user_data = $this->model->login(trim($data['username']));
        
        if ($user_data) {
            if (password_verify(trim($data['password']), $user_data['password'])) {
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['is_logged_in'] = true;
                $_SESSION['user_id'] = $user_data['id'];
                $_SESSION['username'] = $user_data['username'];
                return true;
            }
        }
        return false;
    }
}