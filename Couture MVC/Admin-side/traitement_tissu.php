<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Text / number fields from $_POST
    $client_id = $_POST['client_id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $source = $_POST['source'];
    $type_tissu = $_POST['type_tissu'];
    $quantite = $_POST['quantite'];
    $date_depot = $_POST['date_depot'];
    $couleur = $_POST['couleur'];

    // File upload from $_FILES
    $photoName = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        // Give the file a unique name
        $photoName = time() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photoName);
    }

    // Show results (optional, you can remove if you redirect)
    echo "<h2>Résultat success:</h2>";
    echo "<p><strong>Client ID :</strong> $client_id</p>";
    echo "<p><strong>Nom :</strong> $nom</p>";
    echo "<p><strong>Prénom :</strong> $prenom</p>";
    echo "<p><strong>Source :</strong> $source</p>";
    echo "<p><strong>Type Tissu :</strong> $type_tissu</p>";
    echo "<p><strong>Couleur :</strong> $couleur</p>";
    echo "<p><strong>Quantité :</strong> $quantite</p>";
    echo "<p><strong>Photo :</strong> $photoName</p>";
    echo "<h3><strong>Date Dépôt: $date_depot</strong></h3>";

    echo "<br><a href='dashboard.php'>Retour</a>";

} else {
    // If someone opens the page directly, go back to form
    header("Location:enregistrer.php");
    exit;
}
?>
