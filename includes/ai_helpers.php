<?php
// ai_helpers.php - Smart features for BillBook
// built these helper functions after watching a yt tutorial on rule-based AI
// not actual ML but works surprisingly well for small business use cases

/**
 * Smart category suggestion based on keyword matching
 * TODO: maybe use an actual ML model later, this is good enough for now
 */
function suggestCategory($description) {
    $keywords = [
        'rent' => 'Rent & Utilities',
        'salary' => 'Salaries',
        'wages' => 'Salaries',
        'staff' => 'Salaries',
        'electricity' => 'Rent & Utilities',
        'electric' => 'Rent & Utilities',
        'water bill' => 'Rent & Utilities',
        'internet' => 'Rent & Utilities',
        'broadband' => 'Rent & Utilities',
        'phone' => 'Rent & Utilities',
        'mobile' => 'Rent & Utilities',
        'tea' => 'Office Expenses',
        'coffee' => 'Office Expenses',
        'snacks' => 'Office Expenses',
        'lunch' => 'Office Expenses',
        'food' => 'Office Expenses',
        'printer' => 'Office Expenses',
        'paper' => 'Office Expenses',
        'pen' => 'Office Expenses',
        'stationery' => 'Office Expenses',
        'travel' => 'Travel',
        'taxi' => 'Travel',
        'uber' => 'Travel',
        'ola' => 'Travel',
        'fuel' => 'Travel',
        'petrol' => 'Travel',
        'diesel' => 'Travel',
        'train' => 'Travel',
        'flight' => 'Travel',
        'marketing' => 'Marketing',
        'ads' => 'Marketing',
        'advertisement' => 'Marketing',
        'google ads' => 'Marketing',
        'facebook ads' => 'Marketing',
        'repair' => 'Maintenance',
        'maintenance' => 'Maintenance',
        'service' => 'Maintenance',
        'amc' => 'Maintenance',
        'insurance' => 'Insurance',
        'premium' => 'Insurance',
        'tax' => 'Tax',
        'gst' => 'Tax',
        'computer' => 'Equipment',
        'laptop' => 'Equipment',
        'desk' => 'Equipment',
        'chair' => 'Equipment',
        'furniture' => 'Equipment',
    ];
    
    $desc_lower = strtolower($description);
    
    foreach ($keywords as $keyword => $category) {
        if (strpos($desc_lower, $keyword) !== false) {
            return $category;
        }
    }
    
    // if nothing matched, return uncategorized
    // TODO: add more keywords as users complain about wrong suggestions
    return 'Uncategorized';
}

/**
 * Anomaly detection using z-score method
 * if a transaction amount is way off from the average, flag it
 * found this approach on a data science blog, adapted for PHP
 */
function detectAnomaly($amount, $historical_avg, $historical_std) {
    if ($historical_std == 0 || $historical_avg == 0) {
        return false; // not enough data to judge
    }
    $zscore = ($amount - $historical_avg) / $historical_std;
    return abs($zscore) > 2; // 2 standard deviations = suspicious
}

/**
 * Simple moving average forecast for next month
 * uses weighted average where recent months matter more
 */
function forecastNextMonth($monthly_totals) {
    if (empty($monthly_totals)) return 0;
    
    // if only 1 month of data, just return that
    if (count($monthly_totals) == 1) return $monthly_totals[0];
    
    // weighted moving average - recent months get higher weight
    $n = count($monthly_totals);
    $weights = [];
    $total_weight = 0;
    
    for ($i = 0; $i < $n; $i++) {
        // first month gets weight 1, last month gets weight n
        $weights[$i] = ($i + 1);
        $total_weight += ($i + 1);
    }
    
    $forecast = 0;
    for ($i = 0; $i < $n; $i++) {
        $forecast += $monthly_totals[$i] * ($weights[$i] / $total_weight);
    }
    
    return round($forecast, 2);
}

