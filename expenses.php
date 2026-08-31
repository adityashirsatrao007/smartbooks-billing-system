<?php require_once 'includes/header.php';
require_once 'includes/ai_helpers.php';

// Handle new expense submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_expense'])) {
    $desc = sanitize($_POST['description']);
    $amount = floatval($_POST['amount']);
    $date = sanitize($_POST['expense_date']);
    $manual_cat = sanitize($_POST['category'] ?? '');
    
    // AI auto-categorization if no category selected
    if (empty($manual_cat)) {
        $category = suggestCategory($desc);
        $auto = 1;
    } else {
        $category = $manual_cat;
        $auto = 0;
    }
    
    $conn->query("INSERT INTO expenses (description, amount, category, expense_date, auto_categorized) 
                  VALUES ('$desc', $amount, '$category', '$date', $auto)");
    setMessage('success', 'Expense added. Category: ' . $category . ($auto ? ' (AI suggested)' : ''));
    redirect('expenses.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM expenses WHERE id = $id");
    setMessage('success', 'Expense deleted');
    redirect('expenses.php');
}

$expenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC");
$categories = $conn->query("SELECT DISTINCT category FROM expenses WHERE category IS NOT NULL ORDER BY category");
?>

<h2>Expense Management</h2>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Add Expense Form -->
    <div class="card">
        <h2>Add Expense</h2>
        <p style="color:#666; font-size:12px; margin-bottom:15px;">leave category empty for AI auto-suggestion</p>
        
        <form method="POST">
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" class="form-control" required 
                       placeholder="e.g. Office rent, Tea for clients, Petrol">
            </div>
            <div class="form-group">
                <label>Amount (Rs.)</label>
                <input type="number" name="amount" class="form-control" required step="0.01" min="0">
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Category (optional - AI will suggest if blank)</label>
                <select name="category" class="form-control">
                    <option value="">-- Let AI decide --</option>
                    <option value="Rent & Utilities">Rent & Utilities</option>
                    <option value="Salaries">Salaries</option>
                    <option value="Office Expenses">Office Expenses</option>
                    <option value="Travel">Travel</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Insurance">Insurance</option>
                    <option value="Equipment">Equipment</option>
                    <option value="Tax">Tax</option>
                    <option value="General">General</option>
                </select>
            </div>
            <button type="submit" name="add_expense" class="btn btn-success">Add Expense</button>
        </form>
    </div>
    
    <!-- AI Suggestion Preview -->
    <div class="card" style="background:#f8f9fa;">
        <h2>AI Category Suggestions</h2>
        <p style="color:#666; font-size:12px; margin-bottom:15px;">how the keyword matching works</p>
        
        <div style="font-size:13px;">
            <p><strong>"Office rent for August"</strong> → <span style="background:#e8f5e9; padding:2px 8px; border-radius:12px;">Rent & Utilities</span></p>
            <p><strong>"Tea and snacks"</strong> → <span style="background:#e3f2fd; padding:2px 8px; border-radius:12px;">Office Expenses</span></p>
            <p><strong>"Petrol for delivery"</strong> → <span style="background:#fff3e0; padding:2px 8px; border-radius:12px;">Travel</span></p>
            <p><strong>"Google Ads campaign"</strong> → <span style="background:#fce4ec; padding:2px 8px; border-radius:12px;">Marketing</span></p>
            <p><strong>"Staff salary"</strong> → <span style="background:#f3e5f5; padding:2px 8px; border-radius:12px;">Salaries</span></p>
            <p><strong>"Internet bill"</strong> → <span style="background:#e8f5e9; padding:2px 8px; border-radius:12px;">Rent & Utilities</span></p>
        </div>
        
        <div style="margin-top:20px; padding:12px; background:white; border-radius:8px; border:1px solid #e0e0e0;">
            <p style="margin:0; font-size:12px; color:#666;">
                <strong>How it works:</strong> The AI scans your description for keywords and matches them to predefined categories. 
                If no keyword matches, it returns "Uncategorized". You can always override the suggestion manually.
            </p>
        </div>
    </div>
</div>

<!-- Expenses List -->
<div class="card" style="margin-top: 20px;">
    <h2>All Expenses</h2>
    
    <?php if ($expenses->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Category</th>
                <th>Method</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($exp = $expenses->fetch_assoc()): ?>
            <tr>
                <td><?= date('d M Y', strtotime($exp['expense_date'])) ?></td>
                <td><?= htmlspecialchars($exp['description']) ?></td>
                <td><?= formatCurrency($exp['amount']) ?></td>
                <td>
                    <?php 
                    $cat = $exp['category'] ?? suggestCategory($exp['description']);
                    echo htmlspecialchars($cat);
                    ?>
                </td>
                <td>
                    <?php if ($exp['auto_categorized']): ?>
                        <span style="color:#4285f4; font-size:12px;">🤖 AI</span>
                    <?php else: ?>
                        <span style="color:#888; font-size:12px;">Manual</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="?delete=<?= $exp['id'] ?>" style="color:#ea4335; font-size:12px;" 
                       onclick="return confirm('Delete this expense?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="color:#888;">No expenses recorded yet.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
