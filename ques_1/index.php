<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Example</title>
</head>
<body>
    <h2>Enter your details</h2>

    <form method="post" action="">
        <label>Name:</label>
        <input type="text" name="username" required>
        <br><br>
        <label>Age:</label>
        <input type="number" name="age" required>
        <br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    // Check if the form has been submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['username'];
        $age = $_POST['age'];
        echo "<h3>Hello, $name! You are $age years old.</h3>";
    }
    ?>
</body>
</html>
