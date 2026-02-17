<?php
session_start();
require_once "config.php";

// SEARCH
$q = $_GET['q'] ?? '';
$q = trim($q);

// PAGINATION
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// COUNT POSTS
if ($q !== '') {
    $search = "%$q%";
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM posts WHERE title LIKE ? OR content LIKE ?");
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
} else {
    $total = (int)$conn->query("SELECT COUNT(*) AS total FROM posts")->fetch_assoc()['total'];
}

$totalPages = ($total > 0) ? (int)ceil($total / $limit) : 1;
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $limit;

// FETCH POSTS
if ($q !== '') {
    $stmt = $conn->prepare("SELECT id, title, content, created_at FROM posts
                            WHERE title LIKE ? OR content LIKE ?
                            ORDER BY created_at DESC
                            LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $search, $search, $limit, $offset);
} else {
    $stmt = $conn->prepare("SELECT id, title, content, created_at FROM posts
                            ORDER BY created_at DESC
                            LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$posts = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    :root{
      --bg:#f6f7fb;
      --card:#ffffff;
      --text:#111827;
      --muted:#6b7280;
      --border:#e5e7eb;
      --primary:#6d28d9;
      --primary2:#7c3aed;
      --shadow: 0 10px 25px rgba(17,24,39,.06);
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

    .container{ max-width: 980px; margin: 0 auto; }

    .header{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:16px;
      margin-bottom:12px;
    }

    .title-wrap h1{
      margin:0;
      font-size: 44px;
      letter-spacing: -0.02em;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding: 12px 16px;
      border-radius: 14px;
      border: 1px solid var(--border);
      background: linear-gradient(180deg, #fff, #fafafa);
      text-decoration:none;
      color: var(--text);
      box-shadow: var(--shadow);
      transition: transform .08s ease, box-shadow .2s ease;
      font-weight: 900;
      white-space: nowrap;
    }
    .btn:hover{ transform: translateY(-1px); }
    .btn-primary{
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--primary2));
      color: white;
    }

    .meta{
      color: var(--muted);
      font-size: 14px;
      margin: 6px 0 12px;
    }
    .meta a{
      color: var(--primary);
      font-weight: 900;
      text-decoration:none;
    }

    .toolbar{
      display:flex;
      flex-wrap:wrap;
      gap:12px;
      align-items:center;
      justify-content:space-between;
      margin: 10px 0 18px;
    }

    .search{
      flex: 1;
      min-width: 260px;
      display:flex;
      gap:10px;
      align-items:center;
      background: rgba(255,255,255,.75);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 10px;
      box-shadow: var(--shadow);
    }
    .search input{
      flex:1;
      border:none;
      outline:none;
      padding: 10px 12px;
      font-size: 16px;
      background: transparent;
    }
    .search button{
      border:none;
      cursor:pointer;
      padding: 10px 14px;
      border-radius: 14px;
      background: #111827;
      color: #fff;
      font-weight: 900;
    }

    .grid{ display:grid; gap:16px; }

    .post{
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 18px 18px 16px;
      box-shadow: var(--shadow);
    }

    .post h2{
      margin: 0 0 10px;
      font-size: 34px;
      letter-spacing: -0.02em;
    }
    .post p{
      margin: 0 0 12px;
      font-size: 18px;
      line-height: 1.6;
      color:#111827;
    }
    .post .muted{
      color: var(--muted);
      font-size: 14px;
      margin-top: 6px;
    }

    .actions{
      display:flex;
      gap:10px;
      margin-top: 12px;
      flex-wrap:wrap;
    }
    .link-btn{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding: 10px 12px;
      border-radius: 12px;
      border: 1px solid var(--border);
      background: #fff;
      text-decoration:none;
      color: var(--text);
      font-weight: 900;
    }
    .link-danger{
      border-color: #fecaca;
      color:#b91c1c;
      background: #fff5f5;
    }

    .pagination{
      margin-top: 18px;
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      align-items:center;
    }
    .pagination a, .pagination strong{
      padding: 10px 12px;
      border-radius: 14px;
      border:1px solid var(--border);
      text-decoration:none;
      background:#fff;
      color: var(--text);
      font-weight:900;
      box-shadow: var(--shadow);
    }
    .pagination strong{
      background: #111827;
      color:#fff;
      border-color:#111827;
    }

    /* ✅ PROFILE MENU */
    .profile-menu{
      position: relative;
      display: inline-block;
    }
    .profile-btn{
      display:inline-flex;
      align-items:center;
      gap:10px;
      background: white;
      border: 1px solid var(--border);
      padding: 10px 14px;
      border-radius: 12px;
      font-weight: 900;
      cursor: pointer;
      box-shadow: var(--shadow);
      user-select:none;
    }
    .profile-dropdown{
      display: none;
      position: absolute;
      right: 0;
      top: 46px;
      background: white;
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: var(--shadow);
      overflow: hidden;
      min-width: 180px;
      z-index: 100;
    }
    .profile-dropdown a{
      display: block;
      padding: 10px 14px;
      text-decoration: none;
      color: var(--text);
      font-weight: 800;
    }
    .profile-dropdown a:hover{
      background: #f3f4f6;
    }

    @media (max-width: 600px){
      .title-wrap h1{ font-size: 34px; }
      .post h2{ font-size: 26px; }
      .post p{ font-size: 16px; }
    }
  </style>
</head>

<body>
<div class="container">

  <div class="header">
    <div class="title-wrap">
      <h1>My Blog Posts</h1>
    </div>

    <a href="add.php" class="btn btn-primary">➕ Add Post</a>
  </div>

  <!-- ✅ PROFILE (Requested) -->
  <?php if(isset($_SESSION["username"])): ?>
    <div class="profile-menu" style="margin-bottom: 10px;">
      <div class="profile-btn" onclick="toggleMenu()">
        👤 <?= htmlspecialchars($_SESSION["username"]) ?> ▾
      </div>

      <div id="profileDropdown" class="profile-dropdown">
        <a href="profile.php">👤 View Profile</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    </div>
  <?php else: ?>
    <p class="meta">
      <a href="login.php">Login</a> | <a href="register.php">Register</a>
    </p>
  <?php endif; ?>

  <div class="toolbar">
    <form class="search" method="GET">
      <input type="text" name="q" placeholder="Search by title or content..." value="<?= htmlspecialchars($q) ?>">
      <button type="submit">Search</button>
    </form>
  </div>

  <p class="meta">Total posts: <?= (int)$total ?> | Page <?= (int)$page ?> of <?= (int)$totalPages ?></p>

  <div class="grid">
    <?php if ($posts && $posts->num_rows > 0): ?>
      <?php while ($row = $posts->fetch_assoc()): ?>
        <div class="post">
          <h2><?= htmlspecialchars($row['title']) ?></h2>
          <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
          <div class="muted"><?= htmlspecialchars($row['created_at']) ?></div>

          <div class="actions">
            <a class="link-btn" href="edit.php?id=<?= (int)$row['id'] ?>">✏ Edit</a>
            <a class="link-btn link-danger"
               href="delete.php?id=<?= (int)$row['id'] ?>"
               onclick="return confirm('Delete this post?')">🗑 Delete</a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="post">No posts found.</div>
    <?php endif; ?>
  </div>

  <div class="pagination">
    <?php
      $params = [];
      if ($q !== '') $params['q'] = $q;

      if ($page > 1) {
        $params['page'] = $page - 1;
        echo '<a href="?' . http_build_query($params) . '">⬅ Prev</a>';
      }

      for ($i = 1; $i <= $totalPages; $i++) {
        $params['page'] = $i;
        if ($i == $page) {
          echo "<strong>$i</strong>";
        } else {
          echo '<a href="?' . http_build_query($params) . "\">$i</a>";
        }
      }

      if ($page < $totalPages) {
        $params['page'] = $page + 1;
        echo '<a href="?' . http_build_query($params) . '">Next ➡</a>';
      }
    ?>
  </div>

</div>

<script>
function toggleMenu(){
  const menu = document.getElementById("profileDropdown");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

window.onclick = function(e){
  if (!e.target.closest('.profile-menu')) {
    const menu = document.getElementById("profileDropdown");
    if(menu) menu.style.display = "none";
  }
}
</script>

</body>
</html>
