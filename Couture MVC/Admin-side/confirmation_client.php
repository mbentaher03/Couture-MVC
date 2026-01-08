<?php
require_once('../controllers/ClientController.php');

if (!isset($_GET['id'])) {
    header("Location: enregistrer_client.php");
    exit;
}

$clientId = $_GET['id'];
$clientCtrl = new ClientController();
$client = $clientCtrl->getClient($clientId);

if (!$client) {
    header("Location: enregistrer_client.php");
    exit;
}

$page_title = "Client Confirmation";
$background_image = "men-section.jpg";
ob_start();
?>

<div class="form-container">
    <div class="text-center mb-4">
        <div style="font-size: 4rem; color: #4CAF50; margin-bottom: 20px;">✅</div>
        <h1 class="page-title" style="color: #4CAF50;">Client Enregistré avec Succès!</h1>
    </div>

    <div style="background: #f8f9fa; padding: 30px; border-radius: 15px; margin-bottom: 30px;">
        <table class="table-form">
            <tr>
                <td width="40%"><strong>ID Client:</strong></td>
                <td>#<?= $client['id'] ?></td>
            </tr>
            <tr>
                <td><strong>Nom Complet:</strong></td>
                <td><?= $client['nom'] ?> <?= $client['prenom'] ?></td>
            </tr>
            <tr>
                <td><strong>Téléphone:</strong></td>
                <td><?= $client['telephone'] ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?= $client['email'] ?: 'Non spécifié' ?></td>
            </tr>
            <tr>
                <td><strong>Adresse:</strong></td>
                <td><?= $client['adresse'] ?: 'Non spécifiée' ?></td>
            </tr>
            <tr>
                <td><strong>Type d'Article:</strong></td>
                <td><?= $client['type_article'] ?></td>
            </tr>
            <tr>
                <td><strong>Couleur Préférée:</strong></td>
                <td><?= $client['couleur_preferee'] ?: 'Non spécifiée' ?></td>
            </tr>
            <tr>
                <td><strong>Prix:</strong></td>
                <td><?= $client['prix'] ?> DH</td>
            </tr>
            <tr>
                <td><strong>Apporte Tissu:</strong></td>
                <td><?= $client['apporte_tissu'] == 'oui' ? '✅ Oui' : '❌ Non' ?></td>
            </tr>
            <tr>
                <td><strong>Date d'Inscription:</strong></td>
                <td><?= $client['date_inscription'] ?></td>
            </tr>
        </table>
    </div>

    <div class="text-center">
        <a href="dashboard.php" class="btn-submit" style="text-decoration: none; display: inline-block; text-align: center; width: auto; padding: 10px 30px; margin-right: 10px;">
            Retour au Dashboard
        </a>
        <a href="liste_clients.php" class="btn-submit" style="text-decoration: none; display: inline-block; text-align: center; width: auto; padding: 10px 30px; background: #3498db;">
            Voir tous les Clients
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
include('template.php');
?>