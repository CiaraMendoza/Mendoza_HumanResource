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

transition:.3s;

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

<a href="user_dashboard.php"
class="<?php echo ($current_page=='user_dashboard.php')?'active':''; ?>">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="user_profile.php"
class="<?php echo ($current_page=='user_profile.php')?'active':''; ?>">

<i class="bi bi-person-fill"></i>

My Profile

</a>

<a href="user_attendance.php"
class="<?php echo ($current_page=='user_attendance.php')?'active':''; ?>">

<i class="bi bi-clock-history"></i>

My Attendance

</a>

<a href="user_payroll.php"
class="<?php echo ($current_page=='user_payroll.php')?'active':''; ?>">

<i class="bi bi-cash-stack"></i>

My Payroll

</a>

<a href="settings.php"
class="<?php echo ($current_page=='settings.php' || $current_page=='change_password.php')?'active':''; ?>">

<i class="bi bi-gear-fill"></i>

Settings

</a>

<a href="logout.php"
class="<?php echo ($current_page=='logout.php')?'active':''; ?>">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>