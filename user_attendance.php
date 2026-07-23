<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

$user_id=$_SESSION['user'];

$employee=mysqli_query($conn,"
SELECT *
FROM employees
WHERE user_id='$user_id'
");

if(mysqli_num_rows($employee)==0){
    die("Employee record not found.");
}

$emp=mysqli_fetch_assoc($employee);

$employee_id=$emp['id'];

$attendance=mysqli_query($conn,"
SELECT *
FROM attendance
WHERE employee_id='$employee_id'
ORDER BY attendance_date DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>My Attendance</title>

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

.card{
border:none;
border-radius:12px;
box-shadow:0 8px 18px rgba(0,0,0,.08);
}

.table th{
background:#0B3D91;
color:white;
text-align:center;
}

.table td{
text-align:center;
vertical-align:middle;
}

</style>

</head>

<body>

<?php include "user_sidebar.php"; ?>

<div class="content">

<div class="header">

<div>

<h2>My Attendance</h2>

<h5>Hello, <?php echo $_SESSION['fullname']; ?>!</h5>

</div>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="card p-3">

<table class="table table-bordered table-hover">

<thead>

<tr>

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

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['time_in']; ?></td>

<td><?php echo $row['time_out']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4">No attendance records found.</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>

</html>