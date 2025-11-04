<?php
require_once __DIR__ . '/../reports/fpdf186/fpdf.php';
require_once '../db.php';
require_once '../auth.php';

require_superadmin(); // only superadmin access

// Date filters
$date_start = $_GET['date_start'] ?? '2000-01-01';
$date_end = $_GET['date_end'] ?? date('Y-m-d');

// Fetch order data
$stmt = $pdo->prepare("
    SELECT o.id, p.name AS product, o.quantity, o.total_price, u.username AS cashier, o.date_added
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users u ON o.cashier_id = u.id
    WHERE DATE(o.date_added) BETWEEN ? AND ?
    ORDER BY o.date_added DESC
");
$stmt->execute([$date_start, $date_end]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total_sum = array_sum(array_column($orders, 'total_price'));

// Initialize PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Header section
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 10, 'Superadmin Sales Report', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, "Date Range: $date_start to $date_end", 0, 1, 'C');
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(0, 123, 255);  // blue header
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(20, 10, 'ID', 1, 0, 'C', true);
$pdf->Cell(80, 10, 'Product', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Quantity', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Total Price (₱)', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Cashier', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Date', 1, 1, 'C', true);

// Table body
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(0, 0, 0);
foreach ($orders as $o) {
    $pdf->Cell(20, 8, $o['id'], 1);
    $pdf->Cell(80, 8, utf8_decode($o['product']), 1);
    $pdf->Cell(30, 8, $o['quantity'], 1);
    $pdf->Cell(40, 8, number_format($o['total_price'], 2), 1);
    $pdf->Cell(50, 8, utf8_decode($o['cashier']), 1);
    $pdf->Cell(50, 8, $o['date_added'], 1, 1);
}

// Total
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(40, 167, 69); // green
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(130, 10, 'Total Sales', 1, 0, 'R', true);
$pdf->Cell(140, 10, '₱ ' . number_format($total_sum, 2), 1, 1, 'C', true);

// Output PDF
$pdf->Output('I', 'superadmin_sales_report.pdf');
exit;
?>
