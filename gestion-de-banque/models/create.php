<?php
include '../models/ClientController.php';
include '../models/AccountController.php';
include '../models/TransactionController.php';
include '../database/connection.php';

// Déterminer le type d'entité à créer
$type = $_GET['type'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($type === 'client') {
            // Création d'un client
            ClientController::createClient($_POST['name'], $_POST['email'], $_POST['phone']);
            header('Location: ../views/clients.php');
            exit;
        } elseif ($type === 'account') {
            // Création d'un compte
            AccountController::createAccount($_POST['client_id'], $_POST['balance']);
            header('Location: ../views/accounts.php');
            exit;
        } elseif ($type === 'transaction') {
            // Création d'une transaction
            TransactionController::createTransaction($_POST['account_id'], $_POST['amount'], $_POST['type']);
            header('Location: ../views/transactions.php');
            exit;
        } else {
            throw new Exception("Type d'entité non valide.");
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer <?= ucfirst($type) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Créer <?= ucfirst($type) ?></h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Formulaire pour créer un client -->
        <?php if ($type === 'client'): ?>
        <form method="POST" class="shadow p-4 rounded bg-light">
            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Entrez le nom" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Entrez l'email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Entrez le numéro de téléphone">
            </div>
            <button type="submit" class="btn btn-primary w-100">Créer</button>
        </form>
        <?php endif; ?>

        <!-- Formulaire pour créer un compte -->
        <?php if ($type === 'account'): ?>
        <form method="POST" class="shadow p-4 rounded bg-light">
            <div class="mb-3">
                <label for="client_id" class="form-label">Client ID</label>
                <input type="number" class="form-control" id="client_id" name="client_id" placeholder="Entrez l'ID du client" required>
            </div>
            <div class="mb-3">
                <label for="balance" class="form-label">Solde</label>
                <input type="number" step="0.01" class="form-control" id="balance" name="balance" placeholder="Entrez le solde" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Créer</button>
        </form>
        <?php endif; ?>

        <!-- Formulaire pour créer une transaction -->
        <?php if ($type === 'transaction'): ?>
        <form method="POST" class="shadow p-4 rounded bg-light">
            <div class="mb-3">
                <label for="account_id" class="form-label">Compte ID</label>
                <input type="number" class="form-control" id="account_id" name="account_id" placeholder="Entrez l'ID du compte" required>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Montant</label>
                <input type="number" step="0.01" class="form-control" id="amount" name="amount" placeholder="Entrez le montant" required>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="credit">Dépôt</option>
                    <option value="debit">Retrait</option>
                    <option value="transfer">Transfert</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Créer</button>
        </form>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="../views/<?= $type ?>s.php" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>