<?php
include "../db.php";

$id=$_POST['id'];

mysqli_query($conn,"DELETE FROM customers WHERE id='$id'");

echo "Customer Deleted";
?>