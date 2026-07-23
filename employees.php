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

    mysqli_query($conn,"INSERT INTO employees(employee_no,firstname,lastname,email,phone,department,position,status)
    VALUES('$employee_no','$firstname','$lastname','$email','$phone','$department','$position','$status')");

    header("Location:employees.php");
    exit();

}

$search="";

if(isset($_GET['search']) && trim($_GET['search'])!=""){

    $search=mysqli_real_escape_string($conn,trim($_GET['search']));

    $employees=mysqli_query($conn,"
SELECT *
FROM employees
WHERE employee_no LIKE '%$search%'
OR firstname LIKE '%$search%'
OR lastname LIKE '%$search%'
OR CONCAT(firstname,' ',lastname) LIKE '%$search%'
OR email LIKE '%$search%'
OR phone LIKE '%$search%'
OR department LIKE '%$search%'
OR position LIKE '%$search%'
OR status LIKE '%$search%'
ORDER BY id DESC
");

}else{

    $employees=mysqli_query($conn,"
    SELECT *
    FROM employees
    ORDER BY id DESC
    ");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Employees</title>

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
color:#1a1a1a;
}
.top-bar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
gap:15px;
}

.search-box{
width:350px;
}

.search-box input{
height:45px;
border-radius:10px;
}

.add-btn{
display:inline-flex;
align-items:center;
gap:8px;
background:#1e90ff;
color:white;
height:45px;
padding:0 22px;
border:none;
border-radius:10px;
font-weight:600;
white-space:nowrap;
text-decoration:none;
}
.add-btn:hover{
background:#082f72;
color:white;
}
.table-box{
background:white;
padding:25px;
border-radius:10px;
border:1px solid #aaa;
box-shadow:0 5px 10px rgba(0,0,0,.1);
}

table{
margin:0;
}

th{
background:#0B3D91!important;
color:white!important;
text-align:center;
}

td{
text-align:center;
vertical-align:middle;
}

.badge-active{
background:#198754;
padding:8px 14px;
border-radius:30px;
color:white;
}

.badge-leave{
background:#dc3545;
padding:8px 14px;
border-radius:30px;
color:white;
}

.action a{
margin:0 4px;
font-size:18px;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="header">

<h2>Employees</h2>

<div class="profile">
<i class="bi bi-person-circle"></i>
<span><?php echo $_SESSION['fullname']; ?></span>
</div>

</div>

<div class="top-bar">

<form method="GET" class="d-flex search-box">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Employee..."
value="<?php echo $search; ?>">

<button
class="btn btn-primary ms-2">
<i class="bi bi-search"></i>
</button>

</form>

<a href="add_employee.php" class="add-btn">
<i class="bi bi-plus-circle"></i> Add Employee
</a>

</div>

<div class="table-box">

<table class="table table-bordered table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Employee No.</th>

<th>First Name</th>

<th>Last Name</th>

<th>Email</th>

<th>Phone</th>

<th>Department</th>

<th>Position</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($employees)>0){

while($row=mysqli_fetch_assoc($employees)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['employee_no']; ?></td>

<td><?php echo $row['firstname']; ?></td>

<td><?php echo $row['lastname']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['position']; ?></td>

<td>

<?php

if($row['status']=="Active"){

?>

<span class="badge-active">

<?php echo $row['status']; ?>

</span>

<?php

}else{

?>

<span class="badge-leave">

<?php echo $row['status']; ?>

</span>

<?php

}

?>

</td>

<td class="action">

<a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square"></i>
</a>

<a href="delete_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
    <i class="bi bi-trash"></i>
</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="10">

No Employee Record Found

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