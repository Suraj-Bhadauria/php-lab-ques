<?php
session_start();

$message = ""; // To show error messages if login fails

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Static credentials
    $valid_username = "admin";
    $valid_password = "1234";

    if ($username === $valid_username && $password === $valid_password) {
        // Store session data
        $_SESSION['username'] = $username;

        // Redirect to welcome page
        header("Location: welcome.php");
        exit();
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>
    <h2>Login Page</h2>
    <form method="POST" action="">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>

    <?php if ($message): ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>
