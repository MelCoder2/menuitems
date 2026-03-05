<?php
require 'config.php'; // connect to database

// grab all orders with customer name and dish name
$orders = $pdo->query("
    SELECT o.order_id, o.quantity, o.order_date,
           c.first_name, c.last_name,
           m.dish_name, m.price
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN menuitems m ON o.item_id = m.item_id
")->fetchAll(PDO::FETCH_ASSOC);
?>
<a href="landing.php">Add Order</a> |
<a href="orders.php">View Orders</a> |
<a href="adddish.php">Add Dish</a>

<h2>Orders</h2>

<table border="1" cellpadding="8">
  <tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Dish</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Order Date</th>
  </tr>

  <?php foreach ($orders as $row): ?> <!-- loop through each order -->
  <tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td> <!-- full name -->
    <td><?= $row['dish_name'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td><?= $row['order_date'] ?></td>
  </tr>
  <?php endforeach; ?>

</table>