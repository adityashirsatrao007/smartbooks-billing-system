<?php
require_once 'config.php';
requireLogin();

$id = (int)$_GET['id'];
$invoice = $conn->query("SELECT i.*, c.name as customer_name, c.email as customer_email, c.phone as customer_phone, c.address as customer_address 
                         FROM invoices i JOIN customers c ON i.customer_id=c.id WHERE i.id=$id")->fetch_assoc();
$items = $conn->query("SELECT * FROM invoice_items WHERE invoice_id=$id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice <?= $invoice['invoice_number'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f5f5f5; }
        .totals { text-align: right; margin-top: 20px; }
        .total-row { font-size: 1.2em; font-weight: bold; }
        .print-btn { margin: 20px 0; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <div class="print-btn">
        <button onclick="window.print()">Print Invoice</button>
    </div>
    
    <div class="invoice-header">
        <div>
            <h1><?= SITE_NAME ?></h1>
            <p>Invoice: <?= $invoice['invoice_number'] ?></p>
        </div>
        <div style="text-align:right">
            <h3><?= $invoice['customer_name'] ?></h3>
            <p><?= $invoice['customer_email'] ?></p>
            <p><?= $invoice['customer_phone'] ?></p>
            <p><?= $invoice['customer_address'] ?></p>
        </div>
    </div>
    
    <p><strong>Date:</strong> <?= date('d M Y', strtotime($invoice['invoice_date'])) ?></p>
    <p><strong>Due Date:</strong> <?= date('d M Y', strtotime($invoice['due_date'])) ?></p>
    
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td><?= $item['description'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= formatCurrency($item['unit_price']) ?></td>
                <td><?= formatCurrency($item['total']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <div class="totals">
        <p>Subtotal: <?= formatCurrency($invoice['subtotal']) ?></p>
        <p>Tax (<?= $invoice['tax_rate'] ?>%): <?= formatCurrency($invoice['tax_amount']) ?></p>
        <p>Discount: -<?= formatCurrency($invoice['discount']) ?></p>
        <p class="total-row">Total: <?= formatCurrency($invoice['total']) ?></p>
    </div>
    
    <?php if ($invoice['notes']): ?>
        <p style="margin-top:30px"><strong>Notes:</strong> <?= $invoice['notes'] ?></p>
    <?php endif; ?>
    
    <p style="margin-top:40px; text-align:center; color:#666">Thank you for your business!</p>
</body>
</html>
