<?php

include 'db.php';

/* Get Form Data */

$name = $_POST['name'];

$food = $_POST['food'];

$quantity = $_POST['quantity'];

$address = $_POST['address'];

$payment = $_POST['payment'];

/* Insert User */

$userQuery = "

INSERT INTO users
(name,address)

VALUES

('$name','$address')

";

mysqli_query($conn,$userQuery);

/* Get User ID */

$user_id = mysqli_insert_id($conn);

/* Get Food Price */

$foodQuery = "

SELECT * FROM food_items

WHERE food_name='$food'

";

$result = mysqli_query(
    $conn,
    $foodQuery
);

$row = mysqli_fetch_assoc($result);

$food_id = $row['food_id'];

$price = $row['price'];

/* Total */

$total = $price * $quantity;

/* Insert Order */

$orderQuery = "

INSERT INTO orders
(user_id,order_date,total_amount,status)

VALUES

(
$user_id,
NOW(),
$total,
'Pending'
)

";

mysqli_query($conn,$orderQuery);

/* Get Order ID */

$order_id = mysqli_insert_id($conn);

/* Insert Order Details */

$detailQuery = "

INSERT INTO order_details
(order_id,food_id,quantity,subtotal)

VALUES

(
$order_id,
$food_id,
$quantity,
$total
)

";

mysqli_query($conn,$detailQuery);

/* Insert Payment */

$paymentQuery = "

INSERT INTO payments
(order_id,payment_method,payment_status)

VALUES

(
$order_id,
'$payment',
'Paid'
)

";

mysqli_query($conn,$paymentQuery);

echo "

<h2>
Order Placed Successfully ✅
</h2>

<a href='menu.html'>
Back To Menu
</a>

";

?>