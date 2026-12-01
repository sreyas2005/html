

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

    <h2>Student Details Form</h2>

    <form method="post">
        Name:
        <input type="text" name="name" required>
        <br><br>

        Email ID:
        <input type="email" name="email" required>
        <br><br>

        Address:
        <textarea name="address" rows="5" cols="25" required></textarea>
        <br><br>

        Gender:
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        DOB:
        <input type="date" name="dob" required>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    if (isset($_POST['submit']))
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];

        echo "<h3>Student Details</h3>";
        echo "Name: $name<br>";
        echo "Email ID: $email<br>";
        echo "Address: $address<br>";
        echo "Gender: $gender<br>";
        echo "DOB: $dob<br>";
    }
    ?>

</body>
</html>
