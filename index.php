<?php

include "config.php";

session_start();

$error="";


if(isset($_POST['login'])){


$username=mysqli_real_escape_string($conn,$_POST['username']);

$password=md5($_POST['password']);


$query=mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
AND password='$password'
");


if(mysqli_num_rows($query)>0){


$row=mysqli_fetch_assoc($query);


$_SESSION['user']=$row['id'];

$_SESSION['fullname']=$row['fullname'];

$_SESSION['role']=$row['role'];


if($row['role']=="Admin"){

    header("Location:dashboard.php");

}else{

    header("Location:user_dashboard.php");

}

exit();


}else{


$error="Invalid username or password";


}


}

?>


<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>HRMS Login</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<style>


*{

margin:0;

padding:0;

box-sizing:border-box;

font-family:'Segoe UI',sans-serif;

}



body{

height:100vh;

background:#eef3f9;

display:flex;

justify-content:center;

align-items:center;

}



.login-box{

width:420px;

background:white;

padding:35px;

border-radius:18px;

box-shadow:0 15px 35px rgba(0,0,0,.15);

}



.logo{

text-align:center;

color:#0B3D91;

font-size:23px;

font-weight:700;

line-height:30px;

margin-bottom:25px;

}



.form-control{

height:45px;

border-radius:10px;

margin-bottom:15px;

}



.btn-login{

height:45px;

width:100%;

background:#0B3D91;

color:white;

border:none;

border-radius:10px;

font-size:16px;

font-weight:600;

}



.btn-login:hover{

background:#072d68;

}



.create{

text-align:center;

margin-top:15px;

font-size:14px;

}



.create a{

color:#0B3D91;

font-weight:600;

text-decoration:none;

}



.forgot{

text-align:center;

margin-top:8px;

}



.forgot a{

color:#0B3D91;

font-size:14px;

font-weight:500;

text-decoration:underline;

}


</style>


</head>


<body>



<div class="login-box">



<div class="logo">

HUMAN RESOURCE<br>

MANAGEMENT SYSTEM

</div>




<?php

if($error!=""){

echo "

<div class='alert alert-danger text-center'>

$error

</div>

";

}

?>




<form method="POST">



<label class="mb-2">

Username

</label>



<input

type="text"

name="username"

class="form-control"

placeholder="Enter username"

required>




<label class="mb-2">

Password

</label>



<input

type="password"

name="password"

class="form-control"

placeholder="Enter password"

required>




<button

type="submit"

name="login"

class="btn-login">

Login

</button>




<div class="create">

Don't have an account?

<a href="register.php">

Create Account

</a>

</div>




<div class="forgot">

<a href="forgot_password.php">

Forgot Password?

</a>

</div>



</form>



</div>



</body>

</html>