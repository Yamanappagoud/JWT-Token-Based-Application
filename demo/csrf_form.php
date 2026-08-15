<?php
require_once __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf($token)) {
        logEvent($pdo, null, 'csrf_fail', 'CSRF verification failed on demo form');
        echo "<p>CSRF verification failed.</p><p><a href='index.php'>Back</a></p>";
        exit;
    }
    logEvent($pdo, null, 'csrf_success', 'CSRF-protected form submitted');
    echo "<p>CSRF-protected action completed successfully.</p><p><a href='index.php'>Back</a></p>";
    exit;
}

// GET shows a simple form
$csrf = generate_csrf();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CSRF Demo</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <h1>CSRF Demo Form</h1>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?php echo safe_html($csrf); ?>">
      <label>Example data <input name="data"></label>
      <button>Submit</button>
    </form>
    <p><a href="index.php">Home</a></p>
  </main>
</body>
</html>
