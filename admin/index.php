<?php
session_start();
include("../includes/db.php");

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password' LIMIT 1");
    if ($res && mysqli_num_rows($res) === 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $err = "Invalid username or password.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f5f6fa} .card{max-width:420px;margin:80px auto;padding:20px;border-radius:12px}</style>
</head>
<body>
  <div class="card shadow-sm">
    <h4 class="mb-3">📚 Admin Login</h4>
    <?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err); ?></div><?php endif; ?>
    <form method="post">
      <input class="form-control mb-2" name="username" placeholder="Username" required>
      <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
      <button name="admin_login" class="btn btn-primary w-100">Login</button>
    </form>
    <div class="mt-3 text-muted small">Use your admin credentials to access the dashboard.</div>
  </div>
</body>
</html>

