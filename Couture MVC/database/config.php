<?php
abstract class Connexion {
    protected $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=localhost;dbname=atelier_couture", "root", "");
    }
}
?>
