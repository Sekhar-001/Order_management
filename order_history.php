<?php
$conn = mysqli_connect("localhost", "root", "", "order_management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "
SELECT 
    C.name,
    P.product_name,
    O.quantity,
    P.price,
    (O.quantity * P.price) AS total_amount,
    O.order_date
FROM Orders O
JOIN Customers C ON O.customer_id = C.customer_id
JOIN Products P ON O.product_id = P.product_id
ORDER BY O.order_date DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Order History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 class="heading">Customer Order History</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total Amount</th>
        <th>Order Date</th>
    </tr>

    <?php
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['product_name']."</td>";
        echo "<td>".$row['quantity']."</td>";
        echo "<td>".$row['price']."</td>";
        echo "<td>".$row['total_amount']."</td>";
        echo "<td>".$row['order_date']."</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>