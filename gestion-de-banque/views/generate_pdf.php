<?php
require('../fpdf/fpdf.php');
include '../database/connection.php';

// Récupérer les données des clients
$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM CLIENT WHERE name LIKE :search OR email LIKE :search");
$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialiser FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, 'Liste des Clients', 0, 1, 'C');
$pdf->Ln();

// En-tête du tableau
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(20, 10, 'ID', 1);
$pdf->Cell(60, 10, 'Nom', 1);
$pdf->Cell(60, 10, 'Email', 1);
$pdf->Cell(40, 10, 'Téléphone', 1);
$pdf->Ln();

// Contenu du tableau
$pdf->SetFont('Arial', '', 12);
foreach ($clients as $client) {
    $pdf->Cell(20, 10, $client['id'], 1);
    $pdf->Cell(60, 10, $client['name'], 1);
    $pdf->Cell(60, 10, $client['email'], 1);
    $pdf->Cell(40, 10, $client['phone'], 1);
    $pdf->Ln();
}

// Sortie du PDF
$pdf->Output('D', 'Liste_Clients.pdf');
?>
