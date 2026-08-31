<?php require_once 'includes/header.php';

$id = (int)$_GET['id'];
$customer = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    
    $conn->query("UPDATE customers SET name='$name', email='$email', phone='$phone', address='$address', city='$city' WHERE id=$id");
    setMessage('success', 'Customer updated successfully');
    redirect('customers.php');
}
?>

<h2>Edit Customer</h2>
<div class="card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Customer Name *</label>
                <input type="text" name="name" value="<?= $customer['name'] ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $customer['email'] ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone *</label>
                <input type="text" name="phone" value="<?= $customer['phone'] ?>" required>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="<?= $customer['city'] ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3"><?= $customer['address'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Customer</button>
        <a href="customers.php" class="btn btn-primary">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
