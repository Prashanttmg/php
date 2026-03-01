<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <td>
                <?php
$s=5;
for($i=1;$i<=10;$i++)
    {
        echo "$s x $i = " . ($s*$i);
        echo "<br>";
    };

?>
            </td>
        </tr>
    </table>
</body>
</html><?php
