<?php
require "config.php";
$msg = "";
$isSuccess = false;

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email     = trim($_POST["email"]);
    $password  = $_POST["password"];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(full_name,email,password_hash) VALUES (?,?,?)");
    $stmt->bind_param("sss", $full_name, $email, $hash);

    if ($stmt->execute()) {
        $msg = "Account created! Please login.";
        $isSuccess = true;
    } else {
        $msg = "Register failed: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-wrap">
  <div class="left">
    <div class="brand">LearnLink</div>

    <div class="hero">
      <div class="illus"></div>
      <div class="hero-text">
        <h1>Join LearnLink</h1>
        <p>Create your account to upload and access shared study materials quickly and securely.</p>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Create Account</h2>
    <p class="sub">Register a new account</p>

    <?php if ($msg): ?>
      <div class="alert <?= $isSuccess ? "success" : "error" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="field">
        <label class="label">Full Name</label>
        <input class="input" name="full_name" type="text" placeholder="Your name" required>
      </div>

      <div class="field">
        <label class="label">Email</label>
        <input class="input" name="email" type="email" placeholder="you@example.com" required>
      </div>

      <div class="field">
        <label class="label">Password</label>
        <input class="input" name="password" type="password" placeholder="Create a password" required>
      </div>

      <button class="btn" type="submit">Create Account</button>

      <div class="row">
        <a class="link" href="login.php">Already have an account?</a>
        <a class="link" href="index.php">Go to Home</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
