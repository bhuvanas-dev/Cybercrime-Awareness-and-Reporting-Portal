<?php
include("../includes/db.php");

$message = "";

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "<div class='alert alert-danger'>Email already exists!</div>";
    }
    else
    {
        $sql = "INSERT INTO users(fullname,email,mobile,password)
                VALUES('$fullname','$email','$mobile','$password')";

        if(mysqli_query($conn,$sql))
        {
            $message = "<div class='alert alert-success'>Registration Successful!</div>";
        }
        else
        {
            $message = "<div class='alert alert-danger'>Something went wrong.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>User Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#e8f1ff;
}

.register-box{

width:500px;

margin:50px auto;

padding:30px;

background:white;

border-radius:10px;

box-shadow:0 0 15px rgba(0,0,0,0.2);

}

h2{

text-align:center;

color:#0d6efd;

margin-bottom:20px;

}

</style>

</head>

<body>

<div class="register-box">

<h2>Create Account</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Mobile Number</label>

<input
type="text"
name="mobile"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
name="register"
class="btn btn-primary w-100">

Register

</button>

<br><br>

<a href="login.php">

Already have an account? Login

</a>

</form>

</div>

</body>

</html>