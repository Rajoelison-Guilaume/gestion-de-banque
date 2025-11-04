<?php
require('../fpdf/fpdf.php');
include '../database/connection.php';

// Récupérer les données des transactions
$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("
    SELECT id, account_id, amount, type, created_at 
    FROM TRANSACTION 
    WHERE id LIKE :search OR account_id LIKE :search OR type LIKE :search
");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialiser FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, 'Liste des Transactions', 0, 1, 'C');
$pdf->Ln(10);

// En-tête du tableau
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(20, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Compte ID', 1);
$pdf->Cell(30, 10, 'Montant', 1);
$pdf->Cell(30, 10, 'Type', 1);
$pdf->Cell(50, 10, 'Date', 1);
$pdf->Ln();

// Contenu du tableau
$pdf->SetFont('Arial', '', 12);
foreach ($transactions as $transaction) {
    $pdf->Cell(20, 10, $transaction['id'], 1);
    $pdf->Cell(40, 10, $transaction['account_id'], 1);
    $pdf->Cell(30, 10, $transaction['amount'], 1);
    $pdf->Cell(30, 10, $transaction['type'], 1);
    $pdf->Cell(50, 10, $transaction['created_at'], 1);
    $pdf->Ln();
}

// Sortie du PDF
$pdf->Output('D', 'Liste_Transactions.pdf');
?>