<?php
session_start();
include "config/db.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$q="SELECT * FROM users WHERE email='$email' AND password='$password'";
$r=$conn->query($q);

if($r->num_rows>0){
$_SESSION['user']=$email;
header("Location: dashboard.php");
}else{
$msg="Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stebi Gift World Login</title>

<style>

body{
margin:0;
padding:0;
font-family:Arial, Helvetica, sans-serif;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:url('images/login_bg.jpg');
background-size:cover;
background-position:center;
}

/* login card */

.login-box{
background:#ffffff;
padding:40px;
width:360px;
border-radius:15px;
box-shadow:0 15px 35px rgba(0,0,0,0.2);
text-align:center;
}

/* title */

.login-box h2{
margin-bottom:25px;
color:#333;
}

/* inputs */

.login-box input{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ddd;
font-size:15px;
outline:none;
}

/* button */

.login-box button{
width:100%;
padding:12px;
margin-top:10px;
border:none;
border-radius:8px;
background:#ff5a3c;
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

/* button hover */

.login-box button:hover{
background:#e6482e;
}

/* link */

.login-box a{
text-decoration:none;
color:#ff5a3c;
font-weight:bold;
}

/* error */

.error{
color:red;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-box">

<h2>🎁 Stebi Gift World</h2>

<?php if(isset($msg)) echo "<p class='error'>$msg</p>"; ?>

<form method="post">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button name="login">Login</button>

</form>

<br>

<p><a href="register.php">Create Account</a></p>

</div>
<script src="voice/voice.js"></script>
<script>
window.onload = function(){
    speak("Welcome to Stebi's Gift World");
    setTimeout(()=>{
        startVoice();
    },2000);
}
</script>
</body>
</html>