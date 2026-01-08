<?php
require_once('../controllers/TissuController.php');
require_once('../models/Tissu.php');

$tc = new TissuController();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $row = $tc->getTissu($id);
}

// Define tissue types for dropdown
$types_tissu = [
    "Coton",
    "Soie", 
    "Laine",
    "Lin",
    "Dentelle",
    "Satin",
    "Crêpe",
    "Jersey",
    "Velours",
    "Denim",
    "Tulle",
    "Organza",
    "Chiffon",
    "Georgette",
    "Polaire",
    "Flanelle",
    "Tweed",
    "Gabardine",
    "Broderie"
];

$page_title = "Modifier Tissu";
$background_image = "women-section.jpg";
ob_start();
?>

<div class="form-container">
    <h1 class="page-title">✏️ Modifier le Tissu</h1>
    <p class="text-center mb-4" style="color: #666; font-size: 1.1rem;">Modifier les informations du tissu #<?= $row['id'] ?></p>

    <form action="modif_tissu.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <table class="table-form">
            <tr>
                <td width="30%">Nom :</td>
                <td><input type="text" name="nom" value="<?= $row['nom'] ?>" required></td>
            </tr>
            <tr>
                <td>Prénom :</td>
                <td><input type="text" name="prenom" value="<?= $row['prenom'] ?>" required></td>
            </tr>
            <tr>
                <td>Client ID :</td>
                <td><input type="number" name="client_id" value="<?= $row['client_id'] ?>" required></td>
            </tr>
            <tr>
                <td>Source du Tissu :</td>
                <td>
                    <select name="source" required>
                        <option value="client" <?= $row['source'] == 'client' ? 'selected' : '' ?>>Tissu du Client</option>
                        <option value="admin" <?= $row['source'] == 'admin' ? 'selected' : '' ?>>Admin achètera le tissu</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Type de Tissu :</td>
                <td>
                    <select name="type_tissu" required>
                        <option value="">Choisir le type de tissu</option>
                        <?php foreach ($types_tissu as $type): ?>
                            <option value="<?= $type ?>" <?= $row['type_tissu'] == $type ? 'selected' : '' ?>>
                                <?= $type ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Couleur :</td>
                <td><input type="text" name="couleur" value="<?= $row['couleur'] ?>" required></td>
            </tr>
            <tr>
                <td>Quantité (m) :</td>
                <td><input type="number" step="1" name="quantite" value="<?= $row['quantite'] ?>" required></td>
            </tr>
            <tr>
                <td>Date Dépôt :</td>
                <td><input type="date" name="date_depot" value="<?= $row['date_depot'] ?>" required></td>
            </tr>
        </table>

        <div class="text-center mt-4">
            <button type="submit" name="update" class="btn-submit" style="width: auto; padding: 12px 40px; margin-right: 10px;">
                💾 Enregistrer les Modifications
            </button>
            <a href="stock.php" class="btn-submit" style="background: #6c757d; text-decoration: none; display: inline-block; width: auto; padding: 12px 30px;">
                ↩️ Annuler
            </a>
        </div>
    </form>

    <?php if (isset($_POST['update'])): ?>
        <div class="alert alert-success mt-4" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb;">
            ✅ Les modifications ont été enregistrées avec succès!
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();

// Handle form submission
if (isset($_POST['update'])) {
    $tissu = new Tissu();
    $tissu->setId($_POST['id']);
    $tissu->setNom($_POST['nom']);
    $tissu->setPrenom($_POST['prenom']);
    $tissu->setClientId($_POST['client_id']);
    $tissu->setSource($_POST['source']);
    $tissu->setType($_POST['type_tissu']);
    $tissu->setCouleur($_POST['couleur']);
    $tissu->setQuantite($_POST['quantite']);
    $tissu->setDateDepot($_POST['date_depot']);

    $tc->modifier($tissu);
    
    // Refresh the data after update
    $row = $tc->getTissu($_POST['id']);
    
    // Show success message
    echo "<script>
        setTimeout(function() {
            window.location.href = 'stock.php';
        }, 2000);
    </script>";
}

include('template.php');
?>