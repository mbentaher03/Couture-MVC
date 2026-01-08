<?php
require_once('../controllers/ClientController.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $clientCtrl = new ClientController();
    $clientId = $clientCtrl->enregistrerClient($_POST);
    header("Location: confirmation_client.php?id=" . $clientId);
    exit;
}

$types_article = ["Robe", "Jupe", "Pantalon", "Chemise", "Blouse", "Veste", "Manteau", "Costume", "Abaya", "Caftan", "Jebba", "Autre"];
$couleurs = ["Rouge", "Bleu", "Vert", "Jaune", "Noir", "Blanc", "Rose", "Violet", "Orange", "Marron", "Gris", "Beige", "Multicolor"];

$page_title = "Register New Client";
$background_image = "men-section.jpg";
ob_start();
?>

<div class="form-container">
    <h1 class="page-title">Enregistrer Nouveau Client</h1>

    <form action="" method="POST">
        <table class="table-form">
            <tr>
                <td width="30%">Nom :</td>
                <td><input type="text" name="nom" required></td>
            </tr>
            <tr>
                <td>Prénom :</td>
                <td><input type="text" name="prenom" required></td>
            </tr>
            <tr>
                <td>Téléphone :</td>
                <td><input type="tel" name="telephone" required></td>
            </tr>
            <tr>
                <td>Email :</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>
                <td>Adresse :</td>
                <td><textarea name="adresse" rows="3"></textarea></td>
            </tr>
            <tr>
                <td>Type d'Article :</td>
                <td>
                    <select name="type_article" required>
                        <option value="">Choisir le type</option>
                        <?php foreach ($types_article as $type): ?>
                            <option value="<?= $type ?>"><?= $type ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Couleur Préférée :</td>
                <td>
                    <select name="couleur_preferee">
                        <option value="">Choisir la couleur</option>
                        <?php foreach ($couleurs as $couleur): ?>
                            <option value="<?= $couleur ?>"><?= $couleur ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Prix (DH) :</td>
                <td><input type="number" name="prix" step="0.01" required></td>
            </tr>
            <tr>
                <td>Apporte son tissu ?</td>
                <td>
                    <select name="apporte_tissu" required>
                        <option value="non">Non</option>
                        <option value="oui">Oui</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Date d'Inscription :</td>
                <td><input type="date" name="date_inscription" required></td>
            </tr>
        </table>

        <button type="submit" class="btn-submit">Enregistrer Client</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include('template.php');
?>