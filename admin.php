<?php
session_start();
require 'config.php';
$mysqli = db_connect();

// Admin logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: admin.php'); // Redirect to login page
    exit;
}

// Admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($admin = $res->fetch_assoc()) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['username'];
            header('Location: admin.php');
            exit;
        } else {
            $err = 'Invalid admin credentials';
        }
    } else {
        $err = 'Invalid admin credentials';
    }
}

// Approve/reject/pending applications (only if logged in)
if (isset($_SESSION['admin']) && isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['action']==='approve')?'Approved':(($_GET['action']==='reject')?'Rejected':'Pending');
    $stmt = $mysqli->prepare("UPDATE applications SET status=? WHERE id=?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
}

// Fetch applications
$apps = [];
if (isset($_SESSION['admin'])) {
    $res = $mysqli->query("SELECT a.*, s.name, s.email FROM applications a LEFT JOIN students s ON s.id=a.student_id ORDER BY submitted_at DESC");
    if ($res) $apps = $res->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Panel</title>
<link rel="stylesheet" href="styles.css">
<script>
function confirmAction(action){ 
    return confirm('Are you sure you want to '+action+' this application?'); 
}
</script>
</head>
<body>
<div class="container">
<h1>Admin Panel</h1>

<?php if(isset($err)) echo "<div class='err'>".htmlspecialchars($err)."</div>"; ?>

<?php if(!isset($_SESSION['admin'])){ ?>
<div class="box">
<h2>Admin Login</h2>
<form method="post">
<input name="username" required placeholder="Username">
<input name="password" type="password" required placeholder="Password">
<button name="admin_login" type="submit">Login</button>
</form>
<p><a href="index.php">Back to Home</a></p>
</div>
<?php exit; } ?>

<p>Signed in as <?php echo htmlspecialchars($_SESSION['admin']); ?> | <a href="admin.php?logout=1">Logout</a></p>

<div class="box">
<h2>Applications (<?php echo count($apps); ?>)</h2>
<?php if(count($apps)==0){ echo "<p>No applications yet.</p>"; } else { ?>
<table class="table">
<tr>
<th>ID</th>
<th>Applicant</th>
<th>Program</th>
<th>GPA</th>
<th>Status</th>
<th>Submitted</th>
<th>Actions</th>
</tr>

<?php foreach($apps as $a){ ?>
<tr>
<td><?php echo $a['id'];?></td>
<td><?php echo htmlspecialchars($a['name']); ?><br><small><?php echo htmlspecialchars($a['email']); ?></small></td>
<td><?php echo htmlspecialchars($a['program']); ?></td>
<td><?php echo htmlspecialchars($a['gpa']); ?></td>
<td><?php echo htmlspecialchars($a['status']); ?></td>
<td><?php echo htmlspecialchars($a['submitted_at']); ?></td>
<td>
<a href="admin.php?id=<?php echo $a['id'];?>&action=approve" onclick="return confirmAction('approve');">Approve</a> |
<a href="admin.php?id=<?php echo $a['id'];?>&action=reject" onclick="return confirmAction('reject');">Reject</a> |
<a href="admin.php?id=<?php echo $a['id'];?>&action=pending" onclick="return confirmAction('set pending');">Set Pending</a>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>
</div>
</div>
</body>
</html>
