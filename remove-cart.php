<?php

include "config/db.php";

$id=$_GET['id'];

$conn->query("DELETE FROM cart WHERE product_id='$id'");

header("Location: cart.php");

?>