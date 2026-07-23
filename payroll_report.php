<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}

$payroll=mysqli_query($conn,"
SELECT payroll.*,
employees.employee_no,
employees.firstname,
employees.lastname
FROM payroll
INNER JOIN employees
ON payroll.employee_id=employees.id
ORDER BY payroll.id DESC
");

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Payroll Report</title>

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
color:#333;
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
vertical-align:middle;
}

table td{
text-align:center;
vertical-align:middle;
}

.badge-paid{
background:#198754;
color:#fff;
padding:7px 15px;
border-radius:20px;
font-size:13px;
}

.badge-pending{
background:#ffc107;
color:#000;
padding:7px 15px;
border-radius:20px;
font-size:13px;
}

.back-btn{
display:inline-flex;
align-items:center;
gap:8px;
margin-top:20px;
padding:10px 22px;
background:#0B3D91;
color:#fff;
text-decoration:none;
border-radius:8px;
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

<h2>

Payroll Report

</h2>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span>

<?php echo $_SESSION['fullname']; ?>

</span>

</div>

</div>

<div class="report-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Employee ID</th>

<th>Employee Name</th>

<th>Pay Period</th>

<th>Basic Salary</th>

<th>Gross Pay</th>

<th>Net Pay</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($payroll)>0){

while($row=mysqli_fetch_assoc($payroll)){

?>

<tr>

<td>

<?php echo $row['employee_no']; ?>

</td>

<td>

<?php echo $row['firstname']." ".$row['lastname']; ?>

</td>

<td>

<?php echo $row['pay_period']; ?>

</td>

<td>

₱<?php echo number_format($row['basic_salary'],2); ?>

</td>

<td>

₱<?php echo number_format($row['gross_pay'],2); ?>

</td>

<td>

₱<?php echo number_format($row['net_pay'],2); ?>

</td>

<td>

<?php

if($row['status']=="Paid"){

?>

<span class="badge-paid">

Paid

</span>

<?php

}else{

?>

<span class="badge-pending">

Pending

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

<td colspan="7">

No Payroll Record Found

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