<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Family information</h1>
    <?php
    $family=array(
        array("Name"=>"Prakash Ghole","Age"=>58,"Gender"=>"Male","Qualification"=>"12th Grade"),
        array("Name"=>"Sharmila Ghole","Age"=>45,"Gender"=>"Female","Qualification"=>"12th Grade"),
        array("Name"=>"Prashant Ghole","Age"=>20,"Gender"=>"Male","Qualification"=>"BCA"),
        array("Name"=>"Prajit lama","Age"=>35,"Gender"=>"Male","Qualification"=>"12th Grade"),
        array("Name"=>"Priyanka lama","Age"=>30,"Gender"=>"Female","Qualification"=>"BHM")       
    );
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>Name</th><th>Age</th><th>Gender</th><th>Qualification</th></tr>";
    foreach($family as $member){
        echo "<tr>";
        echo "<td>".$member['Name']."</td>";
        echo "<td>".$member['Age']."</td>";
        echo "<td>".$member['Gender']."</td>";
        echo "<td>".$member['Qualification']."</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>
</body>
</html>