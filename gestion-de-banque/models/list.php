<?php
include '../../controllers/ClientController.php';

$search = $_GET['search'] ?? '';
$clients = $search ? ClientController::searchClients($search) : ClientController::getAllClients();
?>

<h1>Liste des Clients</h1>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher un client" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>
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
                    <a href="edit.php?id=<?= $client['id'] ?>" class="btn btn-warning">Modifier</a>
                    <a href="delete.php?id=<?= $client['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php
include '../../controllers/TransactionController.php';

$search = $_GET['search'] ?? '';
$transactions = $search ? TransactionController::searchTransactions($search) : TransactionController::getAllTransactions();
?>

<h1>Liste des Transactions</h1>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher une transaction" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>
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
                    <a href="delete.php?id=<?= $transaction['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php
include '../../controllers/AccountController.php';

$search = $_GET['search'] ?? '';
$accounts = $search ? AccountController::searchAccounts($search) : AccountController::getAllAccounts();
?>

<h1>Liste des Comptes</h1>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Rechercher un compte" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>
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
        <?php foreach ($accounts as $account): ?>
            <tr>
                <td><?= htmlspecialchars($account['id']) ?></td>
                <td><?= htmlspecialchars($account['client_id']) ?></td>
                <td><?= htmlspecialchars($account['balance']) ?></td>
                <td><?= htmlspecialchars($account['created_at']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $account['id'] ?>" class="btn btn-warning">Modifier</a>
                    <a href="delete.php?id=<?= $account['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>



<?php
// Pagination logic
$limit = 10; // Nombre d'éléments par page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare("SELECT * FROM CLIENT LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalStmt = $pdo->query("SELECT COUNT(*) FROM CLIENT");
$totalClients = $totalStmt->fetchColumn();
$totalPages = ceil($totalClients / $limit);
?>
<a href="create.php" class="btn btn-primary mb-3">Ajouter un Client</a>
<!-- Pagination -->
<nav>
    <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
