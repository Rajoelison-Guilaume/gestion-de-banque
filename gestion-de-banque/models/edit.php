<?php
include '../models/ClientController.php';
include '../models/AccountController.php';
include '../models/TransactionController.php';

// Récupérer les paramètres de l'URL
$type = $_GET['type'] ?? null;
$id = $_GET['id'] ?? null;

if (!$type || !$id) {
    die("Type ou ID manquant.");
}

// Gestion des entités
if ($type === 'client') {
    // Récupérer les informations du client
    $client = ClientController::getClientById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        ClientController::updateClient($id, $_POST['name'], $_POST['email'], $_POST['phone']);
        header('Location: ../views/clients.php');
        exit;
    }
} elseif ($type === 'account') {
    // Récupérer les informations du compte
    $account = AccountController::getAccountById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        AccountController::updateAccount($id, $_POST['balance']);
        header('Location: ../views/accounts.php');
        exit;
    }
} elseif ($type === 'transaction') {
    // Récupérer les informations de la transaction
    $transaction = TransactionController::getTransactionById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        TransactionController::updateTransaction($id, $_POST['amount'], $_POST['type']);
        header('Location: ../views/transactions.php');
        exit;
    }
} else {
    die("Type d'entité non valide.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?= ucfirst($type) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Modifier <?= ucfirst($type) ?></h1>

        <form method="POST" class="shadow p-4 rounded bg-light">
            <?php if ($type === 'client'): ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($client['name'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Téléphone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
                </div>
            <?php elseif ($type === 'account'): ?>
                <div class="mb-3">
                    <label for="balance" class="form-label">Solde</label>
                    <input type="number" step="0.01" class="form-control" id="balance" name="balance" value="<?= htmlspecialchars($account['balance'] ?? '') ?>" required>
                </div>
            <?php elseif ($type === 'transaction'): ?>
                <div class="mb-3">
                    <label for="amount" class="form-label">Montant</label>
                    <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="<?= htmlspecialchars($transaction['amount'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="depot" <?= $transaction['type'] === 'depot' ? 'selected' : '' ?>>Dépôt</option>
                        <option value="retrait" <?= $transaction['type'] === 'retrait' ? 'selected' : '' ?>>Retrait</option>
                        <option value="transfert" <?= $transaction['type'] === 'transfert' ? 'selected' : '' ?>>Transfert</option>
                    </select>
                </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary w-100">Modifier</button>
        </form>

        <div class="text-center mt-4">
            <a href="../views/<?= $type ?>s.php" class="btn btn-secondary">Retour à la liste des <?= $type ?>s</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>