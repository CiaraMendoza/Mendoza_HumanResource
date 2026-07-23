<?php
include "config.php";

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location:recruitment.php");
    exit();
}

$id=mysqli_real_escape_string($conn,$_GET['id']);

$get=mysqli_query($conn,"
SELECT *
FROM recruitment
WHERE id='$id'
");

if(mysqli_num_rows($get)==0){
    header("Location:recruitment.php");
    exit();
}

$data=mysqli_fetch_assoc($get);


if(isset($_POST['update'])){

    $firstname=mysqli_real_escape_string($conn,$_POST['firstname']);
    $lastname=mysqli_real_escape_string($conn,$_POST['lastname']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);
    $department=mysqli_real_escape_string($conn,$_POST['department']);
    $position=mysqli_real_escape_string($conn,$_POST['position']);
    $status=mysqli_real_escape_string($conn,$_POST['status']);


    mysqli_query($conn,"
    UPDATE recruitment SET
    firstname='$firstname',
    lastname='$lastname',
    email='$email',
    phone='$phone',
    department='$department',
    position='$position',
    status='$status'
    WHERE id='$id'
    ");


    header("Location:recruitment.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Edit Recruitment</title>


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


html,
body{
height:100%;
overflow:hidden;
}


.content{

margin-left:250px;

padding:20px 35px;

height:100vh;

display:flex;

flex-direction:column;

justify-content:center;

}


.header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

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


.form-box{

width:100%;

max-width:1000px;

margin:auto;

background:white;

padding:25px 30px;

border-radius:15px;

border:1px solid #aaa;

box-shadow:0 10px 20px rgba(0,0,0,.08);

}


.form-control,
.form-select{

height:45px;

margin-bottom:15px;

}


.form-actions{

display:flex;

justify-content:center;

gap:10px;

margin-top:15px;

}


.btn-save{

background:#0B3D91;

color:white;

width:120px;

height:45px;

border:none;

border-radius:8px;

font-weight:600;

}


.btn-save:hover{

background:#082f72;

color:white;

}


.btn-cancel{

background:#6c757d;

color:white;

width:120px;

height:45px;

border-radius:8px;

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

</style>

</head>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Edit Recruitment</title>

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
padding:20px 35px;
height:100vh;
display:flex;
flex-direction:column;
justify-content:center;
}


.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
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


.form-box{

background:white;

width:100%;

max-width:1000px;

margin:auto;

padding:25px 30px;

border-radius:15px;

border:1px solid #aaa;

box-shadow:0 10px 20px rgba(0,0,0,.08);

}


.form-control,
.form-select{

height:45px;

margin-bottom:15px;

}



.form-actions{

display:flex;

justify-content:center;

gap:10px;

margin-top:10px;

}



.btn-save{

background:#28a745;

color:white;

width:120px;

height:45px;

border:none;

border-radius:8px;

font-weight:600;

}
.btn-save:hover{
background:#90EE90;
color:#000;
}

.btn-cancel{

background:#6c757d;

color:white;

width:120px;

height:45px;

border-radius:8px;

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


</style>

</head>


<body>


<?php include "sidebar.php"; ?>


<div class="content">


<div class="header">


<h2>Edit Recruitment</h2>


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


<div class="col-md-6">

<label class="mb-1">
First Name
</label>

<input
type="text"
name="firstname"
class="form-control"
value="<?php echo $data['firstname']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Last Name
</label>

<input
type="text"
name="lastname"
class="form-control"
value="<?php echo $data['lastname']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $data['email']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Phone
</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo $data['phone']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Department
</label>

<input
type="text"
name="department"
class="form-control"
value="<?php echo $data['department']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Position
</label>

<input
type="text"
name="position"
class="form-control"
value="<?php echo $data['position']; ?>"
required>

</div>



<div class="col-md-6">

<label class="mb-1">
Status
</label>


<select
name="status"
class="form-select"
required>


<option value="Pending" <?php if($data['status']=="Pending") echo "selected"; ?>>
Pending
</option>


<option value="Interview" <?php if($data['status']=="Interview") echo "selected"; ?>>
Interview
</option>


<option value="Hired" <?php if($data['status']=="Hired") echo "selected"; ?>>
Hired
</option>


<option value="Rejected" <?php if($data['status']=="Rejected") echo "selected"; ?>>
Rejected
</option>


</select>


</div>


</div>


<div class="form-actions">


<button
type="submit"
name="update"
class="btn-save">
Save
</button>


<a
href="recruitment.php"
class="btn-cancel">
Cancel
</a>


</div>


</form>


</div>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>