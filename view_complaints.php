<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$result=mysqli_query($conn,"SELECT * FROM complaints ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<title>View Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-primary">All Complaints</h2>

<hr>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>User ID</th>

<th>Crime Type</th>

<th>Date</th>

<th>Location</th>

<th>Description</th>

<th>Evidence</th>

<th>Status</th>

<th>Delete</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['crime_type']; ?></td>

<td><?php echo $row['incident_date']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['description']; ?></td>

<td>

<?php

if($row['evidence']!="")
{
?>

<a href="../uploads/<?php echo $row['evidence']; ?>" target="_blank">

View File

</a>

<?php

}
else
{
echo "No File";
}

?>

</td>

<td>

<form action="update_status.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status" class="form-select">

<option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>

<option <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>

<option <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>

<option <?php if($row['status']=="Rejected") echo "selected"; ?>>Rejected</option>

</select>

<br>

<button class="btn btn-success btn-sm">

Update

</button>

</form>

</td>

<td>

<a href="delete_complaint.php?id=<?php echo $row['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this complaint?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="dashboard.php" class="btn btn-secondary">

Back

</a>

</div>

</body>

</html>