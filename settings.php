<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

$id=$_SESSION['user'];

$user=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$id'
");

if(mysqli_num_rows($user)==0){
    session_destroy();
    header("Location:index.php");
    exit();
}

$data=mysqli_fetch_assoc($user);

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Settings</title>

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
background:#eef3f9;
}

.content{
margin-left:250px;
min-height:100vh;
display:flex;
justify-content:center;
align-items:flex-start;
padding:35px 25px;
}

.settings-card{
width:760px;
background:#fff;
border-radius:15px;
border:1px solid #dcdcdc;
box-shadow:0 8px 20px rgba(0,0,0,.08);
overflow:hidden;
}

.settings-header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 25px;
border-bottom:1px solid #ececec;
}

.settings-header h2{
font-size:28px;
font-weight:700;
color:#0B3D91;
margin:0;
}

.profile{
display:flex;
align-items:center;
gap:10px;
font-size:17px;
font-weight:600;
}

.profile i{
font-size:38px;
color:#0B3D91;
}

.settings-body{
display:flex;
}

.left-side{
width:34%;
display:flex;
justify-content:center;
align-items:center;
border-right:1px solid #ececec;
padding:30px 15px;
}

.left-side i{
font-size:135px;
color:#0B3D91;
}

.right-side{
width:66%;
padding:28px;
}

.btn-password{
float:right;
background:#0B3D91;
color:#fff;
text-decoration:none;
padding:10px 22px;
border-radius:8px;
font-weight:600;
margin-bottom:22px;
}

.btn-password:hover{
background:#082f72;
color:#fff;
}

.clear{
clear:both;
}

label{
display:block;
font-weight:600;
margin-bottom:6px;
margin-top:8px;
}

.form-control{
height:42px;
background:#f8f9fa;
margin-bottom:12px;
}

</style>
</head>
<body>

<?php

if($_SESSION['role']=="Admin"){
    include "sidebar.php";
}else{
    include "user_sidebar.php";
}

?>

<div class="content">

<div class="settings-card">

<div class="settings-header">

<h2>

Settings

</h2>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span>

<?php echo $_SESSION['fullname']; ?>

</span>

</div>

</div>

<div class="settings-body">

<div class="left-side">

<i class="bi bi-person-circle"></i>

</div>

<div class="right-side">

<a
href="change_password.php"
class="btn-password">

Change Password

</a>

<div class="clear"></div>

<form>

<label>

Full Name

</label>

<input
type="text"
class="form-control"
value="<?php echo $data['fullname']; ?>"
readonly>

<label>

Username

</label>

<input
type="text"
class="form-control"
value="<?php echo $data['username']; ?>"
readonly>

<label>

Email

</label>

<input
type="email"
class="form-control"
value="<?php echo $data['email']; ?>"
readonly>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>