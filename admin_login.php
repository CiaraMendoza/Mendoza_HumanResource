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
    AND role='Admin'
    ");

    if(mysqli_num_rows($query)>0){

        $row=mysqli_fetch_assoc($query);

        $_SESSION['user']=$row['id'];
        $_SESSION['fullname']=$row['fullname'];
        $_SESSION['role']=$row['role'];

        header("Location:dashboard.php");
        exit();

    }else{

        $error="Invalid Admin Account";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#eef3f9;
}

.login-box{
width:420px;
background:white;
padding:35px;
border-radius:18px;
box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.title{
text-align:center;
font-size:28px;
font-weight:700;
color:#0B3D91;
margin-bottom:25px;
}

.form-control{
height:45px;
border-radius:10px;
margin-bottom:15px;
}

.btn-login{
width:100%;
height:45px;
background:#0B3D91;
color:white;
border:none;
border-radius:10px;
font-size:16px;
font-weight:600;
transition:.3s;
}

.btn-login:hover{
background:#072d68;
}

.back{
text-align:center;
margin-top:15px;
}

.back a{
text-decoration:none;
color:#0B3D91;
font-weight:600;
}

.back a:hover{
text-decoration:underline;
}

.demo-box{
margin-top:25px;
padding:15px;
background:#eaf4ff;
border:1px solid #0B3D91;
border-radius:10px;
text-align:center;
color:#0B3D91;
}

.demo-box h6{
font-weight:700;
margin-bottom:10px;
}

.demo-box hr{
margin:10px 0;
border-color:#0B3D91;
opacity:.3;
}

.demo-box p{
margin:4px 0;
font-size:14px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="title">
Admin Login
</div>

<?php

if($error!=""){

echo "<div class='alert alert-danger text-center'>$error</div>";

}

?>

<form method="POST">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn-login">

Login

</button>

</form>

<div class="back">

<a href="home.php">

Back to Home

</a>

</div>

<div class="demo-box">

<h6>Demo Admin Account</h6>

<hr>

<p>Username: <b>admin</b></p>

<p>Password: <b>admin123</b></p>

</div>

</div>

</body>

</html>