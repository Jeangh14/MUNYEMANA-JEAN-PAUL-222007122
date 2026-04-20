<?php
include 'db.php';

$selectedItem = isset($_GET['item']) ? ucfirst($_GET['item']) : '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $menu = $_POST['menu'];
    $address = $_POST['address'];
    $date = $_POST['date'];
    
    $conn->query("INSERT INTO orders(name,email,phone,menu,address,date)
    VALUES('$name','$email','$phone','$menu','$address','$date')");
    echo "<h2 style='color:green; text-align:center;'>Order Successful! Thank you for your order.</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Back to Home</a></p>";
} else {
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Place Your Order</h2>

<form action="order.php" method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>
<select name="menu" required>
<option value="">Select Item</option>
<option value="Beef" <?php if($selectedItem == 'Beef') echo 'selected'; ?>>Beef</option>
<option value="Brochette" <?php if($selectedItem == 'Brochette') echo 'selected'; ?>>Brochette</option>
<option value="Chicken" <?php if($selectedItem == 'Chicken') echo 'selected'; ?>>Chicken</option>
<option value="Drinks" <?php if($selectedItem == 'Drinks') echo 'selected'; ?>>Drinks</option>
<option value="Fish" <?php if($selectedItem == 'Fish') echo 'selected'; ?>>Fish</option>
<option value="Omulete" <?php if($selectedItem == 'Omulete') echo 'selected'; ?>>Omulete</option>
<option value="Rabbit" <?php if($selectedItem == 'Rabbite') echo 'selected'; ?>>Rabbit</option>
<option value="Rice" <?php if($selectedItem == 'Rice') echo 'selected'; ?>>Rice</option>
</select>
<input type="text" name="address" placeholder="Address" required>
<input type="date" name="date" required>
<button type="submit">Place Order</button>
</form>

</body>
</html>
<?php
}
?>