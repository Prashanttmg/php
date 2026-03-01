<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H1>Login Portal</H1>
    <form action="" method="post" enctype="multipart/form-data">
        Name:
        <input type="text" name="name" id="">
        <br>
        Password:
        <input type="password" name="password" id="">
        <br>
        Email:
        <input type="email" name="email" id="">
        <br>
        DOB:
        <input type="date" name="dob" id="">
        <br>
        Age:
        <input type="number" name="age" id="">
        <br>
        Address:
        <select name="address" id="">
            <option value="ktm">Kathmandu</option>
            <option value="lalitpur">Lalitpur</option>
            <option value="bhaktapur">Bhaktapur</option>
        </select><br>
        Gender:
        <input type="radio" name="gender" value="male" id="male">
        <label for="male">Male</label>
        <input type="radio" name="gender" value="female" id="female">
        <label for="female">Female</label>
        <br>
        <input type="file" name="pic" id=""><br>
        <input type="file" name="cv" id=""><br>
        <input type="submit" value="submit" name="submit">
    </form>
    <?php
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $password=$_POST['password'];
        $email=$_POST['email'];
        $dob=$_POST['dob'];
        $age=$_POST['age'];
        $address=$_POST['address'];
        $gender=$_POST['gender'];
        $pic=$_FILES['pic']['name'];
        $temp=$_FILES['pic']['tmp_name'];
        $folder="pic/".$pic;
        move_uploaded_file(from: $temp,to: $folder);
        $cv=$_FILES['pic']['name'];
        $temp_cv=$_FILES['pic']['tmp_name'];
        $folder_cv="pic/".$cv;
        move_uploaded_file(from: $temp_cv,to: $folder_cv);
        echo "Hello $name";
        echo "<br>";
        echo "Your password is $password";
        echo "<br>";
        echo "Your email is $email";
        echo "<br>";
        echo "Your DOB is $dob";      
        echo "<br>";
        echo "Your age is $age";
        echo "<br>";
        echo "Your address is $address";
        echo "<br>";
        echo "Your gender is $gender";
        echo "<br>";        
       
    }
    ?>
    <img src="<?php echo $folder;?>" alt="" width="200px" height="200px">
    <a href="<?php echo $folder_cv;?>">View CV</a>
</body>
</html>