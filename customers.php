<?php require_once 'includes/header.php';

// Handle delete
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM customers WHERE id=" . (int)$_GET['delete']);
    setMessage('success', 'Customer deleted successfully');
    redirect('customers.php');
}

$customers = $conn->query("SELECT * FROM customers ORDER BY created_at DESC");
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h2>Customers</h2>
    <a href="add_customer.php" class="btn btn-success">+ Add Customer</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($c = $customers->fetch_assoc()): ?>
            <tr>
                <td><?= $c['name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['phone'] ?></td>
                <td><?= $c['city'] ?></td>
                <td class="actions">
                    <a href="edit_customer.php?id=<?= $c['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
