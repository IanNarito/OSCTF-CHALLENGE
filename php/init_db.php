<?php
// run: php php/init_db.php
$dbfile = __DIR__ . '/../storage/osf_bank.sqlite';
if (file_exists($dbfile)) {
    echo "DB already exists at $dbfile\n";
    exit;
}
try {
    $db = new PDO('sqlite:' . $dbfile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("
        CREATE TABLE users (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          username TEXT,
          password TEXT,
          fullname TEXT
        );
    ");
    $stmt = $db->prepare("INSERT INTO users (username, password, fullname) VALUES (?, ?, ?)");
    $stmt->execute(['student','p@ssw0rd123','CTF Student']);
    $stmt->execute(['alice','alicepass','Alice Tester']);
    $stmt->execute(['bob','bobpass','Bob Tester']);

    echo "SQLite DB created at $dbfile\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
