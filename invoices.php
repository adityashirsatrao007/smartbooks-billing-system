<?php require_once 'includes/header.php';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM invoices WHERE id=" . (int)$_GET['delete']);
    setMessage('success', 'Invoice deleted');
    redirect('invoices.php');
}

if (isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = sanitize($_GET['status']);
    $conn->query("UPDATE invoices SET status='$status' WHERE id=$id");
    setMessage('success', 'Invoice status updated');
    redirect('invoices.php');
}

$invoices = $conn->query("SELECT i.*, c.name as customer_name FROM invoices i JOIN customers c ON i.customer_id=c.id ORDER BY i.created_at DESC");
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h2>Invoices</h2>
    <a href="create_invoice.php" class="btn btn-success">+ Create Invoice</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($inv = $invoices->fetch_assoc()): ?>
            <tr>
                <td><?= $inv['invoice_number'] ?></td>
                <td><?= $inv['customer_name'] ?></td>
                <td><?= date('d M Y', strtotime($inv['invoice_date'])) ?></td>
                <td><?= formatCurrency($inv['total']) ?></td>
                <td>
                    <span class="badge badge-<?= $inv['status'] ?>"><?= ucfirst($inv['status']) ?></span>
                </td>
                <td class="actions">
                    <a href="view_invoice.php?id=<?= $inv['id'] ?>" class="btn btn-primary">View</a>
                    <a href="print_invoice.php?id=<?= $inv['id'] ?>" class="btn btn-success" target="_blank">Print</a>
                    <?php if ($inv['status'] == 'pending'): ?>
                        <a href="?status=paid&id=<?= $inv['id'] ?>" class="btn btn-success">Mark Paid</a>
                    <?php endif; ?>
                    <a href="?delete=<?= $inv['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this invoice?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
