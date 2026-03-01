<?php
$a=1234;
$count=0;
while($a!=0)
    {
        $a=(int)($a/10);
        $count++;
    }
    echo $count;
    $num=12345;
    $sum=0;
    while($num!=0)
    {
        $rem=$num%10;
        $sum=$sum+$rem;
        $num=(int)($num/10);
    }
    echo $sum;
?>