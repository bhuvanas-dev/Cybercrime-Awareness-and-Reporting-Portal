<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-primary mb-4">My Complaints</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Crime Type</th>
<th>Date</th>
<th>Location</th>
<th>Status</th>
<th>Created</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['crime_type']; ?></td>

<td><?php echo $row['incident_date']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<?php

if($row['status']=="Pending")
{
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
elseif($row['status']=="In Progress")
{
    echo "<span class='badge bg-primary'>In Progress</span>";
}
elseif($row['status']=="Resolved")
{
    echo "<span class='badge bg-success'>Resolved</span>";
}
elseif($row['status']=="Rejected")
{
    echo "<span class='badge bg-danger'>Rejected</span>";
}
?>

</td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</div>

</body>
</html>