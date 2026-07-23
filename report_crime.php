<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['submit']))
{
    $user_id=$_SESSION['user_id'];
    $crime_type=$_POST['crime_type'];
    $incident_date=$_POST['incident_date'];
    $location=$_POST['location'];
    $description=$_POST['description'];

    $filename="";

    if(isset($_FILES['evidence']) && $_FILES['evidence']['name']!="")
    {
        $filename=time()."_".$_FILES['evidence']['name'];
        move_uploaded_file($_FILES['evidence']['tmp_name'],"../uploads/".$filename);
    }

    $sql="INSERT INTO complaints(user_id,crime_type,incident_date,location,description,evidence)
          VALUES('$user_id','$crime_type','$incident_date','$location','$description','$filename')";

    if(mysqli_query($conn,$sql))
    {
        $message="<div class='alert alert-success'>Complaint Submitted Successfully!</div>";
    }
    else
    {
        $message="<div class='alert alert-danger'>Failed to Submit Complaint.</div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Report Cybercrime</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef4ff;
}

.box{
width:700px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);
}

</style>

</head>

<body>

<div class="box">

<h2 class="text-primary text-center">Report Cybercrime</h2>

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Crime Type</label>

<select name="crime_type" class="form-control" required>

<option value="">Select</option>

<option>Phishing</option>

<option>Hacking</option>

<option>Identity Theft</option>

<option>Cyber Bullying</option>

<option>Online Fraud</option>

<option>Social Media Crime</option>

<option>Others</option>

</select>

</div>

<div class="mb-3">

<label>Incident Date</label>

<input type="date" name="incident_date" class="form-control" required>

</div>

<div class="mb-3">

<label>Location</label>

<input type="text" name="location" class="form-control" required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description" rows="5" class="form-control" required></textarea>

</div>

<div class="mb-3">

<label>Upload Evidence</label>

<input type="file" name="evidence" class="form-control">

</div>

<button class="btn btn-primary w-100" name="submit">

Submit Complaint

</button>

</form>

<br>

<a href="dashboard.php" class="btn btn-secondary">

Back to Dashboard

</a>

</div>

</body>

</html>