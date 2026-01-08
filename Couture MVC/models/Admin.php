<?php
require_once('../database/config.php');

class Admin extends Connexion {

    public function __construct() {
        parent::__construct(); // This will set up $this->pdo
    }

    // This function goes to the database and finds the admin
    public function getAdmin($id) {
        $sql = "SELECT * FROM admin WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();  // returns the admin row
    }
}
?>