<?php

include "config/db.php";

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$address = $_POST['address'];
$product_id = $_POST['product_id'];

$date = date("Y-m-d");

$sql = "INSERT INTO orders(name,mobile,address,product_id,order_date)
VALUES('$name','$mobile','$address','$product_id','$date')";

if($conn->query($sql))
{
header("Location: success.php");
}
else
{
echo "Error: ".$conn->error;
}

?>