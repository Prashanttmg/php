<?php
/*echo "Prashant Ghole";
$a = 10;
$b = 20;
echo "Sum:" . ($a + $b);
$c = "PRASHANT GHOLE";
echo "$c";*/
$a=12;
var_dump(value: $a);
echo "<br>";
$b=45.80;
var_dump(value: $b);
echo "<br>";
$c="apple";
var_dump(value: $c);
echo "<br>";
$d=true;
var_dump(value: $d);
echo "<br>";
$e=[1,2,"Riya",true,23,45,44];
var_dump(value: $e);
echo "<br>";
 $s=30;
//0 references
function abc():void
{
    $s=7;
    echo "Value of s is: $s";
    echo "<br>";
}
abc();
echo $s;
?>