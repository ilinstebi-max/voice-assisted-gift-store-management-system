
<?php

include "config/db.php";

/* SEARCH FUNCTION */

if(isset($_GET['search']))
{
$search = $_GET['search'];
$result = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
}
else
{
$result = $conn->query("SELECT * FROM products");
}

?>

<html>

<head>

<title>Products</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:#f4f6fb;
}

/* TITLE */

.title{
text-align:center;
font-size:30px;
margin-top:20px;
}

/* BANNER SLIDER */

.slider{
width:90%;
margin:20px auto;
overflow:hidden;
border-radius:15px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

.slider img{
width:100%;
height:350px;
object-fit:cover;
}

/* SEARCH */

.search-box{
text-align:center;
margin:20px;
}

.search-box input{
padding:10px;
width:250px;
border-radius:20px;
border:1px solid #ccc;
}

.search-btn{
padding:10px 15px;
border:none;
background:#6c63ff;
color:white;
border-radius:20px;
cursor:pointer;
}

.voice-btn{
padding:10px 15px;
border:none;
background:#ff6a00;
color:white;
border-radius:20px;
cursor:pointer;
}

/* GRID */

.grid{
width:90%;
margin:auto;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
padding-bottom:40px;
}

/* CARD */

.card{
background:white;
border-radius:15px;
padding:20px;
text-align:center;
box-shadow:0 5px 12px rgba(0,0,0,0.1);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

.card img{
width:150px;
height:150px;
object-fit:cover;
}

.card h3{
margin:10px 0;
}

.card p{
font-weight:600;
color:#6c63ff;
}

/* BUTTONS */

.cart-btn{
background:#28a745;
border:none;
color:white;
padding:8px 14px;
border-radius:20px;
cursor:pointer;
}

.buy-btn{
background:#ff4d4d;
border:none;
color:white;
padding:8px 14px;
border-radius:20px;
cursor:pointer;
}

</style>

</head>

<body>


<h2 class="title">🎁 Gift Store Products</h2>


<!-- BANNER SLIDER -->

<div class="slider">

<img id="banner" src="images/banner1.jpg">

</div>


<!-- SEARCH -->

<div class="search-box">

<form method="GET" action="products.php">

<input type="text" id="searchBox" name="search" placeholder="Search gifts...">

<button type="submit" class="search-btn">Search</button>
<button onclick="startVoice()">🎤 Voice Assistant</button>

</form>

</div>


<div class="grid">

<?php while($row=$result->fetch_assoc()){ ?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

<form action="add-cart.php" method="post">
<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
<button class="cart-btn">Add to Cart</button>
</form>

<form action="checkout.php" method="post">
<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
<button class="buy-btn">Buy Now</button>
</form>

</div>

<?php } ?>

</div>


<script src="voice/voice.js"></script>


<!-- BANNER SLIDER SCRIPT -->

<script>

let banners=[
"images/banner1.jpg",
"images/banner2.jpg",
"images/banner3.jpg"
];

let i=0;

setInterval(function(){

i++;

if(i>=banners.length){
i=0;
}

document.getElementById("banner").src=banners[i];

},3000);
</script>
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
