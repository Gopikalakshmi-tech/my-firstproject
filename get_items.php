
<?php
include "../db.php";

$result = mysqli_query($conn,"SELECT * FROM items");

echo "<table border='1' width='100%'>";

echo "<tr>
<th>Item Name</th>
<th>Price</th>
</tr>";

while($row = mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['name']."</td>";

echo "<td>₹".$row['price']."</td>";

echo "</tr>";

}

echo "</table>";
?>

