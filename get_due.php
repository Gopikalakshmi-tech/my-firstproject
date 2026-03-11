<?php
include "../db.php";

$query = mysqli_query($conn,"
SELECT 
    customers.name AS name,
    customers.phone AS phone,
    COALESCE(SUM(transactions.credit_amount),0) - COALESCE(SUM(transactions.payment_amount),0) AS due
FROM transactions
JOIN customers ON customers.id = transactions.customer_id
GROUP BY customers.id
HAVING due > 0
");

echo "<table border='1' width='100%'>";
echo "<tr>
<th>Customer</th>
<th>Total Due</th>
<th>Reminder</th>
</tr>";

while($row = mysqli_fetch_assoc($query)){

    $name = $row['name'];
    $phone = preg_replace('/\D/', '', $row['phone']); // remove everything except digits
    $due = $row['due'];

    // Professional WhatsApp message
    $text = "🏪 Kunchiparthi Adilakshmi General Stores\n\nCustomer Name: $name\nOutstanding Due: ₹$due\n\nPlease clear the due amount at your earliest convenience.\n\nThank you 🙏";

    // URL encode the text
    $text = urlencode($text);

    echo "<tr>";
    echo "<td>".$name."</td>";
    echo "<td>₹".$due."</td>";
    echo "<td>
        <a target='_blank' href='https://wa.me/91$phone?text=$text'>
        WhatsApp Reminder
        </a>
    </td>";
    echo "</tr>";

}

echo "</table>";
?>