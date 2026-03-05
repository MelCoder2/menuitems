<?php

require 'config.php'; // connect to database

// grab all dishes from database - must be at the top
$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['add'])) {

    $fname = $_POST['first_name'];   // gets first name
    $lname = $_POST['last_name'];    // gets last name
    $phone = $_POST['phone_number']; // gets phone number
    $menu  = $_POST['MenuItems'];    // gets selected dish
    $quant = $_POST['quantity'];     // gets quantity

    // saves customer to database first
    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$fname, $lname, $phone]);
    $customer_id = $pdo->lastInsertId(); // grabs the new customer id

    // saves order to database
    $stmt2 = $pdo->prepare("INSERT INTO orders (customer_id, item_id, quantity, order_date) VALUES (?, ?, ?, NOW())");
    $stmt2->execute([$customer_id, $menu, $quant]);

    echo "NAME: " . $fname . "<br>";
    echo "LAST NAME: " . $lname . "<br>";
    echo "PHONE: " . $phone . "<br>";
}
?>
<a href="landing.php">Add Order</a> |
<a href="orders.php">View Orders</a> |
<a href="adddish.php">Add Dish</a>

<form method="POST">

  <label>First Name:</label>
  <input type="text" name="first_name"><br><br>

  <label>Last Name:</label>
  <input type="text" name="last_name"><br><br>

  <label>Phone:</label>
  <input type="text" name="phone_number"><br><br>

  <h1>Menu</h1>
  <select name="MenuItems"> <!-- dropdown for menu items -->
    <?php foreach ($dishes as $d): ?> <!-- loop through each dish -->
    <option value="<?= $d['item_id'] ?>"><?= $d['dish_name'] ?> - $<?= $d['price'] ?> - <?= $d['category'] ?></option>
    <?php endforeach; ?> <!-- end loop -->
  </select><br><br>

  <label>Quantity:</label>
  <input type="number" name="quantity"><br><br>

  <button type="submit" name="add">Submit</button>

</form>