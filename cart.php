```php
<?php
include "config/db.php";

$result=$conn->query("SELECT products.* FROM cart 
JOIN products ON cart.product_id=products.id");
?>

<!DOCTYPE html>
<html>

<head>

<title>Cart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background-image:url('images/cart-bg.jpg');
background-size:cover;
background-position:center;
background-attachment:fixed;
}

/* NAVBAR */

.navbar{
background:rgba(0,0,0,0.6);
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
margin-top:25px;
font-size:30px;
color:white;
text-shadow:0 3px 6px rgba(0,0,0,0.5);
}

/* GRID */

.grid{
width:90%;
margin:40px auto;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

/* PRODUCT CARD */

.card{
background:linear-gradient(135deg,#ffffff,#eef2ff);
border-radius:15px;
padding:20px;
text-align:center;
box-shadow:0 8px 20px rgba(0,0,0,0.3);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px) scale(1.03);
}

.card img{
width:120px;
height:120px;
object-fit:cover;
border-radius:10px;
}

.card h3{
margin:10px 0;
color:#333;
}

.card p{
color:#6c63ff;
font-weight:600;
font-size:18px;
}

/* QUANTITY */

.card input{
width:60px;
padding:5px;
border-radius:5px;
border:1px solid #ccc;
text-align:center;
}

/* BUTTONS */

.buy-btn{
background:linear-gradient(90deg,#28a745,#00c853);
color:white;
border:none;
padding:9px 16px;
border-radius:25px;
cursor:pointer;
}

.buy-btn:hover{
background:linear-gradient(90deg,#00c853,#28a745);
}

.remove-btn{
display:inline-block;
margin-top:10px;
background:#ff4d4d;
padding:6px 12px;
border-radius:20px;
color:white;
text-decoration:none;
}

.remove-btn:hover{
background:#d93636;
}

/* SIDE BACK BUTTON */

.back-btn{
position:fixed;
right:25px;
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

<h2 class="title">🛒 Your Cart</h2>

<div class="grid">

<?php while($row=$result->fetch_assoc()){ ?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

Quantity

<br><br>

<input type="number" value="1" min="1">

<br><br>

<a href="remove-cart.php?id=<?php echo $row['id']; ?>" class="remove-btn">
Remove
</a>

<br><br>

<form action="checkout.php" method="post">

<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

<button class="buy-btn">Buy</button>

</form>

</div>

<?php } ?>

</div>

<button class="back-btn" onclick="goBack()">⬅ Back</button>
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
