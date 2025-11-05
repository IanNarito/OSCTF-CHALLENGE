<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.html");
    exit;
}
$user = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Dashboard - Open Source Financial Bank</title>
  <link rel="stylesheet" href="../css/styles.css" />
</head>
<body>
  <header class="brand">
    <h1>Open Source Financial Bank</h1>
    <p class="tag">Welcome, <?php echo $user; ?></p>
  </header>

  <main class="card">
    <section>
      <h2>Accounts</h2>
      <p>Balance: PHP 100,000.00</p>
      <form action="transfer.php" method="post">
        <label>Recipient Account
          <input name="recipient" type="text" required />
        </label>
        <label>Amount
          <input name="amount" type="number" required />
        </label>
        <div class="actions">
          <button type="submit" class="btn">Send</button>
          <a href="logout.php" class="btn" style="background:#ccc;color:#123;">Logout</a>
        </div>
      </form>
    </section>

    <aside class="hints">
      <h3>Lab notes</h3>
      <p>Find the backup files and other misconfigurations around the site for medium/hard flags.</p>
    </aside>
  </main>
</body>
</html>
