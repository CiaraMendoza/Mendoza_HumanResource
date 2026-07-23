<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Reports</title>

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
overflow-x:hidden;
}

.content{
margin-left:250px;
padding:30px;
min-height:100vh;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
}

.header h2{
font-size:30px;
font-weight:700;
color:#0B3D91;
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
font-size:18px;
font-weight:700;
}

.report-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px;
}

.report-card{
background:#fff;
padding:35px 25px;
border-radius:15px;
border:1px solid #ddd;
box-shadow:0 8px 18px rgba(0,0,0,.08);
text-align:center;
transition:.3s;
}

.report-card:hover{
transform:translateY(-6px);
box-shadow:0 15px 28px rgba(0,0,0,.15);
}

.report-card i{
font-size:60px;
margin-bottom:18px;
}

.report-card:nth-child(1) i{
color:#0B3D91;
}

.report-card:nth-child(2) i{
color:#198754;
}

.report-card:nth-child(3) i{
color:#ffc107;
}

.report-card h5{
font-size:22px;
font-weight:700;
margin-bottom:10px;
}

.report-card p{
color:#666;
margin-bottom:20px;
font-size:15px;
}

.report-btn{
display:inline-flex;
justify-content:center;
align-items:center;
width:150px;
height:42px;
border-radius:8px;
font-weight:600;
text-decoration:none;
transition:.3s;
}

.employee-btn{
background:#0B3D91;
color:#fff;
}

.employee-btn:hover{
background:#072d68;
color:#fff;
}

.attendance-btn{
background:#198754;
color:#fff;
}

.attendance-btn:hover{
background:#157347;
color:#fff;
}

.payroll-btn{
background:#ffc107;
color:#000;
}

.payroll-btn:hover{
background:#e0a800;
color:#000;
}

@media(max-width:992px){

.content{
margin-left:0;
padding:20px;
}

.report-grid{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="header">

<div>

<h2>Reports</h2>

</div>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="report-grid">

<div class="report-card">

<i class="bi bi-people-fill"></i>

<h5>Employee Report</h5>

<p>View all employee records.</p>

<a href="employee_report.php" class="report-btn employee-btn">

Open

</a>

</div>

<div class="report-card">

<i class="bi bi-calendar-check-fill"></i>

<h5>Attendance Report</h5>

<p>View all attendance records.</p>

<a href="attendance_report.php" class="report-btn attendance-btn">

Open

</a>

</div>

<div class="report-card">

<i class="bi bi-cash-stack"></i>

<h5>Payroll Report</h5>

<p>View all payroll information.</p>

<a href="payroll_report.php" class="report-btn payroll-btn">

Open

</a>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>