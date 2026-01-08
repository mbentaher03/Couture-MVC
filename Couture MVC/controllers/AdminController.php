<?php
session_start();
require_once('../models/Admin.php');

class AdminController {

    public function login($id, $password) {

        $model = new Admin();
        $admin = $model->getAdmin($id);

        if ($admin && $admin['password'] == $password) {
            $_SESSION['id'] = $admin['id'];
            header("Location: ../Admin-side/dashboard.php");
            exit;
        } else {
            echo "Wrong ID or password";
        }
    }
}
