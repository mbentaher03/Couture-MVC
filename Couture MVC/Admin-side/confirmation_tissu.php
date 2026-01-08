<?php
require_once('../controllers/TissuController.php');

if (!isset($_GET['id'])) {
    header("Location: enregistrer_tissu.php");
    exit;
}

$tissuId = $_GET['id'];
$tissuCtrl = new TissuController();
$tissu = $tissuCtrl->getTissu($tissuId);

if (!$tissu) {
    header("Location: enregistrer_tissu.php");
    exit;
}

$page_title = "Tissu Confirmation";
$background_image = "women-section.jpg";
ob_start();
?>

<div class="form-container">
    <div class="text-center mb-4">
        <div style="font-size: 4rem; color: #4CAF50; margin-bottom: 20px;">✅</div>
        <h1 class="page-title" style="color: #4CAF50;">Tissu Enregistré avec Succès!</h1>
    </div>

    <div style="background: #f8f9fa; padding: 30px; border-radius: 15px; margin-bottom: 30px;">
        <table class="table-form">
            <tr>
                <td width="40%"><strong>ID Tissu:</strong></td>
                <td>#<?= $tissu['id'] ?></td>
            </tr>
            <tr>
                <td><strong>Nom Complet:</strong></td>
                <td><?= $tissu['nom'] ?> <?= $tissu['prenom'] ?></td>
            </tr>
            <tr>
                <td><strong>Client ID:</strong></td>
                <td><?= $tissu['client_id'] ?></td>
            </tr>
            <tr>
                <td><strong>Source:</strong></td>
                <td><?= $tissu['source'] == 'client' ? 'Tissu du Client' : 'Admin achètera' ?></td>
            </tr>
            <tr>
                <td><strong>Type de Tissu:</strong></td>
                <td><?= $tissu['type_tissu'] ?></td>
            </tr>
            <tr>
                <td><strong>Couleur:</strong></td>
                <td><?= $tissu['couleur'] ?></td>
            </tr>
            <tr>
                <td><strong>Quantité:</strong></td>
                <td><?= $tissu['quantite'] ?> mètres</td>
            </tr>
            <tr>
                <td><strong>Date de Dépôt:</strong></td>
                <td><?= $tissu['date_depot'] ?></td>
            </tr>
        </table>
    </div>

    <a href="dashboard.php" class="btn-submit" style="text-decoration: none; display: inline-block; text-align: center;">
        Retour au Dashboard
    </a>
</div>

<?php
$content = ob_get_clean();
include('template.php');
?>