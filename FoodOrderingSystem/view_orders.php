<?php

include 'db.php';

$query = "

SELECT
orders.order_id,
users.name,
food_items.food_name,
orders.total_amount,
orders.status

FROM orders

JOIN users
ON orders.user_id = users.user_id

JOIN order_details
ON orders.order_id =
order_details.order_id

JOIN food_items
ON order_details.food_id =
food_items.food_id

";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>

<head>

<title>View Orders</title>

<style>

table{

    width:80%;

    margin:auto;

    border-collapse:collapse;
}

th,td{

    padding:12px;

    border:1px solid black;

    text-align:center;
}

th{
    background:orange;
    color:white;
}

</style>

</head>

<body>

<h2 align="center">

All Orders

</h2>

<table>

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Food</th>
<th>Total</th>
<th>Status</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $row['order_id']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['food_name']; ?>
</td>

<td>
₹<?php echo $row['total_amount']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

</tr>

<?php } ?>

</table>

</body>

</html>