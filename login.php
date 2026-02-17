<?php
session_start();
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST["login"]); // email OR username
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email=? OR username=?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        if (password_verify($password, $row["password"])) {
            $_SESSION["username"] = $row["username"];
            $_SESSION["user_id"] = $row["id"];
            header("Location: index.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{font-family:Arial;background:#f6f7fb;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:#fff;padding:25px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,.1);width:320px;}
input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ccc;}
button{width:100%;padding:10px;border:none;background:#6d28d9;color:white;border-radius:8px;font-weight:bold;}
.err{color:red;}
a{text-decoration:none;color:#6d28d9;}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if($error): ?><p class="err"><?= $error ?></p><?php endif; ?>

<form method="POST">
  <input name="login" placeholder="Email or Username">
  <input name="password" type="password" placeholder="Password">
  <button>Login</button>
</form>

<p>New user? <a href="register.php">Register</a></p>
</div>

</body>
</html>
