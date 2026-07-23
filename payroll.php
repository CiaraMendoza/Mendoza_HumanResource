<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}

if(isset($_POST['save'])){

$employee_id=mysqli_real_escape_string($conn,$_POST['employee_id']);
$basic_salary=mysqli_real_escape_string($conn,$_POST['basic_salary']);
$overtime_pay=mysqli_real_escape_string($conn,$_POST['overtime_pay']);
$tax=mysqli_real_escape_string($conn,$_POST['tax']);
$sss=mysqli_real_escape_string($conn,$_POST['sss']);
$benefits=mysqli_real_escape_string($conn,$_POST['benefits']);
$pay_period=mysqli_real_escape_string($conn,$_POST['pay_period']);
$status=mysqli_real_escape_string($conn,$_POST['status']);

$gross_pay=$basic_salary+$overtime_pay;
$net_pay=$gross_pay-$tax-$sss+$benefits;

mysqli_query($conn,"
INSERT INTO payroll
(employee_id,basic_salary,overtime_pay,tax,sss,benefits,gross_pay,net_pay,pay_period,status)
VALUES
('$employee_id','$basic_salary','$overtime_pay','$tax','$sss','$benefits','$gross_pay','$net_pay','$pay_period','$status')
");

header("Location:payroll.php");
exit();

}

$employees=mysqli_query($conn,"
SELECT *
FROM employees
ORDER BY firstname ASC
");

$payroll=mysqli_query($conn,"
SELECT payroll.*,employees.firstname,employees.lastname,employees.employee_no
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

<title>Payroll</title>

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
margin-bottom:25px;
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
font-size:2.3rem;
color:#0B3D91;
}

.profile span{
font-size:1.1rem;
font-weight:700;
}

.form-box{
background:white;
padding:25px;
border-radius:10px;
border:1px solid #aaa;
box-shadow:0 5px 10px rgba(0,0,0,.1);
margin-bottom:25px;
}

.table-box{
background:white;
padding:25px;
border-radius:10px;
border:1px solid #aaa;
box-shadow:0 5px 10px rgba(0,0,0,.1);
}

.form-control,
.form-select{
height:45px;
}

table th{
background:#0B3D91!important;
color:white!important;
text-align:center;
}

table td{
text-align:center;
vertical-align:middle;
}

</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="header">

<h2>Payroll</h2>

<div class="profile">

<i class="bi bi-person-circle"></i>

<span><?php echo $_SESSION['fullname']; ?></span>

</div>

</div>

<div class="form-box">

<h5 class="mb-3">

Add Payroll

</h5>

<form method="POST">

<div class="row">

<div class="col-md-4">

<label class="mb-2">

Employee

</label>

<select
name="employee_id"
class="form-select"
required>

<option value="">
Select Employee
</option>

<?php

while($emp=mysqli_fetch_assoc($employees)){

?>

<option value="<?php echo $emp['id']; ?>">

<?php echo $emp['employee_no']." - ".$emp['firstname']." ".$emp['lastname']; ?>

</option>

<?php

}

?>

</select>

</div>

<div class="col-md-4">

<label class="mb-2">

Basic Salary

</label>

<input
type="text"
name="basic_salary"
class="form-control"
placeholder="₱ 0"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')"
required>

</div>

<div class="col-md-4">

<label class="mb-2">

Overtime Pay

</label>

<input
type="text"
name="overtime_pay"
class="form-control"
placeholder="₱ 0"
value="0"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')">

</div>

<div class="col-md-4 mt-3">

<label class="mb-2">

Tax

</label>

<input
type="text"
name="tax"
class="form-control"
placeholder="₱ 0"
value="0"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')">

</div>

<div class="col-md-4 mt-3">

<label class="mb-2">

SSS

</label>

<input
type="text"
name="sss"
class="form-control"
placeholder="₱ 0"
value="0"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')">

</div>

<div class="col-md-4 mt-3">

<label class="mb-2">

Benefits

</label>

<input
type="text"
name="benefits"
class="form-control"
placeholder="₱ 0"
value="0"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')">

</div>

<div class="col-md-4 mt-3">

<label class="mb-2">

Pay Period

</label>

<input
type="text"
name="pay_period"
class="form-control"
placeholder="June 2026"
required>

</div>

<div class="col-md-4 mt-3">

<label class="mb-2">

Status

</label>

<select
name="status"
class="form-select">

<option value="Paid">
Paid
</option>

<option value="Pending">
Pending
</option>

</select>

</div>

<div class="col-md-4 mt-3 d-flex align-items-end">

<button
type="submit"
name="save"
class="btn btn-primary w-100">

Save Payroll

</button>

</div>

</div>

</form>

</div>
<div class="table-box">

<h5 class="mb-3">

Payroll List

</h5>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Employee</th>

<th>Basic Salary</th>

<th>Overtime</th>

<th>Gross Pay</th>

<th>Net Pay</th>

<th>Pay Period</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($payroll)>0){

while($row=mysqli_fetch_assoc($payroll)){

?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<?php echo $row['employee_no']." - ".$row['firstname']." ".$row['lastname']; ?>

</td>

<td>

₱<?php echo number_format($row['basic_salary'],2); ?>

</td>

<td>

₱<?php echo number_format($row['overtime_pay'],2); ?>

</td>

<td>

₱<?php echo number_format($row['gross_pay'],2); ?>

</td>

<td>

₱<?php echo number_format($row['net_pay'],2); ?>

</td>

<td>

<?php echo $row['pay_period']; ?>

</td>

<td>

<?php

if($row['status']=="Paid"){

?>

<span class="badge bg-success">

Paid

</span>

<?php

}else{

?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php

}

?>

</td>

<td>

<a
href="payslip_review.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-file-earmark-pdf"></i>

</a>

<a
href="delete_payroll.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">

No Payroll Record Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>