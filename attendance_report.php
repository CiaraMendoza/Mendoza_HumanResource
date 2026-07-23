<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}

$attendance=mysqli_query($conn,"
SELECT attendance.*,employees.firstname,employees.lastname,employees.employee_no
FROM attendance
INNER JOIN employees
ON attendance.employee_id=employees.id
ORDER BY attendance.attendance_date DESC
");

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Attendance Report</title>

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
font-weight:700;
color:#0B3D91;
}

.profile{
display:flex;
align-items:center;
gap:10px;
}

.profile i{
font-size:35px;
color:#0B3D91;
}

.profile span{
font-weight:600;
}

.report-box{
background:#fff;
padding:25px;
border-radius:15px;
border:1px solid #ddd;
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

table th{
background:#0B3D91!important;
color:#fff!important;
text-align:center;
}

table td{
text-align:center;
vertical-align:middle;
}

.badge-present{
background:#198754;
color:#fff;
padding:6px 14px;
border-radius:20px;
}

.badge-late{
background:#ffc107;
color:#000;
padding:6px 14px;
border-radius:20px;
}

.badge-leave{
background:#6c757d;
color:#fff;
padding:6px 14px;
border-radius:20px;
}

.badge-absent{
background:#dc3545;
color:#fff;
padding:6px 14px;
border-radius:20px;
}

.back-btn{
margin-top:20px;
display:inline-block;
background:#0B3D91;
color:#fff;
padding:10px 25px;
border-radius:8px;
text-decoration:none;
font-weight:600;
}

.back-btn:hover{
background:#082f72;
color:#fff;
}
.back-area{
display:flex;
justify-content:flex-end;
margin-top:20px;
}
</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="header">

<h2>Attendance Report</h2>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="report-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Employee ID</th>

<th>Employee Name</th>

<th>Date</th>

<th>Time In</th>

<th>Time Out</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($attendance)>0){

while($row=mysqli_fetch_assoc($attendance)){

?>

<tr>

<td>

<?php echo $row['employee_no']; ?>

</td>

<td>

<?php echo $row['firstname']." ".$row['lastname']; ?>

</td>

<td>

<?php echo date("F d, Y",strtotime($row['attendance_date'])); ?>

</td>

<td>

<?php echo $row['time_in']; ?>

</td>

<td>

<?php echo $row['time_out']; ?>

</td>

<td>

<?php

if($row['status']=="Present"){

?>

<span class="badge-present">

Present

</span>

<?php

}elseif($row['status']=="Late"){

?>

<span class="badge-late">

Late

</span>

<?php

}elseif($row['status']=="Leave"){

?>

<span class="badge-leave">

Leave

</span>

<?php

}else{

?>

<span class="badge-absent">

Absent

</span>

<?php

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6">

No Attendance Record Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<div class="back-area">

<a
href="reports.php"
class="back-btn">

<i class="bi bi-arrow-left"></i>

Back

</a>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>