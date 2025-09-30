<?php
session_start();
require 'config.php';
$mysqli = db_connect();

// Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if ($name && $email && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO students (name,email,password) VALUES (?,?,?)');
        $stmt->bind_param('sss', $name, $email, $hash);
        if ($stmt->execute()) $msg = 'Registration successful. Please login.';
        else $err = 'Error: '.$mysqli->error;
    }
}

// Student login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $stmt = $mysqli->prepare('SELECT id,name,password FROM students WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        } else $err = 'Invalid credentials';
    } else $err = 'Invalid credentials';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Scholarship Management</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Scholarship Management</h1>
<?php if(isset($msg)) echo "<div class='msg'>".htmlspecialchars($msg)."</div>"; ?>
<?php if(isset($err)) echo "<div class='err'>".htmlspecialchars($err)."</div>"; ?>

<div class="box">
<h2>Student Registration</h2>
<form method="post">
<input name="name" required placeholder="Full Name">
<input name="email" required placeholder="Email">
<input name="password" type="password" required placeholder="Password">
<button name="register" type="submit">Register</button>
</form>
</div>

<div class="box">
<h2>Student Login</h2>
<form method="post">
<input name="email" required placeholder="Email">
<input name="password" type="password" required placeholder="Password">
<button name="login" type="submit">Login</button>
</form>
<p>Admin? <a href="admin.php">Go to Admin Panel</a></p>
</div>
</div>
</body>
</html>
