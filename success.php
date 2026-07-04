```html
<html>

<head>
<title>Order Success</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:url('images/success-bg.jpg');
background-size:cover;
background-position:center;
}

/* NAVBAR */

.navbar{
background:#111;
padding:15px;
display:flex;
gap:20px;
align-items:center;
}

.navbar a{
color:white;
text-decoration:none;
font-weight:500;
}

.navbar button{
padding:8px 15px;
border:none;
border-radius:20px;
cursor:pointer;
background:#ff7a18;
color:white;
}

/* SUCCESS BOX */

.success-box{
width:420px;
margin:120px auto;
background:white;
padding:40px;
border-radius:20px;
text-align:center;
box-shadow:0 15px 40px rgba(0,0,0,0.3);
animation:pop 0.6s ease;
}

@keyframes pop{
0%{transform:scale(0.6);opacity:0;}
100%{transform:scale(1);opacity:1;}
}

.success-box h2{
color:#28a745;
margin-bottom:10px;
}

.success-box p{
color:#555;
font-size:16px;
}

/* BUTTON */

.shop-btn{
display:inline-block;
margin-top:20px;
padding:12px 25px;
background:linear-gradient(90deg,#ff7a18,#ffb347);
color:white;
text-decoration:none;
border-radius:30px;
font-weight:500;
}

/* FALLING GIFTS */

.gift{
position:absolute;
top:-50px;
font-size:30px;
animation:fall linear infinite;
}

@keyframes fall{
0%{transform:translateY(-100px);}
100%{transform:translateY(110vh);}
}

</style>

</head>

<body>

<div class="navbar">

<a href="dashboard.php">🏠 Home</a>

<a href="products.php">🎁 Products</a>

<a href="cart.php">🛒 Cart</a>

<button onclick="goBack()">⬅ Back</button>

<button onclick="startVoice()">🎤 Voice Assistant</button>
</div>

<div class="success-box">

<h2>🎉 Order Placed Successfully</h2>

<p>Your order has been confirmed and will be delivered soon.</p>

<a href="products.php" class="shop-btn">Continue Shopping</a>

</div>

<!-- Falling Gift Animation -->

<div class="gift" style="left:10%;animation-duration:6s;">🎁</div>
<div class="gift" style="left:20%;animation-duration:8s;">🎁</div>
<div class="gift" style="left:35%;animation-duration:7s;">🎁</div>
<div class="gift" style="left:50%;animation-duration:5s;">🎁</div>
<div class="gift" style="left:65%;animation-duration:9s;">🎁</div>
<div class="gift" style="left:80%;animation-duration:6s;">🎁</div>
<div class="gift" style="left:90%;animation-duration:7s;">🎁</div>

<script src="voice/voice.js"></script>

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
```
