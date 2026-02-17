<?php
require "config.php";
require "auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title !== "" && $content !== "") {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $_SESSION["user_id"]]);

        header("Location: index.php");
        exit();
    } else {
        $error = "Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-center">

<div class="form-card">
    <h2 class="form-title">Create Post</h2>

    <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Content</label>
        <textarea name="content" rows="6" required></textarea>

        <div class="button-group">
            <button class="primary-btn" type="submit">Save</button>
            <a class="secondary-btn" href="index.php">Back</a>
        </div>
    </form>
</div>

</body>
</html>
