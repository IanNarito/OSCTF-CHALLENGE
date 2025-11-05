<?php
session_start();
// simple login that uses the SQLite DB created by init_db.php
$dbfile = __DIR__ . '/../storage/osf_bank.sqlite';
if (!file_exists($dbfile)) {
    // friendly message telling instructor to run init_db.php
    die("Database not found. As instructor, run php php/init_db.php to create the DB.");
}

try {
    $db = new PDO('sqlite:' . $dbfile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        $_SESSION['user'] = $user['username'];
        header("Location: ../php/dashboard.php");
        exit;
    } else {
        header("Location: ../index.html");
        exit;
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
