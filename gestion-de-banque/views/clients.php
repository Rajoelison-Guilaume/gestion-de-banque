<?php
include '../database/connection.php';
include '../models/ClientController.php';
include '../includes/header.php';

// Pagination logic
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Recherche
$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM CLIENT WHERE name LIKE :search OR email LIKE :search LIMIT :limit OFFSET :offset");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total des clients pour la pagination
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM CLIENT WHERE name LIKE :search OR email LIKE :search");
$totalStmt->execute([':search' => '%' . $search . '%']);
$totalClients = $totalStmt->fetchColumn();
$totalPages = ceil($totalClients / $limit);

// Récupérer les données pour le diagramme
$totalAccountsStmt = $pdo->query("SELECT COUNT(*) AS total_accounts FROM ACCOUNT");
$totalAccounts = $totalAccountsStmt->fetchColumn();

$transactionTypesStmt = $pdo->query("
    SELECT type, COUNT(*) AS total
    FROM TRANSACTION
    GROUP BY type
");
$transactionTypes = $transactionTypesStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Liste des Clients</h1>

<!-- Bouton pour créer un client -->
<a href="../models/create.php?type=client" class="btn btn-success mb-3">Créer un Client</a>
<!-- Bouton pour générer un PDF -->
<a href="../views/generate_pdf.php?search=<?= htmlspecialchars($search) ?>" class="btn btn-secondary mb-3">Télécharger PDF</a>

<!-- Formulaire de recherche -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher un client" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>

<!-- Tableau des clients -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client['id']) ?></td>
                <td><?= htmlspecialchars($client['name']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= htmlspecialchars($client['phone']) ?></td>
                <td>
                    <!-- Lien pour modifier un client -->
                    <a href="../models/edit.php?type=client&id=<?= $client['id'] ?>" class="btn btn-warning">Modifier</a>
                    <!-- Lien pour supprimer un client -->
                    <a href="../models/delete.php?type=client&id=<?= $client['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">Supprimer</a>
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
<h2>Statistiques Globales</h2>
<canvas id="dashboardChart" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Données pour le diagramme
    const chartLabels = ['Clients', 'Comptes', 'Dépôts', 'Retraits', 'Transferts'];
    const chartData = [
        <?= $totalClients ?>,
        <?= $totalAccounts ?>,
        <?= $transactionTypes[0]['total'] ?? 0 ?>, // Dépôts
        <?= $transactionTypes[1]['total'] ?? 0 ?>, // Retraits
        <?= $transactionTypes[2]['total'] ?? 0 ?>  // Transferts
    ];

    // Configuration du diagramme
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    const dashboardChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Statistique des clients',
                data: chartData,
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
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

<?php include '../includes/footer.php'; ?>