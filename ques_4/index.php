<?php
session_start();

// Step 1: Define some sample items
$items = array(
    "Apple" => 30,
    "Banana" => 10,
    "Mango" => 50,
    "Orange" => 20
);

// Step 2: Handle "Add to Cart" action
if (isset($_GET['item'])) {
    $item = $_GET['item'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    // Add or increase quantity
    if (isset($_SESSION['cart'][$item])) {
        $_SESSION['cart'][$item]++;
    } else {
        $_SESSION['cart'][$item] = 1;
    }
    echo "<p style='color:green;'>$item added to cart!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart - Page 1</title>
</head>
<body>
    <h2>Available Items</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Item Name</th>
            <th>Price (₹)</th>
            <th>Action</th>
        </tr>

        <?php
        foreach ($items as $name => $price) {
            echo "<tr>
                    <td>$name</td>
                    <td>$price</td>
                    <td><a href='?item=$name'>Add to Cart</a></td>
                  </tr>";
        }
        ?>
    </table>

    <br>
    <a href="cart.php">Go to Cart 🛒</a>
</body>
</html>
