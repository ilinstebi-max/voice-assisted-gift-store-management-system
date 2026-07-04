<?php

include "config/db.php";

$sql="SELECT orders.*,products.name AS product_name,products.price,products.image 
FROM orders 
JOIN products ON orders.product_id = products.id 
ORDER BY orders.id DESC";

$result=$conn->query($sql);

?>

<html>

<head>
<title>My Orders</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2 class="title">📦 My Orders</h2>

<div class="grid">

<?php while($row=$result->fetch_assoc()){ ?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>" width="120">

<h3><?php echo $row['product_name']; ?></h3>

<p>Price: ₹<?php echo $row['price']; ?></p>

<p>Name: <?php echo $row['name']; ?></p>

<p>Mobile: <?php echo $row['mobile']; ?></p>

<p>Date: <?php echo $row['order_date']; ?></p>

</div>

<?php } ?>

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