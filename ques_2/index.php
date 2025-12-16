<!-- 2. Design a form with two text boxes and operator selection (+, -, *, /). Perform the calculation using PHP and display the result on the same page. -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculation</title>
</head>
<body>

    <h1>Suraj's Calculator</h1>
    <h2>made using php</h2>
    <p>being executed on server</p>

    <form method="post" action="">
        <label for="">Enter first number:</label>
        <input type="number" name="num1" required>
        <br><br>

        <label for="">Enter second number:</label>
        <input type="number" name="num2" required>
        <br><br>

        <label for="">Select Operator</label>
        <select name="op" id="">
            <option value="+">Addition (+)</option>
            <option value="-">Subtraction (-)</option>
            <option value="*">Multiplication (*)</option>
            <option value="/">Division (/)</option>
        </select>
        <br><br>

        <input type="submit" value="Calculate">

    </form>

    <?php
    // check if the form is submitted 
    // calculate the operation
    // prints the result

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $op = $_POST['op'];

        $ans='';

        switch($op){
            case '+':
                $ans = $num1 + $num2;
                break;
                
            case '-':
                $ans = $num1 - $num2;
                break;
                
            case '*':
                $ans = $num1 * $num2;
                break;

            case '/':
                if($num2!=0){
                    $ans = $num1 / $num2;
                } else{
                    $ans = "Error! Division by zero.";
                }
                break;

            default:
                $ans = "Invalid Operator !" ;
                
        }

        echo "<h3>Result: $num1 $op $num2 = <b>$ans</b></h3>";


    }

    ?>

    
</body>
</html>