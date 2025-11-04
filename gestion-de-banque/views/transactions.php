<?php
include '../database/connection.php';
include '../includes/header.php';

// Recherche
$search = $_GET['search'] ?? '';

// Pagination logic
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Requête SQL avec recherche
$stmt = $pdo->prepare("SELECT * FROM TRANSACTION WHERE id LIKE :search OR account_id LIKE :search OR type LIKE :search LIMIT :limit OFFSET :offset");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total des transactions pour la pagination
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM TRANSACTION WHERE id LIKE :search OR account_id LIKE :search OR type LIKE :search");
$totalStmt->execute([':search' => '%' . $search . '%']);
$totalTransactions = $totalStmt->fetchColumn();
$totalPages = ceil($totalTransactions / $limit);

// Récupérer les données pour le diagramme
$chartStmt = $pdo->query("
    SELECT t.type AS transaction_type, SUM(t.amount) AS total_amount
    FROM TRANSACTION t
    GROUP BY t.type
    ORDER BY total_amount DESC
");
$chartData = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Liste des Transactions</h1>
<a href="../models/create_transaction.php" class="btn btn-success mb-3">Créer une Transaction</a>
<!-- Bouton pour générer un PDF -->
<a href="../views/generate_transactions_pdf.php?search=<?= htmlspecialchars($search) ?>" class="btn btn-secondary mb-3">Télécharger PDF</a>

<!-- Formulaire de recherche -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher une transaction" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>

<!-- Tableau des transactions -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Compte ID</th>
            <th>Montant</th>
            <th>Type</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr>
                <td><?= htmlspecialchars($transaction['id']) ?></td>
                <td><?= htmlspecialchars($transaction['account_id']) ?></td>
                <td><?= htmlspecialchars($transaction['amount']) ?></td>
                <td><?= htmlspecialchars($transaction['type']) ?></td>
                <td><?= htmlspecialchars($transaction['created_at']) ?></td>
                <td>
                    <a href="../models/edit.php?type=transaction&id=<?= $transaction['id'] ?>" class="btn btn-warning">Modifier</a>
                    <a href="../models/delete.php?type=transaction&id=<?= $transaction['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
    <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

<!-- Diagramme -->
<h2>Diagramme : Transactions par Type</h2>
<canvas id="transactionChart" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Données pour le diagramme
    const chartLabels = <?= json_encode(array_column($chartData, 'transaction_type')) ?>;
    const chartData = <?= json_encode(array_column($chartData, 'total_amount')) ?>;

    // Configuration du diagramme
    const ctx = document.getElementById('transactionChart').getContext('2d');
    const transactionChart = new Chart(ctx, {
        type: 'pie', // Diagramme en camembert
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Montant Total',
                data: chartData,
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw + ' €';
                        }
                    }
                }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>