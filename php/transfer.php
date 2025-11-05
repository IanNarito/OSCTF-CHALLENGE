<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.html");
    exit;
}

$recipient = $_POST['recipient'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);

// MEDIUM CHALLENGE 2 behavior:
// If the logged-in user uses the credentials from the backup SQL (student / p@ssw0rd123)
// and executes a transfer to a specific recipient/amount pattern, reveal the flag.
// We DO NOT introduce other vulnerabilities; this is an application logic path.
$current_user = $_SESSION['user'];

$flag = "OSCTF{medium_transfer_flag_2025}";

if ($current_user === 'student' && strtolower(trim($recipient)) === 'investments' && $amount >= 1000) {
    // show the flag as transfer confirmation
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Transfer Complete</title></head><body>";
    echo "<h2>Transfer Successful</h2>";
    echo "<p>Sent PHP " . htmlspecialchars(number_format($amount,2)) . " to Investments.</p>";
    echo "<p><strong>FLAG:</strong> " . htmlspecialchars($flag) . "</p>";
    echo "<p><a href='dashboard.php'>Back to dashboard</a></p>";
    echo "</body></html>";
    exit;
} else {
    // generic success page (no flag)
    header("Location: dashboard.php");
    exit;
}
