<?php
include '../database/connection.php';
include '../includes/header.php';

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Recherche
$search = $_GET['search'] ?? '';

// Pagination logic
$limit = 5;
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Requête SQL avec recherche
$stmt = $pdo->prepare("
    SELECT id, client_id, balance, created_at 
    FROM ACCOUNT 
    WHERE client_id LIKE :search OR id LIKE :search 
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total des comptes pour la pagination
$totalStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM ACCOUNT 
    WHERE client_id LIKE :search OR id LIKE :search
");
$totalStmt->execute([':search' => '%' . $search . '%']);
$totalAccounts = $totalStmt->fetchColumn();
$totalPages = ceil($totalAccounts / $limit);

// Récupérer les données pour le diagramme
$chartStmt = $pdo->query("
    SELECT c.name AS client_name, SUM(a.balance) AS total_balance
    FROM CLIENT c
    JOIN ACCOUNT a ON c.id = a.client_id
    GROUP BY c.id
    ORDER BY total_balance DESC
");
$chartData = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Liste des Comptes</h1>

<!-- Bouton pour créer un compte -->
<a href="../models/create.php?type=account" class="btn btn-success mb-3">Créer un Compte</a>
<!-- Bouton pour générer un PDF -->
<a href="../views/generate_accounts_pdf.php?search=<?= htmlspecialchars($search) ?>" class="btn btn-secondary mb-3">Télécharger PDF</a>

<!-- Formulaire de recherche -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher un compte" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>

<!-- Tableau des comptes -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client ID</th>
            <th>Solde</th>
            <th>Date de Création</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($accounts)): ?>
            <?php foreach ($accounts as $account): ?>
                <tr>
                    <td><?= htmlspecialchars($account['id'] ?? '') ?></td>
                    <td><?= htmlspecialchars($account['client_id'] ?? '') ?></td>
                    <td><?= htmlspecialchars($account['balance'] ?? '') ?></td>
                    <td><?= htmlspecialchars($account['created_at'] ?? '') ?></td>
                    <td>
                        <!-- Lien pour modifier un compte -->
                        <a href="../models/edit.php?type=account&id=<?= htmlspecialchars($account['id'] ?? '') ?>" class="btn btn-warning">Modifier</a>
                        <!-- Lien pour supprimer un compte -->
                        <a href="../models/delete.php?type=account&id=<?= htmlspecialchars($account['id'] ?? '') ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Aucun compte trouvé.</td>
            </tr>
        <?php endif; ?>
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
<h2>Diagramme : Solde Total par Client</h2>
<?php if (!empty($chartData)): ?>
    <canvas id="accountChart" width="400" height="200"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Données pour le diagramme
        const chartLabels = <?= json_encode(array_column($chartData, 'client_name')) ?>;
        const chartData = <?= json_encode(array_column($chartData, 'total_balance')) ?>;

        // Configuration du diagramme
        const ctx = document.getElementById('accountChart').getContext('2d');
        const accountChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Solde Total ',
                    data: chartData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
<?php else: ?>
    <p class="text-center">Aucune donnée disponible pour le diagramme.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>