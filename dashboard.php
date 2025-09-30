<?php
session_start();
require 'config.php';
if(!isset($_SESSION['student_id'])) { header('Location: index.php'); exit; }
$mysqli = db_connect();
$student_id = intval($_SESSION['student_id']);

// Submit application
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['apply'])){
    $program = trim($_POST['program']);
    $gpa = trim($_POST['gpa']);
    $statement = trim($_POST['statement']);
    $stmt = $mysqli->prepare('INSERT INTO applications (student_id,program,gpa,statement,status,submitted_at) VALUES (?,?,?,?, "Pending", NOW())');
    $stmt->bind_param('isss',$student_id,$program,$gpa,$statement);
    if($stmt->execute()) $msg = 'Application submitted. ID: '.$stmt->insert_id;
    else $err = 'Error: '.$mysqli->error;
}

// Fetch student's applications
$stmt = $mysqli->prepare('SELECT * FROM applications WHERE student_id=? ORDER BY submitted_at DESC');
$stmt->bind_param('i',$student_id);
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard - Scholarship</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Dashboard</h1>
<p>Logged in as <?php echo htmlspecialchars($_SESSION['student_name']); ?> | <a href="logout.php">Logout</a></p>

<?php if(isset($msg)) echo "<div class='msg'>".htmlspecialchars($msg)."</div>"; ?>
<?php if(isset($err)) echo "<div class='err'>".htmlspecialchars($err)."</div>"; ?>

<div class="box">
<h2>Apply for Scholarship</h2>
<form method="post">
<input name="program" required placeholder="Program Name">
<input name="gpa" required placeholder="GPA">
<textarea name="statement" required placeholder="Short Statement"></textarea>
<button name="apply" type="submit">Submit Application</button>
</form>
</div>

<div class="box">
<h2>Your Applications</h2>
<?php if(count($rows)==0){echo '<p>No applications yet.</p>';} else { ?>
<table class="table">
<tr><th>ID</th><th>Program</th><th>GPA</th><th>Status</th><th>Submitted</th></tr>
<?php foreach($rows as $r){ ?>
<tr>
<td><?php echo $r['id'];?></td>
<td><?php echo htmlspecialchars($r['program']);?></td>
<td><?php echo htmlspecialchars($r['gpa']);?></td>
<td><?php echo htmlspecialchars($r['status']);?></td>
<td><?php echo htmlspecialchars($r['submitted_at']);?></td>
</tr>
<?php } ?>
</table>
<?php } ?>
</div>
</div>
</body>
</html>
