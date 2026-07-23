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

$get=mysqli_query($conn,"
SELECT payroll.*,employees.firstname,employees.lastname
FROM payroll
INNER JOIN employees
ON payroll.employee_id=employees.id
WHERE payroll.id='$id'
");

if(mysqli_num_rows($get)==0){
    header("Location:payroll.php");
    exit();
}

$data=mysqli_fetch_assoc($get);

if(isset($_POST['delete'])){

    mysqli_query($conn,"
    DELETE FROM payroll
    WHERE id='$id'
    ");

    header("Location:payroll.php");
    exit();

}

if(isset($_POST['cancel'])){
    header("Location:payroll.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Delete Payroll</title>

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
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.delete-box{
width:100%;
max-width:520px;
background:#fff;
padding:35px;
border-radius:15px;
border:1px solid #d8d8d8;
box-shadow:0 10px 20px rgba(0,0,0,.08);
text-align:center;
}

.delete-box i{
font-size:70px;
color:#dc3545;
margin-bottom:15px;
}

.delete-box h3{
font-weight:700;
color:#0B3D91;
margin-bottom:15px;
}

.delete-box p{
font-size:17px;
margin-bottom:30px;
color:#555;
}

.btn-area{
display:flex;
justify-content:center;
gap:12px;
}

.btn-delete{
background:#dc3545;
color:#fff;
border:none;
width:120px;
height:45px;
border-radius:8px;
font-weight:600;
}

.btn-delete:hover{
background:#bb2d3b;
}

.btn-cancel{
background:#6c757d;
color:#fff;
width:120px;
height:45px;
border-radius:8px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
font-weight:600;
border:none;
}

.btn-cancel:hover{
background:#5a6268;
color:#fff;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="delete-box">

<i class="bi bi-trash-fill"></i>

<h3>Delete Payroll</h3>

<p>

Are you sure you want to delete

<strong>

<?php echo $data['firstname']." ".$data['lastname']; ?>

</strong>

?

</p>

<form method="POST">

<div class="btn-area">

<button
type="submit"
name="cancel"
class="btn-cancel">

Cancel

</button>

<button
type="submit"
name="delete"
class="btn-delete">

Delete

</button>

</div>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>