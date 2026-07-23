<?php

include "config.php";

session_start();

$error="";

if(isset($_POST['login'])){

    $username=mysqli_real_escape_string($conn,$_POST['username']);
    $password=md5($_POST['password']);

    $query=mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE username='$username'
    AND password='$password'
    AND role='User'
    ");

    if(mysqli_num_rows($query)>0){

        $row=mysqli_fetch_assoc($query);

        $_SESSION['user']=$row['id'];
        $_SESSION['fullname']=$row['fullname'];
        $_SESSION['role']=$row['role'];

        header("Location:user_dashboard.php");
        exit();

    }else{

        $error="Invalid User Account";

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#eef3f9;
font-family:'Segoe UI';
}

.login-box{
width:400px;
background:white;
padding:35px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.title{
text-align:center;
font-size:24px;
font-weight:700;
color:#0B3D91;
margin-bottom:25px;
}

.form-control{
height:45px;
margin-bottom:15px;
}

.btn-login{
width:100%;
height:45px;
border:none;
background:#0B3D91;
color:white;
border-radius:8px;
font-weight:600;
}

.btn-login:hover{
background:#072d68;
}

.links{
text-align:center;
margin-top:15px;
}

.links a{
display:block;
text-decoration:none;
color:#0B3D91;
margin-top:5px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="title">
User Login
</div>

<?php
if($error!=""){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<input type="text" name="username" class="form-control" placeholder="Username" required>

<input type="password" name="password" class="form-control" placeholder="Password" required>

<button type="submit" name="login" class="btn-login">
Login
</button>

</form>

<div class="links">

<a href="register.php">
Create Account
</a>

<a href="forgot_password.php">
Forgot Password
</a>

<a href="home.php">
Back to Home
</a>

</div>

</div>

</body>
</html>