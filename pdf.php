<?php
session_start();
require('fpdf/fpdf.php');
$conn = mysqli_connect('localhost','root','', 'demo_3');
$id = intval($_GET['recruiter_id']);
$res = mysqli_query($conn, "SELECT * FROM invoices1 WHERE recruiter_id=$id");
$row = mysqli_fetch_assoc($res);

$pdf = new FPDF();
$pdf->AddPage();

// Title
$pdf->SetFont('Arial','B',18);
$pdf->SetTextColor(0,0,128);
$pdf->Cell(0,15,"Client Details",0,1,'C');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200,220,255);
$pdf->SetDrawColor(50,50,100);
$pdf->Cell(60,10,"Company Name",1,0,'C',true);
$pdf->Cell(40,10,"Recruiter Name",1,0,'C',true);
$pdf->Cell(40,10,"Joining Date",1,0,'C',true);
$pdf->Cell(40,10,"Remuneration",1,1,'C',true);

// Data
$pdf->SetFont('Arial','',12);
$pdf->SetFillColor(245,245,245);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(60,10,$row['client_name'],1,0,'C',true);
$pdf->Cell(40,10,$row['recruiter'],1,0,'C',true);
$pdf->Cell(40,10,$row['created_date'],1,0,'C',true);
$pdf->Cell(40,10,$row['total_amount'],1,1,'C',true);
// Space after table
$pdf->Ln(10);

// Set font and alignment for totals
$pdf->SetFont('Arial', 'B', 12);

// ---------- Centered Totals Table ----------
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetTextColor(0,0,0);

$tableWidth = 110; // Total width of your totals table
$pageWidth = $pdf->GetPageWidth();
$centerX = ($pageWidth - $tableWidth) / 2;

// Sub Total
$pdf->SetX($centerX);
$pdf->Cell(80, 10, "Sub Total:", 1, 0, 'R', true);
$pdf->Cell(30, 10, number_format($row['sub_total'], 2), 1, 1, 'R', true);

// GST
$pdf->SetX($centerX);
$pdf->Cell(80, 10, "GST:", 1, 0, 'R', true);
$pdf->Cell(30, 10, number_format($row['gst_amount'], 2), 1, 1, 'R', true);



// Total
$pdf->SetFillColor(255, 230, 230); // light red
$pdf->SetX($centerX);
$pdf->Cell(80, 10, "Total:", 1, 0, 'R', true);
$pdf->Cell(30, 10, number_format($row['total_amount'], 2), 1, 1, 'R', true);



// Download
$name="invoice_".$row['invoice_id'].".pdf";

$cleanName = preg_replace('/[\/\\\\]/', '_', $name);
$pdfPath = __DIR__ . "/docs/".$cleanName;
$pdf->Output('d',$pdfPath);
$pdf->Output('F', $pdfPath);
$_SESSION['last_pdf'] = $pdfPath;






// // Redirect to mailer.php with file path
//  header("Location: client.php");

//  exit;

?>
