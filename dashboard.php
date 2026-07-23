<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fa;
}

.card{
transition:.3s;
}

.card:hover{
transform:scale(1.03);
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="text-success">

Welcome,
<?php echo $_SESSION['fullname']; ?> 🎉

</h2>

<hr>

<div class="row mt-4">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>📢 Report Crime</h4>

<p>Report any cybercrime incident.</p>
<a href="my_complaints.php" class="btn btn-success mt-2">
My Complaints
</a>

<a href="report_crime.php" class="btn btn-primary">

Open

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>📄 My Complaints</h4>

<p>View all submitted complaints.</p>

<a href="my_complaints.php" class="btn btn-success">

Open

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>📚 Cyber Awareness</h4>

<p>Learn about cyber safety.</p>

<a href="awareness.php" class="btn btn-warning">

Read

</a>

</div>

</div>

</div>

</div>

<br>

<a href="logout.php" class="btn btn-danger">

Logout

</a>

</div>

</body>

</html>