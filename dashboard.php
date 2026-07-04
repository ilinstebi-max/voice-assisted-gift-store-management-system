<?php
session_start();
if(!isset($_SESSION['user'])){
header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stebi's Gift World</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#ffe6f0,#ff99cc);
overflow-x:hidden;
}

/* NAVBAR */

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
background:linear-gradient(90deg,#ff4b6e,#ff2b5c);
padding:15px 30px;
color:white;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.navbar h2{
margin:0;
}

.navbar a{
color:white;
text-decoration:none;
margin:0 10px;
font-weight:500;
}

.navbar button{
background:white;
color:#ff2b5c;
border:none;
padding:8px 15px;
border-radius:20px;
cursor:pointer;
font-weight:600;
}

/* TOP BANNER (YOU CAN PUT IMAGE HERE) */

.top-banner{
margin:20px auto;
max-width:1200px;
height:260px;
background:url('banner.jpg') center/cover no-repeat;
border-radius:25px;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
color:white;
text-shadow:2px 2px 8px rgba(0,0,0,0.6);
box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

.top-banner h1{
margin:0;
font-size:40px;
}

.top-banner p{
font-size:18px;
}

/* GIFT BOX MODULES */

.cards{
display:flex;
justify-content:center;
flex-wrap:wrap;
gap:35px;
max-width:1200px;
margin:40px auto;
}

.gift-box{
width:200px;
height:200px;
background:linear-gradient(135deg,#ff4d94,#ff80bf,#ff66cc);
border-radius:25px;
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
text-align:center;
color:white;
font-weight:600;
font-size:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.25);
transition:0.4s;
}

.gift-box:hover{
transform:translateY(-10px) scale(1.05);
box-shadow:0 15px 35px rgba(0,0,0,0.35);
}

/* GIFT ICON */

.gift-icon{
font-size:65px;
margin-bottom:10px;
animation:shake 3s infinite;
}

@keyframes shake{
0%{transform:rotate(0deg)}
25%{transform:rotate(6deg)}
50%{transform:rotate(-6deg)}
75%{transform:rotate(6deg)}
100%{transform:rotate(0deg)}
}

/* BUTTON */

.gift-box a{
margin-top:8px;
padding:6px 14px;
background:white;
color:#ff2b5c;
border-radius:20px;
text-decoration:none;
font-size:14px;
font-weight:600;
}

/* FOOTER */

.footer{
margin-top:40px;
background:linear-gradient(90deg,#ff416c,#ff2b5c);
color:white;
padding:25px;
text-align:center;
}

/* FALLING GIFTS */

.gift{
position:fixed;
top:-50px;
font-size:28px;
animation:fall 7s linear infinite;
}

@keyframes fall{
0%{transform:translateY(-50px) rotate(0deg);}
100%{transform:translateY(100vh) rotate(360deg);}
}

</style>

</head>

<body>

<!-- FALLING GIFTS -->

<div class="gift" style="left:5%">🎁</div>
<div class="gift" style="left:15%;animation-delay:1s;">🎉</div>
<div class="gift" style="left:25%;animation-delay:2s;">🎁</div>
<div class="gift" style="left:35%;animation-delay:3s;">🎊</div>
<div class="gift" style="left:45%;animation-delay:1.5s;">🎁</div>
<div class="gift" style="left:55%;animation-delay:2.5s;">🎉</div>
<div class="gift" style="left:65%;animation-delay:3.5s;">🎁</div>
<div class="gift" style="left:75%;animation-delay:2s;">🎊</div>
<div class="gift" style="left:85%;animation-delay:1.8s;">🎁</div>
<div class="gift" style="left:95%;animation-delay:3s;">🎉</div>

<!-- NAVBAR -->

<div class="navbar">

<h2>🎁 STEBI's GIFT WORLD</h2>

<div>
<a href="products.php">Products</a>
<a href="cart.php">Cart</a>
<a href="orders.php">Orders</a>
<a href="customers.php">Customers</a>
<a href="admin/admin-login.php">Admin</a>
<a href="logout.php">Logout</a>

<button onclick="startVoice()">🎤 Voice Assistant</button>
</div>

</div>

<!-- TOP BANNER -->

<div class="top-banner">

<h1>Welcome to Stebi's Gift World</h1>
<p>Manage your products, orders and customers easily</p>

</div>

<!-- GIFT BOX MODULES -->

<div class="cards">

<div class="gift-box">
<div class="gift-icon">🎁</div>
Products
<a href="products.php">Open</a>
</div>

<div class="gift-box">
<div class="gift-icon">🎁</div>
Cart
<a href="cart.php">Open</a>
</div>

<div class="gift-box">
<div class="gift-icon">🎁</div>
Orders
<a href="orders.php">Open</a>
</div>

<div class="gift-box">
<div class="gift-icon">🎁</div>
Customers
<a href="customers.php">Open</a>
</div>

<div class="gift-box">
<div class="gift-icon">🎁</div>
Admin
<a href="admin/admin-login.php">Open</a>
</div>

</div>

<!-- FOOTER -->

<div class="footer">

<h3>Stebi's Gift World</h3>

<p>📞 Phone : +91 9876543210</p>

<p>📧 Email : stebigifts@gmail.com</p>

<p>📍 Address : Chennai, Tamil Nadu</p>

<p>© 2026 Stebi's Gift World</p>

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