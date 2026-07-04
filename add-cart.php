<?php

session_start();
include "config/db.php";

$product=$_POST['product_id'];

$conn->query("INSERT INTO cart(product_id) VALUES('$product')");

header("Location: cart.php");

?>