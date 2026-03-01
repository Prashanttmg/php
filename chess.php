<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>CHESS BOARD</h2>
    <table border="1" cellspacing="0" cellpadding="0">
        <?php
        for($r=1;$r<=8;$r++){
            echo "<tr>";
            for($c=1;$c<=8;$c++){
                $total=$r+$c;
                if($total%2==0){
                    echo "<td style='width:50px;height:50px;background-color:chocolate'></td>";
                }
                else{
                    echo "<td style='width:50px;height:50px;background-color:beige'></td>";
                }
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>