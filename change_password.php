<?php

include "config.php";

session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

$id=$_SESSION['user'];

$error="";
$success=false;

if(isset($_POST['save'])){

    $old=$_POST['old_password'];
    $new=$_POST['new_password'];
    $confirm=$_POST['confirm_password'];

    $user=mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
    $data=mysqli_fetch_assoc($user);

    if(md5($old)!=$data['password']){
        $error="Old Password is incorrect.";
    }elseif($new!==$confirm){
        $error="New Password and Confirm Password do not match.";
    }elseif(strlen($new)<6){
        $error="New password must be at least 6 characters long.";
    }else{
        $newHash=md5($new);
        mysqli_query($conn,"UPDATE users SET password='$newHash' WHERE id='$id'");
        $success=true;
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Change Password</title>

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
align-items:flex-start;
padding:35px 25px;
}

.settings-card{
width:480px;
background:#fff;
border-radius:15px;
border:1px solid #dcdcdc;
box-shadow:0 8px 20px rgba(0,0,0,.08);
overflow:hidden;
}

.settings-header{
text-align:center;
padding:26px 28px;
border-bottom:1px solid #ececec;
}

.settings-header h2{
font-size:26px;
font-weight:700;
color:#0B3D91;
margin:0;
}

.alert-box{
margin:18px 28px 0 28px;
padding:10px 15px;
border-radius:8px;
font-size:14px;
background:#f8d7da;
color:#842029;
}

.form-area{
padding:24px 28px 28px 28px;
}

.field-group{
margin-bottom:16px;
}

.field-group label{
display:block;
font-weight:600;
font-size:14px;
margin-bottom:6px;
color:#333;
}

.form-control{
height:44px;
background:#f8f9fa;
}

.btn-save{
width:100%;
margin-top:8px;
background:#28a745;
color:#fff;
border:none;
padding:12px;
border-radius:8px;
font-weight:700;
font-size:15px;
}

.btn-save:hover{
background:#90EE90;
color:#000;
}
.modal-icon{
width:60px;
height:60px;
border-radius:50%;
background:#198754;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-size:1.8rem;
margin:0 auto 12px auto;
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

<div class="settings-card">

<div class="settings-header">
<h2>Change Password</h2>
</div>

<?php if($error): ?>
<div class="alert-box"><?php echo $error; ?></div>
<?php endif; ?>

<div class="form-area">

<form method="POST">

<div class="field-group">
<label>Old Password</label>
<input type="password" name="old_password" class="form-control" placeholder="Enter Old Password" required>
</div>

<div class="field-group">
<label>New Password</label>
<input type="password" name="new_password" class="form-control" placeholder="Enter New Password" required minlength="6">
</div>

<div class="field-group">
<label>Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" placeholder="Re-enter New Password" required minlength="6">
</div>

<button type="submit" name="save" class="btn-save">Save Changes</button>

</form>

</div>

</div>

</div>

<?php if($success): ?>
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <div class="modal-icon"><i class="bi bi-check-lg"></i></div>
      <h5>Success!</h5>
      <p>Password changed successfully!</p>
      <a href="settings.php" class="btn btn-primary px-4">Okay</a>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if($success): ?>
<script>
new bootstrap.Modal(document.getElementById('successModal')).show();
</script>
<?php endif; ?>

</body>
</html>