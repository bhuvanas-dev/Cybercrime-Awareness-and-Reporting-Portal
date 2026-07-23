<?php
session_start();
include("../includes/db.php");

$message = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $message = "<div class='alert alert-danger'>Incorrect Password!</div>";
        }
    }
    else
    {
        $message = "<div class='alert alert-danger'>User not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#e8f1ff;
}

.login-box{

width:450px;

margin:80px auto;

padding:30px;

background:white;

border-radius:10px;

box-shadow:0 0 15px rgba(0,0,0,.2);

}

h2{

text-align:center;

color:#0d6efd;

margin-bottom:20px;

}

</style>

</head>

<body>

<div class="login-box">

<h2>User Login</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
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

<button
type="submit"
name="login"
class="btn btn-success w-100">

Login

</button>

<br><br>

<a href="register.php">

Create New Account

</a>

</form>

</div>

</body>

</html>