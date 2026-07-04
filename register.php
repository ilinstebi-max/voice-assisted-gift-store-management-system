<?php
include "config/db.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$conn->query("INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')");

header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Stebi Gift World</title>

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

/* BACKGROUND */
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ff6a88,#ff99ac);
}

/* CARD */
.login-box{
    background:#fff;
    padding:40px;
    width:350px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
    animation:fadeIn 1s ease;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    color:#ff4d6d;
    margin-bottom:20px;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:12px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#ff4d6d;
    box-shadow:0 0 6px #ff4d6d;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(45deg,#ff4d6d,#ff758c);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* LOGIN LINK */
a{
    display:block;
    margin-top:15px;
    text-decoration:none;
    color:#555;
}

a:hover{
    color:#ff4d6d;
}

</style>

</head>

<body>

<div class="login-box">

<h2>🎁 Create Account</h2>

<form method="post">

<input name="name" placeholder="Enter your name" required>

<input name="email" type="email" placeholder="Enter your email" required>

<input name="password" type="password" placeholder="Enter your password" required>

<button name="register">Register</button>

</form>

<a href="login.php">Already have account? Login</a>

</div>

</body>
</html>