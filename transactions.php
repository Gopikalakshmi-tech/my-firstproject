<?php
include "db.php";

$result = mysqli_query($conn,"
SELECT transactions.*, customers.name
FROM transactions
JOIN customers ON customers.id = transactions.customer_id
");
?>

<html>
<head>
<title>Transactions</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>Transactions</h2>

<table border="1" align="center">

<tr>
<th>Customer</th>
<th>Item</th>
<th>Credit</th>
<th>Payment</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['item']; ?></td>
<td><?php echo $row['credit_amount']; ?></td>
<td><?php echo $row['payment_amount']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>