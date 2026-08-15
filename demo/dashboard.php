<?php
require_once __DIR__ . '/../init.php';

// Verify auth
$payload = isAuthenticated($pdo);
if (!$payload) {
    header('HTTP/1.1 401 Unauthorized');
    echo "<p>Not authenticated. <a href='index.php'>Login</a></p>";
    exit;
}

// show user info
$user_id = (int)$payload['sub'];
$roles = isset($payload['roles']) ? $payload['roles'] : [];

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard — WBox Security Demo</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <h1>Dashboard</h1>
    <p>Welcome, user ID: <?php echo safe_html($user_id); ?>.</p>
    <p>Your roles: <?php echo safe_html(implode(', ', $roles)); ?></p>
    <p>Token issued at: <?php echo isset($payload['iat']) ? date('c', $payload['iat']) : 'n/a'; ?></p>

    <section class="card">
      <h3>Protected action</h3>
      <form action="csrf_form.php" method="post">
        <?php $csrf = generate_csrf(); ?>
        <input type="hidden" name="csrf_token" value="<?php echo safe_html($csrf); ?>">
        <button type="submit">Submit protected action</button>
      </form>
    </section>

    <nav>
      <a href="index.php">Home</a> |
      <a href="logout.php">Logout</a>
    </nav>
  </main>
</body>
</html>
