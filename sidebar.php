<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>


<style>

.sidebar{

position:fixed;

left:0;

top:0;

width:250px;

height:100vh;

background:#20395f;

padding:15px;

overflow:hidden;

}

.sidebar .logo{

display:flex;

flex-direction:column;

align-items:center;

justify-content:center;

margin-bottom:18px;

}

.sidebar .logo img{

width:50px;

height:50px;

object-fit:contain;

margin-bottom:6px;

}

.sidebar .logo h5{

color:white;

font-size:16px;

font-weight:700;

line-height:20px;

text-align:center;

margin:0;

}

.sidebar a{

display:block;

background:#d1d1d1;

color:black;

text-decoration:none;

padding:8px 10px;

margin-bottom:4px;

border-radius:5px;

font-size:15px;

font-weight:600;

}

.sidebar a:hover,
.sidebar a.active{

background:#0B3D91;

color:white;

}

.sidebar i{

margin-right:8px;

font-size:15px;

}
</style>



<div class="sidebar">


<div class="logo">

<img src="https://cdn-icons-png.flaticon.com/512/6839/6839456.png" alt="HR Logo">

<h5>
HUMAN RESOURCE<br>
MANAGEMENT SYSTEM
</h5>

</div>

<a href="home.php"
class="<?php echo ($current_page=='home.php')?'active':''; ?>">

<i class="bi bi-house-door-fill"></i>

Home Page

</a>

<a href="dashboard.php"
class="<?php echo ($current_page=='dashboard.php')?'active':''; ?>">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>




<a href="employees.php"
class="<?php echo ($current_page=='employees.php')?'active':''; ?>">

<i class="bi bi-people-fill"></i>

Employees

</a>



<a href="recruitment.php"
class="<?php echo ($current_page=='recruitment.php')?'active':''; ?>">

<i class="bi bi-person-plus-fill"></i>

Recruitment

</a>



<a href="attendance.php"
class="<?php echo ($current_page=='attendance.php')?'active':''; ?>">

<i class="bi bi-clock-history"></i>

Attendance

</a>



<a href="payroll.php"
class="<?php echo ($current_page=='payroll.php')?'active':''; ?>">

<i class="bi bi-cash-stack"></i>

Payroll

</a>



<a href="reports.php"
class="<?php echo ($current_page=='reports.php')?'active':''; ?>">

<i class="bi bi-bar-chart-fill"></i>

Reports

</a>



<a href="settings.php"
class="<?php echo ($current_page=='settings.php')?'active':''; ?>">

<i class="bi bi-gear-fill"></i>

Settings

</a>



<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>



</div>