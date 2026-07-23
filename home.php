<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Human Resource Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{ 
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

html,body{
height:100%;
}

body{
background:#fff;
display:flex;
flex-direction:column;
}

.home-top h1{
font-size:22px;
font-weight:800;
color:#111;
text-align:center;
margin:0;
}

.home-main{
flex:1;
display:flex;
justify-content:space-between;
align-items:center;
padding:10px 50px;
gap:20px;
flex-wrap:wrap;
}

.home-tagline{
font-weight:700;
font-size:16px;
line-height:28px;
position:relative;
left:150px;
}

.home-photo{
width:450px;
height:190px;
object-fit:cover;
border-radius:8px;
margin-left:-15px;
}

.home-buttons{
display:flex;
flex-direction:column;
gap:10px;
}

.home-buttons a{
background:#1e90ff;
color:#fff;
text-decoration:none;
text-align:center;
padding:10px 30px;
border-radius:6px;
font-weight:700;
}
.home-top{
position:relative;
display:flex;
justify-content:center;
align-items:center;
padding:25px 50px;
}

.home-top-left{
position:absolute;
left:50px;
display:flex;
align-items:center;
}

.home-top-left img{
width:80px;
height:70px;
object-fit:contain;
}

.home-top h1{
font-size:22px;
font-weight:800;
color:#111;
text-align:center;
margin:0;
}
.home-buttons a:hover{
background:#0f7ae0;
color:#fff;
}

.home-footer{
background:#0B3D91;
color:#e6ecfa;
padding:25px 50px;
flex-shrink:0;
}

.footer-inner{
max-width:1000px;
margin:0 auto;
display:grid;
grid-template-columns:1.3fr 1.5fr 1fr 1fr;
gap:35px;
align-items:start;
}

.footer-col{
min-width:0;
}

.footer-col h6{
color:#fff;
font-weight:700;
font-size:16px;
margin-bottom:12px;
}

.footer-col ul{
list-style:disc;
padding-left:20px;
margin:0;
}

.footer-col ul li{
margin-bottom:7px;
}

.footer-col ul li a{
color:#e6ecfa;
text-decoration:none;
font-size:14px;
}

.footer-col ul li a:hover{
color:#fff;
text-decoration:underline;
}

.footer-contact-item{
display:flex;
align-items:center;
gap:8px;
margin-bottom:8px;
font-size:14px;
color:#e6ecfa;
}

.footer-contact-item i{
color:#fff;
font-size:15px;
}

.footer-col p{
font-size:14px;
line-height:22px;
color:#e6ecfa;
margin:0;
}


</style>

</head>
<body>

<div class="home-top">

<div class="home-top-left">

<img src="https://cdn-icons-png.flaticon.com/512/6839/6839456.png" alt="HR Logo">

</div>

<h1>
HUMAN RESOURCE MANAGEMENT SYSTEM
</h1>

</div>

<div class="home-main">

<p class="home-tagline">Building a good place<br>with each others</p>

<img src="https://cdn.prometheanworld.com/wp-content/uploads/2024/12/05223743/GettyImages-2065627423.jpg" alt="Team" class="home-photo">

<div class="home-buttons">
<a href="admin_login.php">Login as Admin</a>
<a href="user_login.php">Login as User</a>
</div>

</div>

<div class="home-footer">

<div class="footer-inner">

<div class="footer-col align-left">
<h6>Quick Link</h6>
<ul>
<li><a href="admin_login.php">Admin Login</a></li>
<li><a href="user_login.php">User Login</a></li>
<li><a href="register.php">Create Account</a></li>
</ul>
</div>

<div class="footer-col align-left">
<h6>Contact</h6>
<div class="footer-contact-item">
<i class="bi bi-envelope-fill"></i>
<span>ciarafhe.mendoza@cvsu.edu.ph</span>
</div>
<div class="footer-contact-item">
<i class="bi bi-telephone-fill"></i>
<span>09293219269</span>
</div>
</div>

<div class="footer-col align-right">
<h6>Legal</h6>
<ul>
<li><a href="privacy.php">Privacy</a></li>
<li><a href="legal.php">Legal & Conditions</a></li>
</ul>
</div>

<div class="footer-col align-right">
<h6>Locations</h6>
<p>Silang, Cavite<br>Philippines</p>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>