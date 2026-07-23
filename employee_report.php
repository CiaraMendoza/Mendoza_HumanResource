<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}

$employees=mysqli_query($conn,"
SELECT *
FROM employees
ORDER BY lastname ASC
");

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Employee Report</title>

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
box-shadow:0 8px 20px rgba(0,0,0,.08);
border:1px solid #ddd;
}

table th{
background:#0B3D91!important;
color:#fff!important;
text-align:center;
vertical-align:middle;
}

table td{
text-align:center;
vertical-align:middle;
}

.badge-active{
background:#198754;
color:#fff;
padding:7px 16px;
border-radius:20px;
}

.badge-leave{
background:#ffc107;
color:#000;
padding:7px 16px;
border-radius:20px;
}

.back-btn{
margin-top:20px;
background:#0B3D91;
color:#fff;
padding:10px 25px;
border-radius:8px;
text-decoration:none;
display:inline-block;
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

<h2>Employee Report</h2>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="report-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Employee No.</th>

<th>Full Name</th>

<th>Email</th>

<th>Department</th>

<th>Position</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($employees)>0){

while($row=mysqli_fetch_assoc($employees)){

?>

<tr>

<td>

<?php echo $row['employee_no']; ?>

</td>

<td>

<?php echo $row['firstname']." ".$row['lastname']; ?>

</td>

<td>

<?php echo $row['email']; ?>

</td>

<td>

<?php echo $row['department']; ?>

</td>

<td>

<?php echo $row['position']; ?>

</td>

<td>

<?php

if($row['status']=="Active"){

?>

<span class="badge-active">

Active

</span>

<?php

}else{

?>

<span class="badge-leave">

Leave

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

No Employee Record Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<div class="back-area">

<a href="reports.php" class="back-btn">

<i class="bi bi-arrow-left"></i>

Back

</a>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>