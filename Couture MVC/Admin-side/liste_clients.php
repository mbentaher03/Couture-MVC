<?php
require_once('../controllers/ClientController.php');
$clientCtrl = new ClientController();
$res = $clientCtrl->liste();

$page_title = "Liste des Clients";
$background_image = "men-section.jpg";
ob_start();
?>

<div class="form-container">
    <h1 class="page-title">👥 Liste des Clients</h1>
    <p class="text-center mb-4" style="color: #666; font-size: 1.1rem;">Gestion complète de votre base de clients</p>

    <!-- Statistics -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number"><?= count($res) ?></div>
                <div class="stats-label">Total Clients</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number"><?= count(array_unique(array_column($res, 'type_article'))) ?></div>
                <div class="stats-label">Types d'Articles</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">DH <?= array_sum(array_column($res, 'prix')) ?></div>
                <div class="stats-label">Chiffre Total</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number"><?= count(array_filter($res, function($client) { return $client['apporte_tissu'] == 'oui'; })) ?></div>
                <div class="stats-label">Apportent Tissu</div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-section mb-4">
        <form action="resultat_recherche_client.php" method="POST" class="row g-3 align-items-center">
            <div class="col-md-8">
                <input type="text" name="keyword" class="form-control" placeholder="🔍 Rechercher par nom, prénom ou email...">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn-submit">Rechercher</button>
                <a href="enregistrer_client.php" class="btn-submit" style="background: #27ae60; margin-top: 10px; display: block;">➕ Nouveau Client</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover" style="background: white; border-radius: 10px; overflow: hidden;">
            <thead style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Type Article</th>
                    <th>Prix (DH)</th>
                    <th>Apporte Tissu</th>
                    <th>Date Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (is_array($res) && count($res) > 0): ?>
                    <?php foreach ($res as $row): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td><strong>#<?= $row['id'] ?></strong></td>
                            <td><?= $row['nom'] ?></td>
                            <td><?= $row['prenom'] ?></td>
                            <td><?= $row['telephone'] ?></td>
                            <td><?= $row['email'] ?: 'N/A' ?></td>
                            <td><?= $row['type_article'] ?></td>
                            <td><strong><?= $row['prix'] ?> DH</strong></td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 4px; background: <?= $row['apporte_tissu'] == 'oui' ? '#27ae60' : '#e74c3c' ?>; color: white; font-size: 0.8rem;">
                                    <?= $row['apporte_tissu'] == 'oui' ? 'Oui' : 'Non' ?>
                                </span>
                            </td>
                            <td><?= $row['date_inscription'] ?></td>
                            <td>
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <a href="modif_client.php?id=<?= $row['id'] ?>" style="padding: 6px 12px; background: #3498db; color: white; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">Modifier</a>
                                    <a href="supprimer_client.php?id=<?= $row['id'] ?>" style="padding: 6px 12px; background: #e74c3c; color: white; border-radius: 4px; text-decoration: none; font-size: 0.8rem;" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center py-4" style="color: #999;">
                            Aucun client trouvé
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn-submit" style="text-decoration: none; display: inline-block; text-align: center; width: auto; padding: 10px 30px;">
            Retour au Dashboard
        </a>
    </div>
</div>

<style>
.stats-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}

.stats-number {
    font-size: 2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
}

.stats-label {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.search-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.table th {
    padding: 15px;
    font-weight: 500;
}

.table td {
    padding: 12px;
    vertical-align: middle;
}
</style>

<?php
$content = ob_get_clean();
include('template.php');
?>