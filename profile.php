<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$user_id  = (int)$_SESSION["user_id"];

$email = "Not available";
$memberSince = date("F Y");

// ✅ Check columns exist first (so no crash)
$columns = [];
$res = $conn->query("SHOW COLUMNS FROM users");
if ($res) {
    while ($c = $res->fetch_assoc()) {
        $columns[] = $c['Field'];
    }
}

$hasEmail = in_array("email", $columns);
$hasCreatedAt = in_array("created_at", $columns);

// ✅ Build query based on available columns
$sql = "SELECT ";
$sql .= $hasEmail ? "email" : "'' AS email";
$sql .= ", ";
$sql .= $hasCreatedAt ? "created_at" : "NULL AS created_at";
$sql .= " FROM users WHERE id=? LIMIT 1";

$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $userData = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($userData) {
        if ($hasEmail && !empty($userData["email"])) {
            $email = $userData["email"];
        }
        if ($hasCreatedAt && !empty($userData["created_at"])) {
            $memberSince = date("F Y", strtotime($userData["created_at"]));
        }
    }
} else {
    // If prepare fails, show the reason (temporary for debugging)
    // echo "Prepare failed: " . htmlspecialchars($conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{
  --primary:#6d28d9;
  --border:#e5e7eb;
  --shadow:0 10px 25px rgba(17,24,39,.06);
}
body{
  margin:0;
  font-family: ui-sans-serif, system-ui;
  background: radial-gradient(800px 400px at 10% 0%, #ede9fe 0%, transparent 60%),
              radial-gradient(800px 400px at 90% 10%, #cffafe 0%, transparent 60%),
              #f6f7fb;
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
  padding:20px;
}
.card{
  background:white;
  border:1px solid var(--border);
  border-radius:20px;
  padding:30px;
  max-width:440px;
  width:100%;
  box-shadow: var(--shadow);
  text-align:center;
}
.avatar{
  width:90px;
  height:90px;
  border-radius:50%;
  background: linear-gradient(135deg,#6d28d9,#7c3aed);
  display:flex;
  align-items:center;
  justify-content:center;
  color:white;
  font-size:36px;
  font-weight:bold;
  margin:0 auto 15px;
}
h2{ margin:5px 0; }
.sub{ color:#6b7280; margin-bottom:20px; }
.info{
  text-align:left;
  background:#f9fafb;
  padding:15px;
  border-radius:12px;
  margin-top:15px;
  border:1px solid var(--border);
}
.info p{ margin:6px 0; font-size:15px; }
.btn{
  display:block;
  margin-top:14px;
  padding:12px;
  border-radius:12px;
  text-decoration:none;
  font-weight:bold;
  text-align:center;
}
.btn-primary{
  background:linear-gradient(135deg,#6d28d9,#7c3aed);
  color:white;
}
.btn-outline{
  border:1px solid var(--border);
  background:white;
  color:#111827;
}
.btn-danger{
  background:#fee2e2;
  color:#b91c1c;
}
.back{
  display:block;
  margin-top:18px;
  text-decoration:none;
  color:var(--primary);
  font-weight:bold;
}
.note{
  margin-top:10px;
  font-size:12px;
  color:#6b7280;
}
</style>
</head>
<body>

<div class="card">
  <div class="avatar"><?= strtoupper(substr($username,0,1)) ?></div>
  <h2><?= htmlspecialchars($username) ?></h2>
  <div class="sub">Welcome back 👋</div>

  <div class="info">
    <p><b>Username:</b> <?= htmlspecialchars($username) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($email) ?></p>
    <p><b>Member Since:</b> <?= htmlspecialchars($memberSince) ?></p>
    <p><b>Status:</b> Active</p>
  </div>

  <a href="#" class="btn btn-primary">✏ Edit Profile</a>
  <a href="#" class="btn btn-outline">🔒 Change Password</a>
  <a href="logout.php" class="btn btn-danger">🚪 Logout</a>

  <a href="index.php" class="back">⬅ Back to Dashboard</a>

  <div class="note">
    If email shows "Not available", add <b>email</b> column in users table.
  </div>
</div>

</body>
</html>
