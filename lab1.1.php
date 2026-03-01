<?php
/*
$a=10;
$b=5;
echo "Sum: " . ($a + $b);
echo "<br>";
echo "Difference: " . ($a - $b);
echo "<br>";
echo "Product: " . ($a * $b);
echo "<br>";
echo "Quotient: " . ($a / $b);
echo "<br>";
echo "modulus: " . ($a % $b);
echo "<br>";
echo ++$a; //11
echo "<br>";
echo "exponentiation: " . ($a ** $b);
echo "<br>";

//assignment operators
$a=$b;
echo $a;
echo "<br>";
//comparision operators
$a=10;
$b=20;
if($a>$b)
    {
        echo "hye";
    }
    else{
        echo "bye";
    }
    echo "<br>";
    */
$s=45;
if($s%2==0)
    {
        echo "Even";
    }
    else{
        echo "Odd";
    };

    $marks = 58;
    if($marks >= 90 && $marks <= 100){
        echo "Grade: A";
    }
    elseif($marks >= 80 && $marks < 90){
        echo "Grade: B+";
    }
    elseif($marks >= 70 && $marks < 80){
        echo "Grade: B";
    }
    elseif($marks >= 60 && $marks < 70){
        echo "Grade: C+";
    }
    elseif($marks >= 50 && $marks < 60){
        echo "Grade: C";
    }
    else
        {
            echo "fail";
        };

?>