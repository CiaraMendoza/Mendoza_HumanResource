<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}


$date="";


if(isset($_GET['date']) && $_GET['date']!=""){

    $date=mysqli_real_escape_string($conn,$_GET['date']);

    $attendance=mysqli_query($conn,"
    SELECT attendance.*,employees.firstname,employees.lastname,employees.employee_no
    FROM attendance
    INNER JOIN employees
    ON attendance.employee_id=employees.id
    WHERE attendance_date='$date'
    ORDER BY attendance.id DESC
    ");

}else{

    $attendance=mysqli_query($conn,"
    SELECT attendance.*,employees.firstname,employees.lastname,employees.employee_no
    FROM attendance
    INNER JOIN employees
    ON attendance.employee_id=employees.id
    ORDER BY attendance.id DESC
    ");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Attendance</title>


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


.top-bar{

display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;

}


.date-form{

display:flex;
align-items:center;

}


.date-form input{

height:45px;
width:220px;
border-radius:10px;

}


.date-btn{

height:45px;
margin-left:10px;

}


.add-btn{

display:inline-flex;
align-items:center;
gap:8px;
background:#1e90ff;
color:white;
height:45px;
padding:0 22px;
border-radius:10px;
text-decoration:none;
font-weight:600;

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


.badge-present{

background:#198754;
color:white;
padding:8px 14px;
border-radius:30px;

}


.badge-late{

background:#ffc107;
color:black;
padding:8px 14px;
border-radius:30px;

}


.badge-leave{

background:#6c757d;
color:white;
padding:8px 14px;
border-radius:30px;

}


.badge-absent{

background:#dc3545;
color:white;
padding:8px 14px;
border-radius:30px;

}


</style>


</head>


<body>


<?php include "sidebar.php"; ?>


<div class="content">


<div class="header">


<h2>
Attendance
</h2>


<div class="profile">

<i class="bi bi-person-circle"></i>

<span>
<?php echo $_SESSION['fullname']; ?>
</span>

</div>


</div>



<div class="top-bar">


<form method="GET" class="date-form">


<input 
type="date"
name="date"
class="form-control"
value="<?php echo $date; ?>">


<button class="btn btn-primary date-btn">

<i class="bi bi-search"></i>

</button>


</form>



<a href="add_attendance.php" class="add-btn">

<i class="bi bi-plus-circle"></i>

Add Attendance

</a>


</div>



<div class="table-box">


<table class="table table-bordered table-hover">


<thead>

<tr>

<th>ID</th>

<th>Employee ID</th>

<th>Name</th>

<th>Date</th>

<th>Time In</th>

<th>Time Out</th>

<th>Status</th>

</tr>


</thead>


<tbody>


<?php


if(mysqli_num_rows($attendance)>0){


while($row=mysqli_fetch_assoc($attendance)){


?>


<tr>


<td>

<?php echo $row['id']; ?>

</td>


<td>

<?php echo $row['employee_no']; ?>

</td>


<td>

<?php echo $row['firstname']." ".$row['lastname']; ?>

</td>


<td>

<?php echo $row['attendance_date']; ?>

</td>


<td>

<?php echo $row['time_in']; ?>

</td>


<td>

<?php echo $row['time_out']; ?>

</td>


<td>


<?php


if($row['status']=="Present"){

echo "<span class='badge-present'>Present</span>";

}elseif($row['status']=="Late"){

echo "<span class='badge-late'>Late</span>";

}elseif($row['status']=="Leave"){

echo "<span class='badge-leave'>Leave</span>";

}else{

echo "<span class='badge-absent'>Absent</span>";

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

No Attendance Record Found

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