```html
<?php

$name = $_POST['name'] ?? '';
$mobile = $_POST['mobile'] ?? '';
$address = $_POST['address'] ?? '';
$product_id = $_POST['product_id'] ?? '';

?>

<html>

<head>
<title>Payment</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:url('images/payment-bg.jpg');
background-size:cover;
background-position:center;
}

/* NAVBAR */

.navbar{
background:#111;
padding:15px;
display:flex;
gap:20px;
}

.navbar a{
color:white;
text-decoration:none;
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
color:white;
font-size:30px;
}

/* PAYMENT CARD */

.payment-box{
width:420px;
margin:40px auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

/* OPTIONS */

.option{
margin-bottom:20px;
}

/* INPUTS */

input[type=text],
input[type=password]{
width:100%;
padding:10px;
margin-top:8px;
border-radius:8px;
border:1px solid #ccc;
}

/* QR IMAGE SPACE */

.qr-box{
margin-top:10px;
border:2px dashed #999;
height:150px;
display:flex;
align-items:center;
justify-content:center;
color:#777;
}

/* BUTTON */

.place-btn{
width:100%;
background:linear-gradient(90deg,#ff7a18,#ffb347);
border:none;
padding:12px;
color:white;
font-size:16px;
border-radius:30px;
cursor:pointer;
}

/* BACK FLOAT */

.back-btn{
position:fixed;
right:20px;
top:50%;
background:#6c63ff;
color:white;
padding:12px 18px;
border:none;
border-radius:30px;
cursor:pointer;
}

</style>

<script>

function showOption(type){

document.getElementById("card").style.display="none";
document.getElementById("upi").style.display="none";
document.getElementById("qr").style.display="none";

if(type=="card") document.getElementById("card").style.display="block";
if(type=="upi") document.getElementById("upi").style.display="block";
if(type=="qr") document.getElementById("qr").style.display="block";

}

</script>

</head>

<body>

<div class="navbar">

<a href="dashboard.php">🏠 Home</a>

<a href="products.php">🎁 Products</a>

<a href="cart.php">🛒 Cart</a>

<button onclick="startVoice()">🎤 Voice Assistant</button>

</div>

<h2 class="title">Payment Method</h2>

<form action="place-order.php" method="post" onsubmit="return validatePayment()">

<div class="payment-box">

<div class="option">
<input type="radio" name="payment" value="Cash" onclick="showOption('none')" checked>
Cash on Delivery
</div>

<div class="option">
<input type="radio" name="payment" value="Card" onclick="showOption('card')">
Card Payment
</div>

<div id="card" style="display:none">

<input type="text" id="card_number" placeholder="Card Number">
<input type="text" id="expiry" placeholder="Expiry MM/YY">
<input type="text" id="cvv" placeholder="CVV">
</div>

<div class="option">
<input type="radio" name="payment" value="UPI" onclick="showOption('upi')">
UPI Payment
</div>

<div id="upi" style="display:none">
<input type="text" id="upi_id" placeholder="Enter UPI ID">
<input type="password" id="upi_pin" placeholder="Enter UPI PIN">
</div>

<div class="option">
<input type="radio" name="payment" value="QR" onclick="showOption('qr')">
PhonePe / GPay QR
</div>

<div id="qr" style="display:none">

<div class="qr-box">

<img src="images/qr.png" width="120">

</div>

</div>

<input type="hidden" name="name" value="<?php echo $name; ?>">
<input type="hidden" name="mobile" value="<?php echo $mobile; ?>">
<input type="hidden" name="address" value="<?php echo $address; ?>">
<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

<br>

<button class="place-btn">Place Order</button>

</div>

</form>

<button class="back-btn" onclick="goBack()">⬅ Back</button>

<script src="voice/voice.js"></script>

<script>

function goBack(){
history.back();
}

</script>
<script>

function validatePayment(){

let payment = document.querySelector('input[name="payment"]:checked').value;

if(payment=="Card"){

let card=document.getElementById("card_number").value;
let exp=document.getElementById("expiry").value;
let cvv=document.getElementById("cvv").value;

if(card=="" || exp=="" || cvv==""){
alert("Please enter card details");
return false;
}

}

if(payment=="UPI"){

let upi=document.getElementById("upi_id").value;
let pin=document.getElementById("upi_pin").value;

if(upi=="" || pin==""){
alert("Please enter UPI ID and PIN");
return false;
}

}

return true;

}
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
