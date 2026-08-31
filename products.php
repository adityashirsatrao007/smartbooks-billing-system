<?php require_once 'includes/header.php';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM products WHERE id=" . (int)$_GET['delete']);
    setMessage('success', 'Product deleted successfully');
    redirect('products.php');
}

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h2>Products</h2>
    <a href="add_product.php" class="btn btn-success">+ Add Product</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Unit</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($p = $products->fetch_assoc()): ?>
            <tr>
                <td><?= $p['name'] ?></td>
                <td><?= $p['description'] ?></td>
                <td><?= formatCurrency($p['price']) ?></td>
                <td><?= $p['unit'] ?></td>
                <td><?= $p['stock'] ?></td>
                <td class="actions">
                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
