<?php require_once 'includes/header.php';
require_once 'includes/ai_helpers.php';

// get all expenses for analysis
$allExpenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date ASC");
$expenseData = [];
while ($row = $allExpenses->fetch_assoc()) {
    $expenseData[] = $row;
}

// monthly expense breakdown
$monthlyExpenses = $conn->query("
    SELECT DATE_FORMAT(expense_date, '%Y-%m') as month_key, 
           SUM(amount) as total,
           category,
           COUNT(*) as count
    FROM expenses 
    GROUP BY month_key, category
    ORDER BY month_key ASC
");

// category wise breakdown
$categoryBreakdown = $conn->query("
    SELECT category, SUM(amount) as total, COUNT(*) as count 
    FROM expenses 
    GROUP BY category 
    ORDER BY total DESC
");

// sentiment analysis on recent invoice notes
$recentInvoices = $conn->query("SELECT notes, total FROM invoices WHERE notes IS NOT NULL AND notes != '' ORDER BY created_at DESC LIMIT 20");
$sentiments = ['positive' => 0, 'negative' => 0, 'neutral' => 0];
while ($inv = $recentInvoices->fetch_assoc()) {
    $s = analyzeSentiment($inv['notes']);
    $sentiments[$s]++;
}
?>

<h2>AI Insights & Analytics</h2>
<p style="color:#666; margin-bottom: 20px;">Smart analysis of your business data - powered by rule-based AI</p>

<div class="stats-grid">
    <div class="stat-card" style="border-left: 4px solid #4285f4;">
        <h3><?= count($expenseData) ?></h3>
        <p>Total Expenses</p>
    </div>
    <div class="stat-card" style="border-left: 4px solid #2d8e47;">
        <h3><?= formatCurrency(array_sum(array_column($expenseData, 'amount'))) ?></h3>
        <p>Total Spent</p>
    </div>
    <div class="stat-card" style="border-left: 4px solid #fbbc04;">
        <h3><?= $categoryBreakdown->num_rows ?></h3>
        <p>Expense Categories</p>
    </div>
    <div class="stat-card" style="border-left: 4px solid #ea4335;">
        <h3><?= count(array_filter($expenseData, function($e) { return $e['auto_categorized']; })) ?></h3>
        <p>AI Auto-Categorized</p>
    </div>
</div>

<!-- Category Breakdown -->
<div class="card">
    <h2>Spending by Category</h2>
    <p style="color:#666; font-size:13px;">categories assigned by keyword matching AI</p>
    
    <?php 
    $totalSpent = array_sum(array_column($expenseData, 'amount'));
    if ($categoryBreakdown->num_rows > 0):
    ?>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Amount</th>
                <th>% of Total</th>
                <th>Transactions</th>
                <th>Visual</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($cat = $categoryBreakdown->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($cat['category']) ?></strong></td>
                <td><?= formatCurrency($cat['total']) ?></td>
                <td><?= round(($cat['total'] / $totalSpent) * 100, 1) ?>%</td>
                <td><?= $cat['count'] ?></td>
                <td>
                    <div style="background:#e0e0e0; border-radius:4px; height:20px; width:200px;">
                        <div style="background:#4285f4; height:100%; border-radius:4px; width:<?= round(($cat['total'] / $totalSpent) * 100) ?>%;"></div>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="color:#888;">No expense data yet. Add expenses to see category analysis.</p>
    <?php endif; ?>
</div>

<!-- Anomaly Detection -->
<div class="card" style="border-left: 4px solid #ea4335;">
    <h2 style="color:#ea4335;">Anomaly Detection</h2>
    <p style="color:#666; font-size:13px;">flagging unusual transactions using z-score method (statistical outlier detection)</p>
    
    <?php
    $avgAmt = 0;
    $stdAmt = 0;
    if ($totalSpent > 0) {
        $amounts = array_column($expenseData, 'amount');
        $avgAmt = array_sum($amounts) / count($amounts);
        $stdAmt = sqrt(array_sum(array_map(function($x) use ($avgAmt) { return pow($x - $avgAmt, 2); }, $amounts)) / count($amounts));
    }
    
    $anomalyList = [];
    foreach ($expenseData as $exp) {
        if ($stdAmt > 0 && $avgAmt > 0) {
            $zscore = ($exp['amount'] - $avgAmt) / $stdAmt;
            if (abs($zscore) > 2) {
                $anomalyList[] = ['expense' => $exp, 'zscore' => $zscore];
            }
        }
    }
    ?>
    
    <div style="background:#f8f9fa; padding:12px; border-radius:8px; margin-bottom:15px;">
        <p style="margin:0; font-size:13px;"><strong>Average expense:</strong> <?= formatCurrency($avgAmt) ?></p>
        <p style="margin:5px 0 0; font-size:13px;"><strong>Std deviation:</strong> <?= formatCurrency($stdAmt) ?></p>
        <p style="margin:5px 0 0; font-size:12px; color:#666;">anything above 2 standard deviations from mean is flagged</p>
    </div>
    
    <?php if (count($anomalyList) > 0): ?>
        <?php foreach ($anomalyList as $item): ?>
        <div style="background:#fff3cd; padding:10px; border-radius:6px; margin-bottom:8px; border-left:3px solid #ffc107;">
            <strong><?= htmlspecialchars($item['expense']['description']) ?></strong> 
            - <?= formatCurrency($item['expense']['amount']) ?>
            <span style="color:#856404; font-size:11px;">
                (z-score: <?= round($item['zscore'], 2) ?>, 
                 <?= $item['expense']['expense_date'] ?>)
            </span>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color:#2d8e47;">No anomalies detected - all expenses look normal.</p>
    <?php endif; ?>
</div>

<!-- Forecast -->
<div class="card" style="border-left: 4px solid #2d8e47;">
    <h2 style="color:#2d8e47;">Revenue & Expense Forecast</h2>
    <p style="color:#666; font-size:13px;">predicting next month based on weighted moving average</p>
    
    <?php
    // revenue forecast
    $revMonthly = $conn->query("
        SELECT DATE_FORMAT(invoice_date, '%Y-%m') as m, SUM(total) as t 
        FROM invoices WHERE status='paid' GROUP BY m ORDER BY m ASC
    ");
    $revTotals = [];
    while ($r = $revMonthly->fetch_assoc()) $revTotals[] = $r['t'];
    $revForecast = forecastNextMonth($revTotals);
    
    // expense forecast
    $expMonthly = $conn->query("
        SELECT DATE_FORMAT(expense_date, '%Y-%m') as m, SUM(amount) as t 
        FROM expenses GROUP BY m ORDER BY m ASC
    ");
    $expTotals = [];
    while ($r = $expMonthly->fetch_assoc()) $expTotals[] = $r['t'];
    $expForecast = forecastNextMonth($expTotals);
    ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div style="background:#e8f5e9; padding:15px; border-radius:8px;">
            <h3 style="margin:0; font-size:14px; color:#2d8e47;">Predicted Revenue</h3>
            <p style="margin:5px 0 0; font-size:28px; font-weight:bold; color:#2d8e47;"><?= formatCurrency($revForecast) ?></p>
            <p style="margin:5px 0 0; font-size:12px; color:#666;">based on <?= count($revTotals) ?> months data</p>
        </div>
        <div style="background:#fce4ec; padding:15px; border-radius:8px;">
            <h3 style="margin:0; font-size:14px; color:#ea4335;">Predicted Expenses</h3>
            <p style="margin:5px 0 0; font-size:28px; font-weight:bold; color:#ea4335;"><?= formatCurrency($expForecast) ?></p>
            <p style="margin:5px 0 0; font-size:12px; color:#666;">based on <?= count($expTotals) ?> months data</p>
        </div>
    </div>
    
    <?php if ($revForecast > 0 && $expForecast > 0): ?>
    <div style="margin-top:15px; background:#f8f9fa; padding:12px; border-radius:8px;">
        <?php $profitForecast = $revForecast - $expForecast; ?>
        <p style="margin:0; font-size:14px;">
            <strong>Predicted Profit:</strong> 
            <span style="color:<?= $profitForecast >= 0 ? '#2d8e47' : '#ea4335' ?>;">
                <?= formatCurrency($profitForecast) ?>
            </span>
            <span style="color:#888; font-size:12px;">
                (<?= round(($profitForecast / $revForecast) * 100, 1) ?>% margin)
            </span>
        </p>
    </div>
    <?php endif; ?>
</div>

<!-- Sentiment Analysis -->
<div class="card" style="border-left: 4px solid #9c27b0;">
    <h2 style="color:#9c27b0;">Sentiment Analysis</h2>
    <p style="color:#666; font-size:13px;">analyzing invoice notes and customer feedback keywords</p>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
        <div style="background:#e8f5e9; padding:15px; border-radius:8px; text-align:center;">
            <h3 style="margin:0; font-size:28px; color:#2d8e47;"><?= $sentiments['positive'] ?></h3>
            <p style="margin:5px 0 0; color:#2d8e47;">Positive</p>
        </div>
        <div style="background:#f8f9fa; padding:15px; border-radius:8px; text-align:center;">
            <h3 style="margin:0; font-size:28px; color:#666;"><?= $sentiments['neutral'] ?></h3>
            <p style="margin:5px 0 0; color:#666;">Neutral</p>
        </div>
        <div style="background:#fce4ec; padding:15px; border-radius:8px; text-align:center;">
            <h3 style="margin:0; font-size:28px; color:#ea4335;"><?= $sentiments['negative'] ?></h3>
            <p style="margin:5px 0 0; color:#ea4335;">Negative</p>
        </div>
    </div>
    
    <p style="margin-top:15px; font-size:12px; color:#888;">
        sentiment detection uses keyword matching - positive words like "good", "great", "satisfied" vs negative words like "delayed", "issue", "problem"
    </p>
</div>

<a href="index.php" class="btn btn-primary">← Back to Dashboard</a>

<?php require_once 'includes/footer.php'; ?>
