<?php
// Initialize variables
$name = $email = $age = "";
$error = "";
$output = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);

    // Validate fields
    if (empty($name) || empty($email) || empty($age)) {
        $error = "All fields are required!";
    } else {
        // Optional: further validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address!";
        } elseif (!is_numeric($age) || $age <= 0) {
            $error = "Please enter a valid positive age!";
        } else {
            // If all validations pass
            $output = "
                <h3>Submitted Data:</h3>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Age:</strong> $age</p>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Validation Example</title>
</head>
<body>
    <h2>Enter Your Details</h2>

    <form method="POST" action="">
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>
        Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>
        Age: <input type="number" name="age" value="<?php echo htmlspecialchars($age); ?>"><br><br>
        <input type="submit" value="Submit">
    </form>

    <!-- Show error or output -->
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($output): ?>
        <div style="margin-top:20px; border:1px solid #ccc; padding:10px;">
            <?php echo $output; ?>
        </div>
    <?php endif; ?>
</body>
</html>
