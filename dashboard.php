<?php

include "config.php";

session_start();


if(!isset($_SESSION['user'])){

header("Location:index.php");

exit();

}



$totalEmployees=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM employees"));

$totalPresent=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE status='Present'"));

$totalLeave=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE status='Leave'"));

$totalApplicants=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM recruitment"));

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Dashboard</title>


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



.sidebar{

position:fixed;

left:0;

top:0;

width:250px;

height:100vh;

background:#20395f;

padding:25px;

}



.logo{

color:white;

text-align:center;

font-size:20px;

font-weight:700;

line-height:25px;

margin-bottom:30px;

}



.sidebar a{

display:block;

background:#d1d1d1;

color:black;

text-decoration:none;

padding:12px;

margin-bottom:10px;

border-radius:5px;

font-size:17px;

font-weight:600;

}



.sidebar a:hover,
.sidebar a.active{

background:#0B3D91;

color:white;

}



.sidebar i{

margin-right:8px;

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
font-size:30px;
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


.cards{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:20px;

}



.card-box{

background:white;

padding:10px;

border:1px solid #aaa;

text-align:center;

box-shadow:0 5px 10px rgba(0,0,0,.1);

}



.card-box h5{

font-size:18px;

margin-bottom:15px;

}



.card-box h2{

font-size:35px;

color:#1685f5;

}



.graph-box{

margin-top:10px;

background:white;

padding:10px;

border:1px solid #aaa;

}



.graph-box img{

width:100%;

height:280px;

object-fit:contain;

}



</style>


</head>


<body>

<?php include "sidebar.php"; ?>

<div class="content">



<div class="header">


<div>

<h2>Dashboard</h2>

<h4>Welcome Back, Admin!</h4>

</div>



<div class="profile">
<i class="bi bi-person-circle"></i>
<span><?php echo $_SESSION['fullname']; ?></span>
</div>

</div>





<div class="cards">



<div class="card-box">

<h5>Total Employees</h5>

<h2>

<?php echo $totalEmployees; ?>

</h2>

</div>




<div class="card-box">

<h5>Present</h5>

<h2 style="color:green">

<?php echo $totalPresent; ?>

</h2>

</div>




<div class="card-box">

<h5>Leave</h5>

<h2 style="color:red">

<?php echo $totalLeave; ?>

</h2>

</div>




<div class="card-box">

<h5>Applicants</h5>

<h2 style="color:#5146ff">

<?php echo $totalApplicants; ?>

</h2>

</div>



</div>





<div class="graph-box">


<img src="https://www.sbdcnj.com/wp-content/uploads/Productivity-Chart-3-1st-Quarter-2023-Revised.png">


</div>




</div>



</body>

</html>