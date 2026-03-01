<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        Please input your name: <br>
        <input type="text" name="User"><input type="submit" value="Submit" required><br>
        <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $name = $_POST['User'];
            echo "Welcome " . htmlspecialchars($name);
        };
        ?>
    </form>
</body>
</html>