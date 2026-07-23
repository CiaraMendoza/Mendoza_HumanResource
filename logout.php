<?php

session_start();

if(isset($_GET['confirm'])){

    session_destroy();
    header("Location:index.php");
    exit();

}

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Logout</title>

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
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:25px;
}

.logout-card{
width:380px;
background:#fff;
border-radius:15px;
border:1px solid #dcdcdc;
box-shadow:0 8px 20px rgba(0,0,0,.08);
padding:35px 30px;
text-align:center;
}

.logout-icon{
width:65px;
height:65px;
border-radius:50%;
background:#f8d7da;
color:#dc3545;
display:flex;
align-items:center;
justify-content:center;
font-size:2rem;
margin:0 auto 16px auto;
}

.logout-card h4{
font-weight:700;
color:#222;
margin-bottom:8px;
}

.logout-card p{
color:#666;
font-size:14px;
margin-bottom:24px;
}

.btn-row{
display:flex;
gap:10px;
}

.btn-cancel{
flex:1;
background:#f1f1f1;
color:#333;
border:none;
padding:11px;
border-radius:8px;
font-weight:600;
text-decoration:none;
}

.btn-cancel:hover{
background:#e2e2e2;
color:#333;
}

.btn-logout{
flex:1;
background:#dc3545;
color:#fff;
border:none;
padding:11px;
border-radius:8px;
font-weight:600;
text-decoration:none;
}

.btn-logout:hover{
background:#bb2d3b;
color:#fff;
}

</style>

</head>
<body>

<?php

if($_SESSION['role']=="Admin"){
    include "sidebar.php";
}else{
    include "user_sidebar.php";
}

?>

<div class="content">

<div class="logout-card">

<div class="logout-icon">
<i class="bi bi-box-arrow-right"></i>
</div>

<h4>Log Out</h4>
<p>Are you sure you want to log out?</p>

<div class="btn-row">
<?php if($_SESSION['role']=="Admin"){ ?>

<a href="admin_dashboard.php" class="btn-cancel">Cancel</a>

<?php }else{ ?>

<a href="user_dashboard.php" class="btn-cancel">Cancel</a>

<?php } ?>
<a href="logout.php?confirm=1" class="btn-logout">Log Out</a>
</div>

</div>

</div>

</body>
</html>