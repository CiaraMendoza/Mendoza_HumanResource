<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}


if(!isset($_GET['id'])){

    header("Location:payroll.php");
    exit();

}


$id=mysqli_real_escape_string($conn,$_GET['id']);


$query=mysqli_query($conn,"
SELECT payroll.*,employees.firstname,employees.lastname,employees.employee_no,employees.department
FROM payroll
INNER JOIN employees
ON payroll.employee_id=employees.id
WHERE payroll.id='$id'
");


if(mysqli_num_rows($query)==0){

    header("Location:payroll.php");
    exit();

}


$data=mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Payslip Review</title>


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

height:100vh;

display:flex;

justify-content:center;

align-items:center;

padding:15px;

overflow:hidden;

}

.payslip-box{

background:white;

width:100%;

max-width:700px;

padding:20px;

border-radius:15px;

border:1px solid #aaa;

box-shadow:0 8px 15px rgba(0,0,0,.1);

}

.title{

text-align:center;

font-size:26px;

font-weight:700;

color:#0B3D91;

margin-bottom:15px;

}

.info-box,
.salary-box{

padding:12px;

margin-bottom:12px;

}

.info-box p,
.salary-box p{

margin:4px 0;

font-size:15px;

}

.net{

font-size:18px;

font-weight:700;

color:#0B3D91;

}

.actions{

display:flex;

justify-content:center;

gap:10px;

margin-top:18px;

}

.btn-download,
.btn-back{

height:40px;

}


.title{

text-align:center;

font-weight:700;

color:#0B3D91;

margin-bottom:20px;

}


.info-box{

border:1px solid #ccc;

padding:15px;

margin-bottom:15px;

border-radius:8px;

}


.info-box p{

margin:5px 0;

}


.salary-box{

border:1px solid #ccc;

padding:15px;

border-radius:8px;

}


.salary-box p{

margin:6px 0;

}


.net{

font-size:18px;

font-weight:700;

color:#0B3D91;

}


.actions{

display:flex;

justify-content:center;

gap:15px;

margin-top:25px;

}


.btn-download{

background:#0B3D91;

color:white;

height:42px;

width:150px;

border-radius:8px;

display:flex;

align-items:center;

justify-content:center;

text-decoration:none;

font-weight:600;

}


.btn-back{

background:#6c757d;

color:white;

height:42px;

width:100px;

border-radius:8px;

display:flex;

align-items:center;

justify-content:center;

text-decoration:none;

font-weight:600;

}


.btn-download:hover{

background:#082f72;

color:white;

}


.btn-back:hover{

color:white;

background:#5a6268;

}


</style>


</head>


<body>


<?php include "sidebar.php"; ?>


<div class="content">


<div class="payslip-box">


<h3 class="title">
Payslip Review
</h3>



<div class="info-box">


<p>
Employee Name:
<b>
<?php echo $data['firstname']." ".$data['lastname']; ?>
</b>
</p>


<p>
Employee ID:
<b>
<?php echo $data['employee_no']; ?>
</b>
</p>


<p>
Department:
<b>
<?php echo $data['department']; ?>
</b>
</p>


<p>
Pay Period:
<b>
<?php echo $data['pay_period']; ?>
</b>
</p>


</div>



<div class="salary-box">


<p>
Basic Salary:
₱<?php echo number_format($data['basic_salary'],2); ?>
</p>


<p>
Overtime Pay:
₱<?php echo number_format($data['overtime_pay'],2); ?>
</p>


<p>
Benefits:
₱<?php echo number_format($data['benefits'],2); ?>
</p>


<p>
Tax:
₱<?php echo number_format($data['tax'],2); ?>
</p>


<p>
SSS:
₱<?php echo number_format($data['sss'],2); ?>
</p>


<hr>


<p>
Gross Pay:
₱<?php echo number_format($data['gross_pay'],2); ?>
</p>


<p class="net">
Net Pay:
₱<?php echo number_format($data['net_pay'],2); ?>
</p>


</div>



<div class="actions">


<a href="download_payslip.php?id=<?php echo $data['id']; ?>" class="btn-download">

Download PDF

</a>


<a href="payroll.php" class="btn-back">

Back

</a>


</div>


</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>