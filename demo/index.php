<?php
require_once __DIR__ . '/../init.php';
$csrf = generate_csrf();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>WBox Security — Demo Login</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <h1>WBox Security — Demo</h1>
    <p>Use <strong>Register</strong> to create a demo user, then Login.</p>

    <section class="card">
      <h2>Register</h2>
      <form action="register.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo safe_html($csrf); ?>">
        <label>Username <input name="username" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Roles (comma separated) <input name="roles" value="user"></label>
        <button type="submit">Register</button>
      </form>
    </section>

    <section class="card">
      <h2>Login</h2>
      <form action="login.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo safe_html($csrf); ?>">
        <label>Username <input name="username" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit">Login</button>
      </form>
    </section>

    <nav>
      <a href="dashboard.php">Go to Dashboard (protected)</a> |
      <a href="csrf_form.php">CSRF form demo</a> |
      <a href="logout.php">Logout / Revoke</a>
    </nav>
  </main>
</body>
</html>
