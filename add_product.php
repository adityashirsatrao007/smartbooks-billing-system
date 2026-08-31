<?php require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $unit = sanitize($_POST['unit']);
    $stock = (int)$_POST['stock'];
    
    $conn->query("INSERT INTO products (name, description, price, unit, stock) VALUES ('$name','$description',$price,'$unit',$stock)");
    setMessage('success', 'Product added successfully');
    redirect('products.php');
}
?>

<h2>Add Product</h2>
<div class="card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Price *</label>
                <input type="number" name="price" step="0.01" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="2"></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Unit</label>
                <select name="unit">
                    <option value="piece">Piece</option>
                    <option value="kg">Kg</option>
                    <option value="liter">Liter</option>
                    <option value="box">Box</option>
                    <option value="set">Set</option>
                </select>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="0">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Save Product</button>
        <a href="products.php" class="btn btn-primary">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
