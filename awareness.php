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

<title>Cybercrime Awareness</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f8ff;
}

.hero{
background:#0d6efd;
color:white;
padding:50px;
text-align:center;
}

.card{
transition:.3s;
}

.card:hover{
transform:scale(1.03);
}

.footer{
background:#0d6efd;
color:white;
padding:20px;
text-align:center;
margin-top:40px;
}

</style>

</head>

<body>

<div class="hero">

<h1>Cybercrime Awareness Portal</h1>

<p>Stay Safe • Stay Secure • Report Cybercrime</p>

</div>

<div class="container mt-5">

<div class="row">

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>🎣 Phishing</h4>

<p>
Never click suspicious links received through email, SMS or social media. Always verify the sender before entering personal information.
</p>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>💳 Online Banking Fraud</h4>

<p>
Never share your OTP, ATM PIN, CVV or Internet Banking password with anyone.
</p>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>📱 Social Media Safety</h4>

<p>
Keep your social media accounts private and avoid accepting friend requests from unknown people.
</p>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>🔐 Strong Passwords</h4>

<p>
Use passwords with uppercase, lowercase, numbers and special characters. Enable Two-Factor Authentication whenever possible.
</p>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>🦠 Malware & Ransomware</h4>

<p>
Install antivirus software, update your operating system regularly and avoid downloading unknown files.
</p>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h4>📞 Cyber Helpline</h4>

<h2 class="text-danger">1930</h2>

<p>
Report financial cyber fraud immediately by calling the National Cyber Crime Helpline.
</p>

</div>

</div>

</div>

</div>

<div class="alert alert-primary mt-4">

<h4>General Safety Tips</h4>

<ul>

<li>Keep your software updated.</li>

<li>Never share passwords.</li>

<li>Use trusted websites only.</li>

<li>Avoid public Wi-Fi for banking.</li>

<li>Back up important data regularly.</li>

<li>Report suspicious activities immediately.</li>

</ul>

</div>

<a href="dashboard.php" class="btn btn-primary">

Back to Dashboard

</a>

</div>

<div class="footer">

<h5>Cybercrime Awareness & Reporting Portal</h5>

<p>Developed using HTML, CSS, Bootstrap, JavaScript, PHP & MySQL</p>

</div>

</body>

</html>