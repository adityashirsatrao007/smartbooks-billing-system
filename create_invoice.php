<?php require_once 'includes/header.php';

$customers = $conn->query("SELECT * FROM customers ORDER BY name");
$products = $conn->query("SELECT * FROM products ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = (int)$_POST['customer_id'];
    $invoice_date = sanitize($_POST['invoice_date']);
    $due_date = sanitize($_POST['due_date']);
    $tax_rate = (float)$_POST['tax_rate'];
    $discount = (float)$_POST['discount'];
    $notes = sanitize($_POST['notes']);
    $invoice_number = generateInvoiceNumber();
    
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];
    
    $subtotal = 0;
    $items = [];
    
    for ($i = 0; $i < count($product_ids); $i++) {
        if ($product_ids[$i] && $quantities[$i] > 0) {
            $prod = $conn->query("SELECT * FROM products WHERE id=" . (int)$product_ids[$i])->fetch_assoc();
            $item_total = $prod['price'] * $quantities[$i];
            $subtotal += $item_total;
            $items[] = [
                'product_id' => $product_ids[$i],
                'description' => $prod['name'],
                'quantity' => $quantities[$i],
                'unit_price' => $prod['price'],
                'total' => $item_total
            ];
        }
    }
    
    $tax_amount = $subtotal * ($tax_rate / 100);
    $total = $subtotal + $tax_amount - $discount;
    
    $conn->query("INSERT INTO invoices (invoice_number, customer_id, user_id, invoice_date, due_date, subtotal, tax_rate, tax_amount, discount, total, notes) 
                  VALUES ('$invoice_number', $customer_id, {$_SESSION['user_id']}, '$invoice_date', '$due_date', $subtotal, $tax_rate, $tax_amount, $discount, $total, '$notes')");
    
    $invoice_id = $conn->insert_id();
    
    foreach ($items as $item) {
        $conn->query("INSERT INTO invoice_items (invoice_id, product_id, description, quantity, unit_price, total) 
                      VALUES ($invoice_id, {$item['product_id']}, '{$item['description']}', {$item['quantity']}, {$item['unit_price']}, {$item['total']})");
    }
    
    setMessage('success', "Invoice $invoice_number created successfully");
    redirect('invoices.php');
}
?>

<h2>Create Invoice</h2>
<form method="POST">
    <div class="card">
        <h2>Invoice Details</h2>
        <div class="form-row">
            <div class="form-group">
                <label>Customer *</label>
                <select name="customer_id" required>
                    <option value="">Select Customer</option>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Invoice Number</label>
                <input type="text" value="<?= generateInvoiceNumber() ?>" readonly>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Invoice Date *</label>
                <input type="date" name="invoice_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Items</h2>
        <table id="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <select name="product_id[]" class="product-select" required style="width:200px">
                            <option value="">Select Product</option>
                            <?php 
                            $products->data_seek(0);
                            while ($p = $products->fetch_assoc()): ?>
                                <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>"><?= $p['name'] ?> - <?= formatCurrency($p['price']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                    <td><input type="text" class="unit-price" readonly></td>
                    <td><input type="number" name="quantity[]" class="quantity" value="1" min="1" required style="width:80px"></td>
                    <td><input type="text" class="item-total" readonly></td>
                    <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
                </tr>
            </tbody>
        </table>
        <br>
        <button type="button" id="add-row" class="btn btn-primary">+ Add Item</button>
    </div>

    <div class="card">
        <h2>Summary</h2>
        <div class="form-row">
            <div class="form-group">
                <label>Tax Rate (%)</label>
                <input type="number" name="tax_rate" value="18" step="0.01" id="tax-rate">
            </div>
            <div class="form-group">
                <label>Discount</label>
                <input type="number" name="discount" value="0" step="0.01" id="discount">
            </div>
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2" placeholder="Payment terms, thank you note, etc."></textarea>
        </div>
        <div style="text-align:right; font-size:1.2rem; margin-top:15px">
            <p>Subtotal: <strong id="subtotal">Rs. 0.00</strong></p>
            <p>Tax: <strong id="tax-amount">Rs. 0.00</strong></p>
            <p>Discount: <strong id="discount-amount">- Rs. 0.00</strong></p>
            <p>Total: <strong id="grand-total" style="color:#1a73e8">Rs. 0.00</strong></p>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Create Invoice</button>
    <a href="invoices.php" class="btn btn-primary">Cancel</a>
</form>

<script>
document.getElementById('add-row').addEventListener('click', function() {
    const tbody = document.querySelector('#items-table tbody');
    const firstRow = tbody.querySelector('tr');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('.product-select').value = '';
    newRow.querySelector('.unit-price').value = '';
    newRow.querySelector('.quantity').value = '1';
    newRow.querySelector('.item-total').value = '';
    tbody.appendChild(newRow);
    attachEvents();
});

function attachEvents() {
    document.querySelectorAll('.remove-row').forEach(btn => {
        btn.onclick = function() {
            if (document.querySelectorAll('#items-table tbody tr').length > 1) {
                this.closest('tr').remove();
                calculateTotals();
            }
        };
    });
    
    document.querySelectorAll('.product-select').forEach(select => {
        select.onchange = function() {
            const price = this.options[this.selectedIndex].dataset.price || 0;
            this.closest('tr').querySelector('.unit-price').value = parseFloat(price).toFixed(2);
            calculateTotals();
        };
    });
    
    document.querySelectorAll('.quantity').forEach(input => {
        input.oninput = calculateTotals;
    });
    
    document.getElementById('tax-rate').oninput = calculateTotals;
    document.getElementById('discount').oninput = calculateTotals;
}

function calculateTotals() {
    let subtotal = 0;
    document.querySelectorAll('#items-table tbody tr').forEach(row => {
        const price = parseFloat(row.querySelector('.unit-price').value) || 0;
        const qty = parseInt(row.querySelector('.quantity').value) || 0;
        const total = price * qty;
        row.querySelector('.item-total').value = total.toFixed(2);
        subtotal += total;
    });
    
    const taxRate = parseFloat(document.getElementById('tax-rate').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = subtotal * (taxRate / 100);
    const grandTotal = subtotal + tax - discount;
    
    document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toFixed(2);
    document.getElementById('tax-amount').textContent = 'Rs. ' + tax.toFixed(2);
    document.getElementById('discount-amount').textContent = '- Rs. ' + discount.toFixed(2);
    document.getElementById('grand-total').textContent = 'Rs. ' + grandTotal.toFixed(2);
}

attachEvents();
</script>

<?php require_once 'includes/footer.php'; ?>
