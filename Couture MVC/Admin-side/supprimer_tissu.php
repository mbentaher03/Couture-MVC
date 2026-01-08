<?php
require_once('../controllers/TissuController.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $tc = new TissuController();
    $tc->supprimer($id); // call delete function
}

header("Location: stock.php"); // go back to the stock page
exit;
?>
