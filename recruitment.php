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

$search="";

$search="";

if(isset($_GET['search']) && trim($_GET['search'])!=""){

    $search=mysqli_real_escape_string($conn,trim($_GET['search']));

    $recruitment=mysqli_query($conn,"
    SELECT *
    FROM recruitment
    WHERE firstname LIKE '%$search%'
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

    $recruitment=mysqli_query($conn,"
    SELECT *
    FROM recruitment
    ORDER BY id DESC
    ");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Recruitment</title>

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

.search-area{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
gap:15px;
}

.search-area form{
display:flex;
align-items:center;
}

.search-area input{
width:350px;
height:45px;
border-radius:10px;
}

.search-area .btn-primary{
height:45px;
border-radius:10px;
margin-left:8px;
padding:0 16px;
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

table th{
background:#0B3D91!important;
color:white!important;
text-align:center;
}

table td{
text-align:center;
vertical-align:middle;
}

.badge-pending{
background:#ffc107;
padding:8px 14px;
border-radius:30px;
color:black;
}

.badge-interview{
background:#0d6efd;
padding:8px 14px;
border-radius:30px;
color:white;
}

.badge-hired{
background:#198754;
padding:8px 14px;
border-radius:30px;
color:white;
}

.badge-rejected{
background:#dc3545;
padding:8px 14px;
border-radius:30px;
color:white;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<div class="header">
<h2>Recruitment</h2>
<div class="profile">
<i class="bi bi-person-circle"></i>
<span><?php echo $_SESSION['fullname']; ?></span>
</div>
</div>

<div class="search-area">

<form method="GET">
<input type="text" name="search" class="form-control" placeholder="Search Recruitment..." value="<?php echo $search; ?>">
<button class="btn btn-primary"><i class="bi bi-search"></i></button>
</form>

<a href="add_recruitment.php" class="add-btn">
<i class="bi bi-plus-circle"></i> Add Recruitment
</a>

</div>

<div class="table-box">

<table class="table table-bordered table-hover">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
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
if(mysqli_num_rows($recruitment)>0){
while($row=mysqli_fetch_assoc($recruitment)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['firstname']." ".$row['lastname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['position']; ?></td>
<td>
<?php
if($row['status']=="Pending"){
echo "<span class='badge-pending'>Pending</span>";
}elseif($row['status']=="Interview"){
echo "<span class='badge-interview'>Interview</span>";
}elseif($row['status']=="Hired"){
echo "<span class='badge-hired'>Hired</span>";
}else{
echo "<span class='badge-rejected'>Rejected</span>";
}
?>
</td>
<td>
<a href="edit_recruitment.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
</a>
<a href="delete_recruitment.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
</a>
</td>
</tr>

<?php
}
}else{
?>

<tr>
<td colspan="8" style="padding:20px;">No Recruitment Record Found</td>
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