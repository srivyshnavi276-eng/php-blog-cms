<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $content === "") {
        $error = "Title and Content are required.";
    } else {
        $user_id = $_SESSION["user_id"] ?? 1;

        $sql = "INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $content, $user_id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Post</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root{
      --bg:#f6f7fb; --card:#fff; --text:#111827; --muted:#6b7280;
      --border:#e5e7eb; --shadow:0 10px 25px rgba(17,24,39,.06);
      --radius:18px;
    }
    *{ box-sizing:border-box; }
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
      background: radial-gradient(1200px 600px at 10% 0%, #ede9fe 0%, transparent 55%),
                  radial-gradient(1200px 600px at 90% 10%, #cffafe 0%, transparent 55%),
                  var(--bg);
      color: var(--text);
      padding: 28px 16px;
    }
    .box{
      max-width: 820px;
      margin: auto;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 22px;
      box-shadow: var(--shadow);
    }
    h2{ margin:0 0 14px; font-size: 34px; letter-spacing:-0.02em; }
    label{ font-weight:800; display:block; margin-top: 12px; }
    input, textarea{
      width:100%;
      padding: 12px 14px;
      margin-top: 8px;
      border-radius: 14px;
      border: 1px solid var(--border);
      outline:none;
      font-size: 16px;
      background: #fff;
    }
    textarea{ resize: vertical; min-height: 160px; }
    .row{ display:flex; gap:12px; margin-top: 14px; align-items:center; flex-wrap:wrap; }
    .btn{
      padding: 12px 16px;
      border-radius: 14px;
      border: none;
      cursor:pointer;
      font-weight: 900;
      background: linear-gradient(135deg, #6d28d9, #7c3aed);
      color:#fff;
    }
    .back{
      text-decoration:none;
      color: var(--text);
      font-weight: 800;
      padding: 10px 12px;
      border:1px solid var(--border);
      border-radius: 14px;
      background:#fff;
    }
    .err{ color:#b91c1c; font-weight:800; margin: 10px 0; }
  </style>
</head>
<body>
  <div class="box">
    <h2>➕ Add New Post</h2>

    <?php if ($error): ?>
      <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Title</label>
      <input type="text" name="title" placeholder="Enter post title..." required>

      <label>Content</label>
      <textarea name="content" placeholder="Write your post content..." required></textarea>

      <div class="row">
        <button class="btn" type="submit">Save Post</button>
        <a class="back" href="index.php">⬅ Back</a>
      </div>
    </form>
  </div>
</body>
</html>
