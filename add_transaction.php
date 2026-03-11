
<?php
include "../db.php";

$customer = $_POST['customer'];
$item = $_POST['item'];
$credit = $_POST['credit'];
$payment = $_POST['payment'];

$date = date("Y-m-d");

$query = "INSERT INTO transactions
(customer_id,item,credit_amount,payment_amount,date)
VALUES('$customer','$item','$credit','$payment','$date')";

if(mysqli_query($conn,$query)){
echo "✅ Transaction Saved Successfully";
}
else{
echo "❌ Error Saving Transaction";
}

?>

