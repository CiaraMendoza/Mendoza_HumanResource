<?php

include "config.php";

$message="";


if(isset($_POST['reset'])){


$username=mysqli_real_escape_string($conn,$_POST['username']);

$newpassword=md5($_POST['password']);



$check=mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
");


if(mysqli_num_rows($check)>0){


mysqli_query($conn,"
UPDATE users
SET password='$newpassword'
WHERE username='$username'
");


header("Location:index.php");

exit();


}else{


$message="Username not found";


}


}

?>


<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Forgot Password</title>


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



.box{

width:420px;

background:white;

padding:40px;

border-radius:18px;

box-shadow:0 15px 35px rgba(0,0,0,.15);

}



.logo{

text-align:center;

font-size:24px;

font-weight:700;

color:#0B3D91;

margin-bottom:30px;

}



.form-control{

height:50px;

margin-bottom:20px;

border-radius:10px;

}



.btn-reset{

width:100%;

height:50px;

background:#0B3D91;

color:white;

border:none;

border-radius:10px;

font-size:17px;

font-weight:600;

}



.back{

text-align:center;

margin-top:20px;

}



.back a{

color:#0B3D91;

font-weight:600;

text-decoration:none;

}


</style>


</head>


<body>


<div class="box">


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

New Password

</label>


<input

type="password"

name="password"

class="form-control"

placeholder="Enter new password"

required>



<button

type="submit"

name="reset"

class="btn-reset">

Reset Password

</button>



<div class="back">

<a href="index.php">

Back to Login

</a>

</div>



</form>


</div>


</body>

</html>