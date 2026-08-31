<?php require_once 'includes/header.php';
require_once 'includes/ai_helpers.php';

// Dashboard stats
$totalInvoices = $conn->query("SELECT COUNT(*) as c FROM invoices")->fetch_assoc()['c'];
$totalCustomers = $conn->query("SELECT COUNT(*) as c FROM customers")->fetch_assoc()['c'];
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(total),0) as t FROM invoices WHERE status='paid'")->fetch_assoc()['t'];
$pendingAmount = $conn->query("SELECT COALESCE(SUM(total),0) as t FROM invoices WHERE status='pending'")->fetch_assoc()['t'];
$recentInvoices = $conn->query("SELECT i.*, c.name as customer_name FROM invoices i JOIN customers c ON i.customer_id=c.id ORDER BY i.created_at DESC LIMIT 5");

// AI Insights - monthly revenue for forecasting
$monthlyRevenue = $conn->query("
    SELECT DATE_FORMAT(invoice_date, '%Y-%m') as month_key, SUM(total) as total 
    FROM invoices WHERE status='paid' 
    GROUP BY month_key ORDER BY month_key ASC
");
$monthly_totals = [];
while ($row = $monthlyRevenue->fetch_assoc()) {
    $monthly_totals[] = $row['total'];
}

$forecast = forecastNextMonth($monthly_totals);
$trend = spendingTrend($monthly_totals);

// Expense anomaly detection
$avgExpense = $conn->query("SELECT AVG(amount) as avg_amt, STDDEV(amount) as std_amt FROM expenses")->fetch_assoc();
$recentExpenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC LIMIT 10");
$anomalies = [];
if ($avgExpense['avg_amt'] && $avgExpense['std_amt']) {
    while ($exp = $recentExpenses->fetch_assoc()) {
        if (detectAnomaly($exp['amount'], $avgExpense['avg_amt'], $avgExpense['std_amt'])) {
            $anomalies[] = $exp;
        }
    }
    $recentExpenses->data_seek(0); // reset pointer
}
?>

<h2>Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?= $totalInvoices ?></h3>
        <p>Total Invoices</p>
    </div>
    <div class="stat-card">
        <h3><?= formatCurrency($totalRevenue) ?></h3>
        <p>Revenue (Paid)</p>
    </div>
    <div class="stat-card">
        <h3><?= formatCurrency($pendingAmount) ?></h3>
        <p>Pending Amount</p>
    </div>
    <div class="stat-card">
        <h3><?= $totalCustomers ?></h3>
        <p>Customers</p>
    </div>
</div>

<!-- AI Insights Section -->
<div class="card" style="border-left: 4px solid #4285f4;">
    <h2 style="color: #4285f4;">🤖 Smart Insights</h2>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
            <h3 style="margin:0; font-size: 14px; color: #666;">Revenue Forecast (Next Month)</h3>
            <p style="margin:5px 0 0; font-size: 24px; font-weight: bold; color: #2d8e47;"><?= formatCurrency($forecast) ?></p>
            <p style="margin:5px 0 0; font-size: 12px; color: #888;">based on weighted moving average of last <?= count($monthly_totals) ?> months</p>
        </div>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
            <h3 style="margin:0; font-size: 14px; color: #666;">Spending Trend</h3>
            <?php if ($trend['direction'] == 'increasing'): ?>
                <p style="margin:5px 0 0; font-size: 18px; font-weight: bold; color: #ea4335;">↑ Increasing (+<?= $trend['change_pct'] ?>%)</p>
                <p style="margin:5px 0 0; font-size: 12px; color: #888;">spending went up compared to previous quarter</p>
            <?php elseif ($trend['direction'] == 'decreasing'): ?>
                <p style="margin:5px 0 0; font-size: 18px; font-weight: bold; color: #2d8e47;">↓ Decreasing (<?= $trend['change_pct'] ?>%)</p>
                <p style="margin:5px 0 0; font-size: 12px; color: #888;">good job keeping costs down</p>
            <?php else: ?>
                <p style="margin:5px 0 0; font-size: 18px; font-weight: bold; color: #fbbc04;">→ Stable</p>
                <p style="margin:5px 0 0; font-size: 12px; color: #888;">spending is consistent</p>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($anomalies)): ?>
    <div style="margin-top: 15px; background: #fff3cd; padding: 12px; border-radius: 8px; border: 1px solid #ffc107;">
        <h3 style="margin:0; font-size: 14px; color: #856404;">⚠️ Anomalous Transactions Detected</h3>
        <p style="margin:5px 0; font-size: 12px; color: #856404;">these expenses are significantly higher than your average</p>
        <?php foreach (array_slice($anomalies, 0, 3) as $anomaly): ?>
            <div style="margin-top: 8px; padding: 8px; background: white; border-radius: 4px;">
                <strong><?= htmlspecialchars($anomaly['description']) ?></strong> - <?= formatCurrency($anomaly['amount']) ?>
                <span style="color: #856404; font-size: 11px;">(<?= $anomaly['expense_date'] ?>)</span>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Recent Invoices</h2>
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>AI Category</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($inv = $recentInvoices->fetch_assoc()): ?>
            <tr>
                <td><?= $inv['invoice_number'] ?></td>
                <td><?= $inv['customer_name'] ?></td>
                <td><?= date('d M Y', strtotime($inv['invoice_date'])) ?></td>
                <td><?= formatCurrency($inv['total']) ?></td>
                <td><span class="badge badge-<?= $inv['status'] ?>"><?= ucfirst($inv['status']) ?></span></td>
                <td>
                    <?php 
                    // show suggested category if not set
                    $cat = $inv['category'] ?? suggestCategory($inv['notes'] ?? $inv['invoice_number']);
                    echo '<span style="background:#e8f5e9; padding:2px 8px; border-radius:12px; font-size:12px;">' . htmlspecialchars($cat) . '</span>';
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <br>
    <a href="invoices.php" class="btn btn-primary">View All Invoices</a>
    <a href="create_invoice.php" class="btn btn-success">+ New Invoice</a>
</div>

<!-- Expense Categorization Preview -->
<div class="card">
    <h2>Expense Categories (AI-Suggested)</h2>
    <p style="color:#666; font-size: 13px; margin-bottom: 15px;">auto-categorized based on description keywords</p>
    <?php
    $expenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC LIMIT 10");
    if ($expenses->num_rows > 0):
    ?>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Category</th>
                <th>Auto?</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($exp = $expenses->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($exp['description']) ?></td>
                <td><?= formatCurrency($exp['amount']) ?></td>
                <td><?= date('d M Y', strtotime($exp['expense_date'])) ?></td>
                <td>
                    <?php 
                    // if category is null, suggest one
                    $display_cat = $exp['category'] ?? suggestCategory($exp['description']);
                    echo htmlspecialchars($display_cat);
                    ?>
                </td>
                <td><?= $exp['auto_categorized'] ? '<span style="color:#4285f4;">AI</span>' : 'Manual' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="color:#888;">No expenses recorded yet. Add some to see AI categorization in action.</p>
    <?php endif; ?>
    
    <br>
    <a href="expenses.php" class="btn btn-primary">Manage Expenses</a>
    <a href="ai_insights.php" class="btn" style="background:#4285f4; color:white;">View All AI Insights</a>
</div>

<?php require_once 'includes/footer.php'; ?>