/**
 * Calculate spending trend (increasing/decreasing/stable)
 * compares last 3 months average vs previous 3 months
 */
function spendingTrend($monthly_totals) {
    if (count($monthly_totals) < 6) {
        return ['direction' => 'insufficient_data', 'change_pct' => 0];
    }
    
    $recent = array_slice($monthly_totals, -3);
    $previous = array_slice($monthly_totals, -6, 3);
    
    $recent_avg = array_sum($recent) / 3;
    $previous_avg = array_sum($previous) / 3;
    
    if ($previous_avg == 0) return ['direction' => 'stable', 'change_pct' => 0];
    
    $change_pct = (($recent_avg - $previous_avg) / $previous_avg) * 100;
    
    if ($change_pct > 10) {
        $direction = 'increasing';
    } elseif ($change_pct < -10) {
        $direction = 'decreasing';
    } else {
        $direction = 'stable';
    }
    
    return ['direction' => $direction, 'change_pct' => round($change_pct, 1)];
}

/**
 * Get top spending categories
 * returns top N categories by total amount
 */
function topSpendingCategories($conn, $limit = 5) {
    // this queries the invoice_notes field... actually let me use a different approach
    // I'll store category info in invoice_items description for now
    // TODO: add a proper category field to invoices table
    
    $result = $conn->query("
        SELECT 
            CASE 
                WHEN LOWER(notes) LIKE '%rent%' OR LOWER(notes) LIKE '%utilities%' THEN 'Rent & Utilities'
                WHEN LOWER(notes) LIKE '%salary%' OR LOWER(notes) LIKE '%wages%' THEN 'Salaries'
                WHEN LOWER(notes) LIKE '%travel%' OR LOWER(notes) LIKE '%fuel%' THEN 'Travel'
                WHEN LOWER(notes) LIKE '%marketing%' OR LOWER(notes) LIKE '%ads%' THEN 'Marketing'
                WHEN LOWER(notes) LIKE '%office%' OR LOWER(notes) LIKE '%stationery%' THEN 'Office Expenses'
                ELSE 'General'
            END as category,
            COUNT(*) as invoice_count,
            SUM(total) as total_amount
        FROM invoices 
        WHERE status = 'paid'
        GROUP BY category
        ORDER BY total_amount DESC
        LIMIT $limit
    ");
    
    if (!$result) return [];
    return $result->fetch_all(PDO::FETCH_ASSOC);
}

/**
 * Simple text-based sentiment analysis for invoice notes/feedback
 * uses keyword matching - positive words vs negative words
 * TODO: this is super basic, maybe integrate with a proper NLP library later
 */
function analyzeSentiment($text) {
    $positive_words = [
        'good', 'great', 'excellent', 'satisfied', 'happy', 'recommend',
        'reliable', 'quality', 'fast', 'helpful', 'professional', 'prompt',
        'amazing', 'fantastic', 'perfect', 'wonderful', 'best', 'love',
        // hindi/indian context
        'accha', 'badhiya', 'sahi', 'ekdum'
    ];
    
    $negative_words = [
        'bad', 'poor', 'terrible', 'worst', 'slow', 'damaged', 'broken',
        'delayed', 'late', 'issue', 'problem', 'complaint', 'disappointed',
        'refund', 'cancel', 'defective', 'fault', 'error', 'wrong',
        // hindi/indian context
        'kharab', 'ganda', 'galat', 'dikkat'
    ];
    
    $text_lower = strtolower($text);
    $pos_count = 0;
    $neg_count = 0;
    
    foreach ($positive_words as $word) {
        if (strpos($text_lower, $word) !== false) $pos_count++;
    }
    
    foreach ($negative_words as $word) {
        if (strpos($text_lower, $word) !== false) $neg_count++;
    }
    
    if ($pos_count > $neg_count) return 'positive';
    if ($neg_count > $pos_count) return 'negative';
    return 'neutral';
}
?>
