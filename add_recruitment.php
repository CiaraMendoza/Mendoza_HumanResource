<?php
include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

if(isset($_POST['save'])){

    $firstname=mysqli_real_escape_string($conn,$_POST['firstname']);
    $lastname=mysqli_real_escape_string($conn,$_POST['lastname']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);
    $department=mysqli_real_escape_string($conn,$_POST['department']);
    $position=mysqli_real_escape_string($conn,$_POST['position']);
    $status=mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"
    INSERT INTO recruitment
    (firstname,lastname,email,phone,department,position,status)
    VALUES
    ('$firstname','$lastname','$email','$phone','$department','$position','$status')
    ");

    header("Location:recruitment.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Recruitment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

html, body{
height:100%;
overflow:hidden;
}

body{
background:#eef3f9;
}

.content{
margin-left:250px;
padding:20px 35px;
height:100vh;
display:flex;
flex-direction:column;
justify-content:center;
}

.form-box{
background:white;
padding:20px 30px;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,.08);
}

.form-control,
.form-select{
height:42px;
margin-bottom:12px;
}

.btn-save,
.btn-cancel,
.btn-delete{
display:inline-flex;
align-items:center;
justify-content:center;
width:120px;
height:42px;
border:none;
border-radius:8px;
color:white;
font-weight:600;
}

.btn-save{
background:#28a745;
}

.btn-save:hover{
background:#90EE90;
color:#000;
}
.btn-cancel{
background:#6c757d;
}

.btn-cancel:hover{
background:#5a6268;
color:white;
}

.btn-delete{
background:#dc3545;
}

.btn-delete:hover{
background:#bb2d3b;
color:white;
}

.form-actions{
display:flex;
justify-content:center;
gap:10px;
margin-top:16px;
}

.footer-note{
text-align:center;
color:#6c757d;
font-size:13px;
margin-top:14px;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h2 class="mb-3" style="font-weight:700;">Add Recruitment</h2>

<div class="form-box">

<form method="POST">

<div class="row">

<div class="col-md-6">
<label class="mb-1">First Name</label>
<input type="text" name="firstname" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Last Name</label>
<input type="text" name="lastname" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Phone</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Position</label>
<input type="text" name="position" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Department</label>
<input type="text" name="department" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Status</label>
<select name="status" class="form-select" required>
<option value="Pending">Pending</option>
<option value="Interview">Interview</option>
<option value="Hired">Hired</option>
<option value="Rejected">Rejected</option>
</select>
</div>

</div>

<div class="form-actions">
<button type="submit" name="save" class="btn-save">Save</button>
<a href="recruitment.php" class="btn-cancel">Cancel</a>
<button type="reset" class="btn-delete">Delete</button>
</div>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>