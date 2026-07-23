<?php

include "config.php";

$message="";

if(isset($_POST['register'])){
$fullname=mysqli_real_escape_string($conn,$_POST['fullname']);
$username=mysqli_real_escape_string($conn,$_POST['username']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=md5($_POST['password']);
$confirm=md5($_POST['confirm_password']);

if($password != $confirm){

$message="Password does not match";

}else{

$check=mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
");

if(mysqli_num_rows($check)>0){

$message="Username already exists";

}else{

mysqli_query($conn,"
INSERT INTO users
(fullname,username,email,password)
VALUES
('$fullname','$username','$email','$password')
");

header("Location:index.php");
exit();
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
background:#eef3f9;
display:flex;
justify-content:center;
align-items:center;
padding:10px;
}

.register-box{
width:420px;
background:white;
padding:26px 35px;
border-radius:18px;
box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.logo{
text-align:center;
color:#0B3D91;
font-size:19px;
font-weight:700;
line-height:24px;
margin-bottom:14px;
}

label{
font-size:14px;
margin-bottom:3px;
display:block;
}

.form-control{
height:38px;
border-radius:10px;
font-size:15px;
margin-bottom:9px;
}

.btn-register{
height:42px;
width:100%;
background:#0B3D91;
color:white;
border:none;
border-radius:10px;
font-size:15px;
font-weight:600;
margin-top:4px;
}

.btn-register:hover{
background:#072d68;
}

.login-link{
text-align:center;
margin-top:10px;
font-size:13px;
}

.login-link a{
color:#0B3D91;
font-weight:600;
text-decoration:none;
}
</style>
</head>

<body>
<div class="register-box">

<div class="logo">
HUMAN RESOURCE<br>
MANAGEMENT SYSTEM
</div>

<?php

if($message!=""){

echo "

<div class='alert alert-danger text-center'>

$message

</div>
";
}
?>

<form method="POST">

<label>
Full Name
</label>

<input
type="text"
name="fullname"
class="form-control"
placeholder="Enter full name"
required>

<label>
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Enter username"
required>

<label>
Email
</label>

<input
type="text"
name="email"
class="form-control"
placeholder="Enter email"
required>

<label>
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter password"
required>

<label>
Confirm Password
</label>


<input
type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm password"
required>

<button
type="submit"
name="register"
class="btn-register">
Create Account
</button>

<div class="login-link">
Already have an account?
<a href="index.php">
Login
</a>

</div>
</form>
</div>
</body>
</html>