<?php
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$fullName = $_SESSION["full_name"];
$role     = $_SESSION["role"];

// Small stats (optional but makes it look pro)
$noteCount = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM notes");
if ($stmt && $stmt->execute()) {
    $res = $stmt->get_result()->fetch_assoc();
    $noteCount = (int)($res["total"] ?? 0);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Small dashboard extras */
    .grid{
      display:grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap:12px;
      margin-top:14px;
    }
    @media (max-width: 820px){
      .grid{ grid-template-columns: 1fr; }
    }
    .stat{
      border:1px solid var(--line);
      border-radius:14px;
      padding:14px;
      background: rgba(255,255,255,.05);
    }
    .stat .label{ color: var(--muted); font-size: 12px; letter-spacing:.08em; text-transform:uppercase; }
    .stat .value{ font-size: 22px; font-weight: 800; margin-top:6px; }
    .actions{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-top:12px;
    }
    .btn.secondary{
      background: rgba(255,255,255,.08);
      border: 1px solid var(--line);
      color: var(--text);
    }
    .btn.secondary:hover{ background: rgba(255,255,255,.12); }
  </style>
</head>
<body>

<div class="container">
  <div class="card">
    <div class="header">
      <h1>Dashboard</h1>
      <a href="logout.php">Logout</a>
    </div>

    <p style="margin:0; color:var(--muted);">
      Welcome back, <b><?= htmlspecialchars($fullName) ?></b>
      <span class="badge" style="margin-left:8px;"><?= htmlspecialchars($role) ?></span>
    </p>

    <div class="grid">
      <div class="stat">
        <div class="label">Total Notes in Library</div>
        <div class="value"><?= $noteCount ?></div>
      </div>
      <div class="stat">
        <div class="label">Your Access</div>
        <div class="value">Student</div>
      </div>
      <div class="stat">
        <div class="label">Status</div>
        <div class="value">Active</div>
      </div>
    </div>

    <div class="actions">
      <a class="btn" href="upload_note.php">📤 Upload Notes</a>
      <a class="btn secondary" href="notes_list.php">📚 View Notes Library</a>
    </div>

  </div>
</div>

</body>
</html>
