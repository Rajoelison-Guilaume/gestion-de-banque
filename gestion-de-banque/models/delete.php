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

// Suppression en fonction du type
if ($type === 'client') {
    ClientController::deleteClient($id);
    header('Location: ../views/clients.php'); // Redirection vers la liste des clients
    exit;
} elseif ($type === 'account') {
    AccountController::deleteAccount($id);
    header('Location: ../views/accounts.php'); // Redirection vers la liste des comptes
    exit;
} elseif ($type === 'transaction') {
    TransactionController::deleteTransaction($id);
    header('Location: ../views/transactions.php'); // Redirection vers la liste des transactions
    exit;
} else {
    die("Type d'entité non valide.");
}
?>