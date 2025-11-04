<?php
require('../fpdf/fpdf.php');
include '../database/connection.php';

// Récupérer les données des comptes
$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("
    SELECT id, client_id, balance, created_at 
    FROM ACCOUNT 
    WHERE client_id LIKE :search OR id LIKE :search
");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->execute();
$accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialiser FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, 'Liste des Comptes', 0, 1, 'C');
$pdf->Ln(10);

// En-tête du tableau
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(20, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Client ID', 1);
$pdf->Cell(40, 10, 'Solde', 1);
$pdf->Cell(50, 10, 'Date de Création', 1);
$pdf->Ln();

// Contenu du tableau
$pdf->SetFont('Arial', '', 12);
foreach ($accounts as $account) {
    $pdf->Cell(20, 10, $account['id'], 1);
    $pdf->Cell(40, 10, $account['client_id'], 1);
    $pdf->Cell(40, 10, $account['balance'], 1);
    $pdf->Cell(50, 10, $account['created_at'], 1);
    $pdf->Ln();
}

// Sortie du PDF
$pdf->Output('D', 'Liste_Comptes.pdf');
?>
