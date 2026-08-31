<?php require_once 'includes/header.php';

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $unit = sanitize($_POST['unit']);
    $stock = (int)$_POST['stock'];
    
    $conn->query("UPDATE products SET name='$name', description='$description', price=$price, unit='$unit', stock=$stock WHERE id=$id");
    setMessage('success', 'Product updated successfully');
    redirect('products.php');
}
?>

<h2>Edit Product</h2>
<div class="card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" value="<?= $product['name'] ?>" required>
            </div>
            <div class="form-group">
                <label>Price *</label>
                <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="2"><?= $product['description'] ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Unit</label>
                <select name="unit">
                    <option value="piece" <?= $product['unit']=='piece'?'selected':'' ?>>Piece</option>
                    <option value="kg" <?= $product['unit']=='kg'?'selected':'' ?>>Kg</option>
                    <option value="liter" <?= $product['unit']=='liter'?'selected':'' ?>>Liter</option>
                    <option value="box" <?= $product['unit']=='box'?'selected':'' ?>>Box</option>
                    <option value="set" <?= $product['unit']=='set'?'selected':'' ?>>Set</option>
                </select>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="<?= $product['stock'] ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Update Product</button>
        <a href="products.php" class="btn btn-primary">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
