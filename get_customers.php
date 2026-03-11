<?php
include "../db.php";

$result=mysqli_query($conn,"SELECT * FROM customers");

echo "<table border='1' width='100%'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['name']."</td>";

echo "<td>".$row['phone']."</td>";

echo "<td>

<button onclick='deleteCustomer(".$row['id'].")'>Delete</button>

</td>";

echo "</tr>";

}

echo "</table>";
?>