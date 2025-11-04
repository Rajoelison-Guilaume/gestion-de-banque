<?php
include '../models/TransactionController.php';
include '../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Création de la transaction
        TransactionController::createTransaction($_POST['account_id'], $_POST['amount'], $_POST['type']);
        header('Location: ../views/transactions.php'); // Redirection vers la liste des transactions
        exit;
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
    <title>Créer une Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Créer une Transaction</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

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

        <div class="text-center mt-4">
            <a href="../views/transactions.php" class="btn btn-secondary">Retour à la liste des transactions</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>