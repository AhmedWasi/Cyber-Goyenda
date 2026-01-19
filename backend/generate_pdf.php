<?php
require('fpdf/fpdf.php');
$conn = new mysqli("localhost", "root", "", "cyber_security");

$id = $_GET['id'];
$sql = "SELECT * FROM incident_templates WHERE id=$id";
$data = $conn->query($sql)->fetch_assoc();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 16);

$pdf->Cell(0,10,"Cyber Incident Report",0,1,'C');
$pdf->Ln(8);

$pdf->SetFont("Arial", "", 12);
$pdf->Cell(0,8,"Incident Type: ".$data['type'],0,1);
$pdf->Cell(0,8,"Severity: ".$data['severity'],0,1);
$pdf->MultiCell(0,8,"Description: ".$data['description'],0,1);

$pdf->Output();
?>
