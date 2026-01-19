<?php
require "config.php";
$msg = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT user_id, full_name, role, password_hash FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user["password_hash"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg = "Invalid email or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-wrap">
  <div class="left">
    <div class="brand">LearnLink</div>

    <div class="hero">
      <div class="illus"></div>
      <div class="hero-text">
        <h1>Welcome to LearnLink</h1>
        <p>A centralized platform for students to upload, search, and access learning materials in one place.</p>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Sign In</h2>
    <p class="sub">Sign in to your account</p>

    <?php if ($msg): ?>
      <div class="alert error"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="field">
        <label class="label">Email</label>
        <input class="input" name="email" type="email" placeholder="you@example.com" required>
      </div>

      <div class="field">
        <label class="label">Password</label>
        <input class="input" name="password" type="password" placeholder="••••••••" required>
      </div>

      <button class="btn" type="submit">Sign In</button>

      <div class="row">
        <a class="link" href="register.php">Create account</a>
        <a class="link" href="index.php">Go to Home</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
