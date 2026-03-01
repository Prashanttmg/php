<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <fieldset>
            <legend>Registration</legend>
            <fieldset>
                <legend>Personal Info</legend>
                FirstName: <input type="text" name="fname" placeholder="First Name" required>
                LastName: <input type="text" name="lname" placeholder="Last Name" required>
                Age: <input type="number" name="age" required><br>
                Email: <input type="email" name="email" required>
                Phone: <select name="phone" id="phone">
                    <option>+977</option>
                    <option>+116</option>
                    <option>+911</option>
                </select>
                <input type="number" name="phone_number" required>
                Address: <select name="address" id="address">
                    <option>Kathmandu</option>
                    <option>Bhaktapur</option>
                    <option>Lalitpur</option>
                </select><br>
                Gender: <input type="radio" name="gender" value="male" checked>Male <input type="radio" name="gender" value="female">Female <input type="radio" name="gender" value="other">Other<br>
                <fieldset>
                    <legend>Credential</legend>
                    Username: <input type="text" name="username" required><br>
                    Password: <input type="password" name="password" required><br>
                </fieldset>
                <fieldset>
                    <legend>Interest</legend>
                    Hobby: <input type="checkbox" value="cricket" name="hobby">cricket <input type="checkbox" value="Music" name="hobby">Music <input type="checkbox" value="Basketball" name="hobby">Basketball<br>
                    Faculty: <input type="checkbox" value="IT" name="faculty">IT <input type="checkbox" value="BCA" name="faculty">BCA <input type="checkbox" value="Engineering" name="faculty">Engineering <br>
                </fieldset>
                College: <select name="college" id="college">
                    <option>D.A.V. College</option>
                    <option>St. Xavier's College</option>
                    <option>Kathford College</option>
                </select><br>
                Photo: <input type="file" name="photo"><br>
                Document: <input type="file" name="document"><br>
                Message: <textarea name="message" id="message" cols="30" rows="10" placeholder="Type your message here..."></textarea><br>
                <input type="submit" value="Submit">
                <input type="reset" value="Reset">
                <input type="button" value="ok">
            </fieldset>
        </fieldset>
        <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $fname = $_POST['fname'];
            $lname = $_POST['lname'];
            $age = $_POST['age'];
            $email = $_POST['email'];
            $phone_code = $_POST['phone'];
            $phone_number = $_POST['phone_number'];
            $address = $_POST['address'];
            $gender = $_POST['gender'];
            $username = $_POST['username'];
            $hobby = $_POST['hobby'];
            $faculty = $_POST['faculty'];
            $message = $_POST['message'];

            echo "<h2>Personal Information:</h2>";
            echo "First Name: " . htmlspecialchars($fname) . "<br>";
            echo "Last Name: " . htmlspecialchars($lname) . "<br>";
            echo "Age: " . htmlspecialchars($age) . "<br>";
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Phone: " . htmlspecialchars($phone_code) . htmlspecialchars($phone_number) . "<br>";
            echo "Address: " . htmlspecialchars($address) . "<br>";
            echo "Gender: " . htmlspecialchars($gender) . "<br>";
            echo "Credential Username: " . htmlspecialchars($username) . "<br>";
            echo "Interest <br>";
            echo "Hobby: " . htmlspecialchars($hobby) . "<br>";
            echo "Faculty: " . htmlspecialchars($faculty) . "<br>";
            echo "Message: " . nl2br(htmlspecialchars($message)) . "<br>";
        };
        ?>
    </form>
</body>
</html>