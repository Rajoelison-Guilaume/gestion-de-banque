<!-- <?php
// Redirige vers la page des clients par défaut
// header('Location: views/clients.php');
// exit;
// ?> -->
<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h1>Bienvenue dans la Gestion de Banque</h1>
    <p>Utilisez les liens ci-dessous pour naviguer entre les sections :</p>
    <ul>
        <li><a href="views/clients.php" class="btn btn-primary">Gérer les Clients</a></li>
        <li><a href="views/accounts.php" class="btn btn-secondary">Gérer les Comptes</a></li>
        <li><a href="views/transactions.php" class="btn btn-success">Gérer les Transactions</a></li>
    </ul>
</div>

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!-- filepath: c:\wamp64\www\gestion-de-banque\index.php -->
<?php

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'database/connection.php';

// Récupérer des statistiques pour le tableau de bord
$totalClients = $pdo->query("SELECT COUNT(*) FROM CLIENT")->fetchColumn();
$totalAccounts = $pdo->query("SELECT COUNT(*) FROM ACCOUNT")->fetchColumn();
$totalTransactions = $pdo->query("SELECT COUNT(*) FROM TRANSACTION")->fetchColumn();
?>

<div class="container mt-5">
    <h1>Tableau de Bord</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Clients</h5>
                    <p class="card-text"><?= $totalClients ?> clients enregistrés</p>
                    <a href="views/clients.php" class="btn btn-light">Voir les clients</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Comptes</h5>
                    <p class="card-text"><?= $totalAccounts ?> comptes enregistrés</p>
                    <a href="views/accounts.php" class="btn btn-light">Voir les comptes</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Transactions</h5>
                    <p class="card-text"><?= $totalTransactions ?> transactions enregistrées</p>
                    <a href="views/transactions.php" class="btn btn-light">Voir les transactions</a>
                </div>
            </div>
        </div>
    </div>
    <a href="logout.php" class="btn btn-danger">Se déconnecter</a>
</div>

<?php include 'includes/footer.php'; ?>