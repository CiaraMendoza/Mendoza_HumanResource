<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

if($_SESSION['role']!="User"){
    header("Location:admin_dashboard.php");
    exit();
}

$id=$_SESSION['user'];

$user=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$id'
");

$data=mysqli_fetch_assoc($user);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>My Profile</title>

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
padding:30px;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h2{
color:#0B3D91;
font-weight:700;
}

.profile{
display:flex;
align-items:center;
gap:10px;
}

.profile i{
font-size:2.4rem;
color:#0B3D91;
}

.profile span{
font-weight:700;
font-size:18px;
}

.profile-card{
width:100%;
max-width:900px;
margin:auto;
background:#fff;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,.08);
padding:35px;
}

.avatar{
text-align:center;
margin-bottom:30px;
}

.avatar i{
font-size:100px;
color:#0B3D91;
}

.form-label{
font-weight:600;
margin-bottom:6px;
}

.form-control{
height:45px;
margin-bottom:18px;
background:#f8f9fa;
}

</style>

</head>

<body>

<?php include "user_sidebar.php"; ?>

<div class="content">

<div class="header">

<div>

<h2>My Profile</h2>

<h5>Hello, <?php echo $_SESSION['fullname']; ?>!</h5>

</div>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="profile-card">

<div class="avatar">

<i class="bi bi-person-circle"></i>

</div>

<div class="row">

<div class="col-md-6">

<label class="form-label">Full Name</label>

<input
type="text"
class="form-control"
value="<?php echo $data['fullname']; ?>"
readonly>

</div>

<div class="col-md-6">

<label class="form-label">Username</label>

<input
type="text"
class="form-control"
value="<?php echo $data['username']; ?>"
readonly>

</div>

<div class="col-md-6">

<label class="form-label">Email</label>

<input
type="email"
class="form-control"
value="<?php echo $data['email']; ?>"
readonly>

</div>

<div class="col-md-6">

<label class="form-label">Role</label>

<input
type="text"
class="form-control"
value="<?php echo $data['role']; ?>"
readonly>

</div>

</div>

</div>

</div>

</body>

</html>