<?php
$result = "";
$error = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_str = trim($_POST["input_str"]);

    if (empty($input_str)) {
        $error = "Please enter a string!";
    } else {
        // Count vowels
        $vowel_count = preg_match_all("/[aeiouAEIOU]/", $input_str);

        // Convert to uppercase
        $uppercase_str = strtoupper($input_str);

        // Reverse the string
        $reversed_str = strrev($input_str);

        // Display results
        $result = "
            <h3>Results:</h3>
            <p><strong>Original String:</strong> $input_str</p>
            <p><strong>Vowel Count:</strong> $vowel_count</p>
            <p><strong>Uppercase:</strong> $uppercase_str</p>
            <p><strong>Reversed:</strong> $reversed_str</p>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>String Operations</title>
</head>
<body>
    <h2>String Operations using PHP</h2>

    <form method="POST" action="">
        Enter a string: 
        <input type="text" name="input_str" value="<?php if(isset($_POST['input_str'])) echo htmlspecialchars($_POST['input_str']); ?>">
        <input type="submit" value="Submit">
    </form>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($result): ?>
        <div style="margin-top:20px; border:1px solid #ccc; padding:10px;">
            <?php echo $result; ?>
        </div>
    <?php endif; ?>
</body>
</html>
