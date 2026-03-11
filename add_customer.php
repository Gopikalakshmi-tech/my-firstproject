
<?php
include "../db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];

$query = "INSERT INTO customers(name,phone)
VALUES('$name','$phone')";

if(mysqli_query($conn,$query)){
echo "✅ Customer Added Successfully";
}
else{
echo "❌ Error Adding Customer";
}

?>

