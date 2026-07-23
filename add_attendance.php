<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}


if(isset($_POST['save'])){

    $employee_id=mysqli_real_escape_string($conn,$_POST['employee_id']);
    $date=mysqli_real_escape_string($conn,$_POST['attendance_date']);
    $time_in=mysqli_real_escape_string($conn,$_POST['time_in']);
    $time_out=mysqli_real_escape_string($conn,$_POST['time_out']);
    $status=mysqli_real_escape_string($conn,$_POST['status']);


    mysqli_query($conn,"
    INSERT INTO attendance
    (employee_id,attendance_date,time_in,time_out,status)
    VALUES
    ('$employee_id','$date','$time_in','$time_out','$status')
    ");


    header("Location:attendance.php");
    exit();

}


$employees=mysqli_query($conn,"
SELECT *
FROM employees
ORDER BY firstname ASC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Add Attendance</title>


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
flex-direction:column;
justify-content:center;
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
padding:30px;
border-radius:15px;
border:1px solid #aaa;
box-shadow:0 5px 10px rgba(0,0,0,.1);

}


.form-control,
.form-select{

height:45px;

}


label{

font-weight:600;

}


.btn-save{

background:#28a745;
color:white;
height:45px;
width:150px;
border:none;
border-radius:10px;
font-weight:600;

}

.btn-save:hover{
background:#90EE90;
color:#000;
}
.btn-cancel{

background:#6c757d;
color:white;
height:45px;
width:150px;
border-radius:10px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
font-weight:600;

}


.btn-cancel:hover{

background:#5a6268;
color:white;

}


.actions{

display:flex;
justify-content:center;
gap:15px;
margin-top:25px;

}

</style>


</head>


<body>


<?php include "sidebar.php"; ?>


<div class="content">


<div class="header">


<h2>
Add Attendance
</h2>


<div class="profile">

<i class="bi bi-person-circle"></i>

<span>
<?php echo $_SESSION['fullname']; ?>
</span>

</div>


</div>



<div class="form-box">


<form method="POST">


<div class="row">


<div class="col-md-6 mb-3">


<label>
Employee
</label>


<select name="employee_id" class="form-select" required>


<option value="">
Select Employee
</option>


<?php

while($row=mysqli_fetch_assoc($employees)){

?>


<option value="<?php echo $row['id']; ?>">

<?php echo $row['employee_no']." - ".$row['firstname']." ".$row['lastname']; ?>

</option>


<?php

}

?>


</select>


</div>



<div class="col-md-6 mb-3">


<label>
Date
</label>


<input
type="date"
name="attendance_date"
class="form-control"
required>


</div>



<div class="col-md-6 mb-3">


<label>
Time In
</label>


<input
type="time"
name="time_in"
class="form-control"
required>


</div>



<div class="col-md-6 mb-3">


<label>
Time Out
</label>


<input
type="time"
name="time_out"
class="form-control">


</div>



<div class="col-md-6 mb-3">


<label>
Status
</label>


<select
name="status"
class="form-select"
required>


<option value="Present">
Present
</option>


<option value="Late">
Late
</option>


<option value="Leave">
Leave
</option>


<option value="Absent">
Absent
</option>


</select>


</div>


</div>



<div class="actions">


<button
type="submit"
name="save"
class="btn-save">

Save

</button>



<a href="attendance.php" class="btn-cancel">

Cancel

</a>


</div>



</form>


</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>