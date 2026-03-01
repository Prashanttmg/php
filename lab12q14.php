<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        Please input two Numbers: <br>
        <input type="number" name="num1" required><br>
        <input type="number" name="num2" required><br>
        <input type="submit" value="Submit Numbers">
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        echo "Sum: " . ($num1 + $num2);
        echo "<br>";
        echo "Difference: " . ($num1 - $num2);
        echo "<br>";
        echo "Product: " . ($num1 * $num2);
        echo "<br>";
        if($num2 != 0){
            echo "Quotient: " . ($num1 / $num2);
        } else {
            echo "Cannot divide by zero";
        }
        echo "<br>";
        echo "Remainder: " . ($num1 % $num2);
        echo "<br>";
        echo "Power: " . pow($num1, $num2);
    }
    ?>
</body>
</html>