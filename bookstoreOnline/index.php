<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

//////////////////////////////////////
// 1️⃣ API #1 – CURRENCY EXCHANGE
//////////////////////////////////////

$exchangeRate = "Unavailable";

$exchangeUrl = "https://open.er-api.com/v6/latest/USD";
$exchangeResponse = @file_get_contents($exchangeUrl);

if ($exchangeResponse !== false) {
    $exchangeData = json_decode($exchangeResponse, true);

    if ($exchangeData && isset($exchangeData['rates']['MYR'])) {
        $exchangeRate = $exchangeData['rates']['MYR'];
    }
}

//////////////////////////////////////
// 2️⃣ API #2 – SHIPPING COST (SIMULATED)
//////////////////////////////////////

$shippingCost = rand(10,18);

//////////////////////////////////////
// 3️⃣ SQL JOIN QUERY
//////////////////////////////////////

$sql = "
SELECT customers.name, books.title, orders.order_date
FROM orders
JOIN customers ON orders.customer_id = customers.customer_id
JOIN books ON orders.book_id = books.book_id
";

$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Bookstore Order Monitoring</title>
</head>
<body>

<h2>Online Bookstore Order Monitoring System</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Customer Name</th>
    <th>Book Title</th>
    <th>Order Date</th>
    <th>Shipping Cost (RM)</th>
    <th>Exchange Rate (USD → MYR)</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row['name']."</td>
            <td>".$row['title']."</td>
            <td>".$row['order_date']."</td>
            <td>RM ".$shippingCost."</td>
            <td>1 USD = RM ".$exchangeRate."</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No records found</td></tr>";
}
?>

</table>

</body>
</html>