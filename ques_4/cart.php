<?php
session_start();

// Step 1: Handle remove or clear actions
if (isset($_GET['remove'])) {
    $item = $_GET['remove'];
    unset($_SESSION['cart'][$item]);
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart - Page 2</title>
</head>
<body>
    <h2>Your Shopping Cart</h2>

    <?php
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        echo "<table border='1' cellpadding='10'>
                <tr><th>Item</th><th>Quantity</th><th>Action</th></tr>";

        foreach ($_SESSION['cart'] as $item => $qty) {
            echo "<tr>
                    <td>$item</td>
                    <td>$qty</td>
                    <td><a href='?remove=$item'>Remove</a></td>
                  </tr>";
        }

        echo "</table>";
        echo "<br><a href='?clear=1'>Clear Cart</a>";
    } else {
        echo "<p>Your cart is empty.</p>";
    }
    ?>

    <br><br>
    <a href="index.php">⬅ Back to Shopping</a>
</body>
</html>
