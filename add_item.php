
<?php
include "../db.php";

$name = $_POST['name'];
$price = $_POST['price'];

$query = "INSERT INTO items(name,price)
VALUES('$name','$price')";

if(mysqli_query($conn,$query)){
echo "✅ Item Added Successfully";
}
else{
echo "❌ Error Adding Item";
}

?>

