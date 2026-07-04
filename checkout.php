<?php
$product_id = $_POST['product_id'];
?>

<html>

<head>
<title>Checkout</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:url('images/checkout-bg.jpg');
background-size:cover;
background-position:center;
background-attachment:fixed;
}

/* NAVBAR */

.navbar{
background:rgba(0,0,0,0.7);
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

.navbar a:hover{
color:#ffd700;
}

.navbar button{
padding:8px 15px;
border:none;
border-radius:20px;
cursor:pointer;
background:#ff7a18;
color:white;
}

/* TITLE */

.title{
text-align:center;
margin-top:40px;
font-size:30px;
color:white;
text-shadow:0 4px 8px rgba(0,0,0,0.6);
}

/* FORM CARD */

.form{
width:380px;
margin:40px auto;
background:rgba(255,255,255,0.9);
padding:35px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.4);
display:flex;
flex-direction:column;
gap:15px;
}

/* INPUTS */

.form input,
.form textarea{
padding:12px;
border-radius:10px;
border:1px solid #ccc;
font-size:14px;
outline:none;
}

.form textarea{
resize:none;
height:90px;
}

/* BUTTON */

.buy-btn{
background:linear-gradient(90deg,#ff7a18,#ffb347);
border:none;
color:white;
padding:12px;
border-radius:30px;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

.buy-btn:hover{
transform:scale(1.05);
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* BACK BUTTON FLOAT */

.back-btn{
position:fixed;
right:20px;
top:50%;
background:#6c63ff;
color:white;
padding:12px 20px;
border:none;
border-radius:30px;
cursor:pointer;
box-shadow:0 5px 15px rgba(0,0,0,0.4);
}

.back-btn:hover{
background:#574bdb;
}

</style>

</head>

<body>

<div class="navbar">

<a href="dashboard.php">🏠 Home</a>
<a href="products.php">🎁 Products</a>
<a href="cart.php">🛒 Cart</a>

<button onclick="startVoice()">🎤 Voice</button>

</div>

<h2 class="title">Customer Details</h2>

<form action="payment.php" method="post" class="form" id="checkoutForm">

<!-- NAME (Only Alphabets) -->
<input 
type="text"
name="name" 
placeholder="Full Name" 
pattern="[A-Za-z ]+" 
title="Only alphabets allowed"
required>

<input 
type="tel"
name="mobile" 
placeholder="Mobile Number"
maxlength="10"
required
oninput="this.value = this.value.replace(/[^0-9]/g, '')"
>
<!-- ADDRESS -->
<textarea 
name="address" 
placeholder="Address"
required></textarea>

<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

<button class="buy-btn">Continue to Payment</button>

</form>

<button class="back-btn" onclick="goBack()">⬅ Back</button>

<script src="voice/voice.js"></script>

<script>

// Voice welcome
window.onload = function(){
    speak("Welcome to Stebi's Gift World");
    setTimeout(()=>{
        startVoice();
    },2000);
}

// BACK BUTTON
function goBack(){
    window.history.back();
}

// FORM VALIDATION (Extra Safety)
document.getElementById("checkoutForm").addEventListener("submit", function(e){

    let name = document.querySelector("input[name='name']").value;
    let mobile = document.querySelector("input[name='mobile']").value;

    if(!/^[A-Za-z ]+$/.test(name)){
        alert("Name should contain only alphabets");
        e.preventDefault();
        return;
    }

    if(!/^[0-9]{10}$/.test(mobile)){
        alert("Mobile number must be exactly 10 digits");
        e.preventDefault();
        return;
    }

});

</script>

</body>

</html>