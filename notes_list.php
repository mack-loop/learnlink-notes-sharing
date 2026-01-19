<?php
require "config.php";

// Only logged-in users can view
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Always define variables (fix warning)
$search  = $_GET["q"] ?? "";
$subject = $_GET["subject"] ?? "";

// Get subjects for dropdown
$subRes = $conn->query("SELECT DISTINCT subject FROM notes ORDER BY subject ASC");

// Build notes query
$sql = "SELECT n.note_id, n.title, n.subject, n.file_name, n.file_path, n.uploaded_at, u.full_name
        FROM notes n
        JOIN users u ON n.user_id = u.user_id
        WHERE 1=1";

$params = [];
$types  = "";

if ($search !== "") {
    $sql .= " AND (n.title LIKE ? OR n.subject LIKE ? OR u.full_name LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}

if ($subject !== "") {
    $sql .= " AND n.subject = ?";
    $params[] = $subject;
    $types .= "s";
}

$sql .= " ORDER BY n.uploaded_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>All Shared Notes</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
  <div class="card">
    <div class="header">
      <h1>All Shared Notes</h1>
      <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <form method="get" class="toolbar">
      <input class="input" name="q" placeholder="Search title/subject/uploader..." value="<?= htmlspecialchars($search) ?>">
      <select class="select" name="subject">
        <option value="">All Subjects</option>
        <?php while($s = $subRes->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($s["subject"]) ?>" <?= ($subject===$s["subject"] ? "selected" : "") ?>>
            <?= htmlspecialchars($s["subject"]) ?>
          </option>
        <?php endwhile; ?>
      </select>
      <button class="btn" type="submit">Search</button>
    </form>

    <div class="table-wrap">
      <table>
        <tr>
          <th>Title</th>
          <th>Subject</th>
          <th>Uploaded By</th>
          <th>Date</th>
          <th>File</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row["title"]) ?></td>
          <td><span class="badge"><?= htmlspecialchars($row["subject"]) ?></span></td>
          <td><?= htmlspecialchars($row["full_name"]) ?></td>
          <td><?= htmlspecialchars($row["uploaded_at"]) ?></td>
          <td>
            <a href="<?= htmlspecialchars($row["file_path"]) ?>" download>
              Download
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <div class="footer-actions">
      <a class="btn" href="upload_note.php">Upload Notes</a>
    </div>
  </div>
</div>

</body>
</html>
