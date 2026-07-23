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

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard</title>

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
margin-bottom:35px;
}

.header h2{
color:#0B3D91;
font-weight:700;
font-size:30px;
}

.header h5{
color:#555;
font-weight:500;
margin-top:5px;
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

.cards{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px;
}

.card-box{
background:#fff;
padding:35px 25px;
border-radius:15px;
border:1px solid #ddd;
box-shadow:0 8px 18px rgba(0,0,0,.08);
text-align:center;
transition:.3s;
}

.card-box:hover{
transform:translateY(-6px);
box-shadow:0 15px 28px rgba(0,0,0,.15);
}

.card-box i{
font-size:60px;
margin-bottom:18px;
}

.card-box:nth-child(1) i{
color:#0B3D91;
}

.card-box:nth-child(2) i{
color:#198754;
}

.card-box:nth-child(3) i{
color:#ffc107;
}

.card-box h5{
font-weight:700;
margin-bottom:10px;
font-size:22px;
}

.card-box p{
color:#666;
margin-bottom:20px;
font-size:15px;
}

.btn-open{
width:140px;
height:42px;
border:none;
border-radius:8px;
font-weight:600;
color:#fff;
text-decoration:none;
display:inline-flex;
justify-content:center;
align-items:center;
transition:.3s;
}

.btn-profile{
background:#0B3D91;
}

.btn-profile:hover{
background:#072d68;
color:#fff;
}

.btn-attendance{
background:#198754;
}

.btn-attendance:hover{
background:#157347;
color:#fff;
}

.btn-payroll{
background:#ffc107;
color:#000;
}

.btn-payroll:hover{
background:#e0a800;
color:#000;
}

</style>

</head>

<body>

<?php include "user_sidebar.php"; ?>

<div class="content">

<div class="header">

<div>

<h2>User Dashboard</h2>

<h5>Hello, <?php echo $_SESSION['fullname']; ?>!</h5>

</div>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="cards">

<div class="card-box">

<i class="bi bi-person-vcard-fill"></i>

<h5>My Profile</h5>

<p>View your personal information and account details.</p>

<a href="user_profile.php" class="btn-open btn-profile">

Open

</a>

</div>

<div class="card-box">

<i class="bi bi-calendar-check-fill"></i>

<h5>My Attendance</h5>

<p>View your attendance records and work history.</p>

<a href="user_attendance.php" class="btn-open btn-attendance">

Open

</a>

</div>

<div class="card-box">

<i class="bi bi-cash-stack"></i>

<h5>My Payroll</h5>

<p>View your payroll information and salary details.</p>

<a href="user_payroll.php" class="btn-open btn-payroll">

Open

</a>

</div>

</div>

</div>

</body>

</html>