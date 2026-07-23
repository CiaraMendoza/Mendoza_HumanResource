<?php
include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

if(isset($_POST['save'])){

    $employee_no=mysqli_real_escape_string($conn,$_POST['employee_no']);
    $firstname=mysqli_real_escape_string($conn,$_POST['firstname']);
    $lastname=mysqli_real_escape_string($conn,$_POST['lastname']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);
    $department=mysqli_real_escape_string($conn,$_POST['department']);
    $position=mysqli_real_escape_string($conn,$_POST['position']);
    $status=mysqli_real_escape_string($conn,$_POST['status']);
    $user_id=mysqli_real_escape_string($conn,$_POST['user_id']);

    mysqli_query($conn,"INSERT INTO employees(user_id,employee_no,firstname,lastname,email,phone,department,position,status)
    VALUES('$user_id','$employee_no','$firstname','$lastname','$email','$phone','$department','$position','$status')");

    header("Location:employees.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Employee</title>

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

<h2 class="mb-3" style="font-weight:700;">Add Employee</h2>

<div class="form-box">

<form method="POST">

<div class="row">

<div class="col-md-6">
<label class="mb-1">Employee No.</label>
<input type="text" name="employee_no" class="form-control" required>
</div>

<div class="col-md-6">

<label class="mb-1">Create a user account before adding an employee.</label>

<select name="user_id" class="form-select" required>

<option value="">Select User</option>

<?php

$user=mysqli_query($conn,"SELECT * FROM users WHERE role='User'");

while($u=mysqli_fetch_assoc($user)){

?>

<option value="<?php echo $u['id']; ?>">

<?php echo $u['fullname']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6">
<label class="mb-1">Status</label>
<select name="status" class="form-select" required>
<option value="Active">Active</option>
<option value="Leave">Leave</option>
</select>
</div>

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
<label class="mb-1">Department</label>
<input type="text" name="department" class="form-control" required>
</div>

<div class="col-md-6">
<label class="mb-1">Position</label>
<input type="text" name="position" class="form-control" required>
</div>

</div>

<div class="form-actions">
<button type="submit" name="save" class="btn-save">Save</button>
<a href="employees.php" class="btn-cancel">Cancel</a>
<button type="reset" class="btn-delete">Delete</button>
</div>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>