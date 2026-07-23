<?php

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

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Download Payslip</title>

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
align-items:center;
padding:30px;
}

.success-box{
width:500px;
background:white;
padding:45px;
border-radius:20px;
text-align:center;
box-shadow:0 15px 35px rgba(0,0,0,.12);
border:1px solid #dcdcdc;
}

.icon{
width:110px;
height:110px;
margin:auto;
background:#198754;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
margin-bottom:25px;
}

.icon i{
font-size:60px;
color:white;
}

h2{
color:#0B3D91;
font-weight:700;
margin-bottom:15px;
}

p{
font-size:17px;
color:#555;
line-height:30px;
margin-bottom:35px;
}

.btn-back{
display:inline-block;
background:#0B3D91;
color:white;
text-decoration:none;
padding:12px 35px;
border-radius:10px;
font-weight:600;
transition:.3s;
}

.btn-back:hover{
background:#082f72;
color:white;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="success-box">

<div class="icon">

<i class="bi bi-check-lg"></i>

</div>

<h2>Download Successful</h2>

<p>

The employee payslip has been successfully generated and downloaded.

</p>

<a
href="payroll.php"
class="btn-back">

Back to Payroll

</a>

</div>

</div>

</body>

</html>