<?php
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$msg = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title   = trim($_POST["title"]);
    $subject = trim($_POST["subject"]);

    if (!isset($_FILES["note_file"]) || $_FILES["note_file"]["error"] !== UPLOAD_ERR_OK) {
        $msg = "Please choose a file.";
    } else {
        $allowed = ["pdf", "txt"];
        $fileTmp  = $_FILES["note_file"]["tmp_name"];
        $fileName = $_FILES["note_file"]["name"];
        $fileSize = $_FILES["note_file"]["size"];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $msg = "Only PDF or TXT allowed.";
        } elseif ($fileSize > 2 * 1024 * 1024) {
            $msg = "File too large. Max 2MB.";
        } else {
            $safeOriginal = preg_replace("/[^a-zA-Z0-9._-]/", "_", $fileName);
            $newName = time() . "_" . $safeOriginal;
            $targetPath = "uploads/" . $newName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $stmt = $conn->prepare("
                    INSERT INTO notes(user_id,title,subject,file_name,file_path,file_type,file_size)
                    VALUES (?,?,?,?,?,?,?)
                ");
                $stmt->bind_param(
                    "isssssi",
                    $_SESSION["user_id"],
                    $title,
                    $subject,
                    $fileName,
                    $targetPath,
                    $ext,
                    $fileSize
                );

                if ($stmt->execute()) {
                    $msg = "Upload successful!";
                    $isSuccess = true;
                } else {
                    $msg = "DB error: " . $stmt->error;
                }
            } else {
                $msg = "Failed to save file. Check uploads folder permission.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload Notes</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .hint{ color: var(--muted); font-size: 13px; margin: 8px 0 0; }
    .form-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:10px;
      margin-top:12px;
    }
    @media (max-width: 820px){
      .form-grid{ grid-template-columns: 1fr; }
    }
    .full{ grid-column: 1 / -1; }
    .alert{
      border:1px solid var(--line);
      border-radius:12px;
      padding:12px 14px;
      background: rgba(255,255,255,.05);
      margin-top:12px;
    }
    .alert.success{ border-color: rgba(91,255,196,.35); }
    .alert.error{ border-color: rgba(255,79,79,.35); }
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
      <h1>Upload Notes</h1>
      <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <p class="hint">
      Upload your learning materials to the centralized library. Allowed: <b>PDF</b> or <b>TXT</b> (Max 2MB).
    </p>

    <?php if ($msg): ?>
      <div class="alert <?= $isSuccess ? "success" : "error" ?>">
        <?= htmlspecialchars($msg) ?>
        <?php if ($isSuccess): ?>
          <div class="hint" style="margin-top:6px;">You can view it in the Notes Library.</div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="form-grid">
        <input class="input" name="title" placeholder="Title (e.g., Chapter 1 Notes)" required>
        <input class="input" name="subject" placeholder="Subject (e.g., Database)" required>

        <input class="input full" type="file" name="note_file" required>

        <button class="btn full" type="submit">📤 Upload</button>
      </div>
    </form>

    <div class="footer-actions">
      <a class="btn secondary" href="notes_list.php">📚 View Notes Library</a>
      <a class="btn secondary" href="upload_note.php">Upload Another</a>
    </div>
  </div>
</div>

</body>
</html>
