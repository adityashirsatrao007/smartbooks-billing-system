<?php require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$invoice = $conn->query("SELECT i.*, c.name as customer_name, c.email as customer_email, c.phone as customer_phone, c.address as customer_address 
                         FROM invoices i JOIN customers c ON i.customer_id=c.id WHERE i.id=$id")->fetch_assoc();
if (!$invoice) {
    setMessage('error', 'Invoice not found');
    redirect('invoices.php');
}
$items = $conn->query("SELECT * FROM invoice_items WHERE invoice_id=$id");
?>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:start">
        <div>
            <h2><?= SITE_NAME ?></h2>
            <p>Invoice: <strong><?= $invoice['invoice_number'] ?></strong></p>
        </div>
        <div style="text-align:right">
            <p><strong><?= $invoice['customer_name'] ?></strong></p>
            <p><?= $invoice['customer_email'] ?></p>
            <p><?= $invoice['customer_phone'] ?></p>
            <p><?= $invoice['customer_address'] ?></p>
        </div>
    </div>
    
    <div style="margin-top:20px">
        <p>Date: <?= date('d M Y', strtotime($invoice['invoice_date'])) ?></p>
        <p>Due: <?= date('d M Y', strtotime($invoice['due_date'])) ?></p>
        <p>Status: <span class="badge badge-<?= $invoice['status'] ?>"><?= ucfirst($invoice['status']) ?></span></p>
    </div>
    
    <table style="margin-top:20px">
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
    
    <div style="text-align:right; margin-top:20px; font-size:1.1rem">
        <p>Subtotal: <?= formatCurrency($invoice['subtotal']) ?></p>
        <p>Tax (<?= $invoice['tax_rate'] ?>%): <?= formatCurrency($invoice['tax_amount']) ?></p>
        <p>Discount: -<?= formatCurrency($invoice['discount']) ?></p>
        <p><strong>Total: <?= formatCurrency($invoice['total']) ?></strong></p>
    </div>
    
    <?php if ($invoice['notes']): ?>
        <p style="margin-top:20px"><strong>Notes:</strong> <?= $invoice['notes'] ?></p>
    <?php endif; ?>
</div>

<a href="invoices.php" class="btn btn-primary">Back to Invoices</a>
<a href="print_invoice.php?id=<?= $id ?>" class="btn btn-success" target="_blank">Print Invoice</a>

<?php require_once 'includes/footer.php'; ?>
