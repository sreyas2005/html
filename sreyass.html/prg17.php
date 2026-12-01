<html>
<head>
<title>Book Information</title>
</head>
<body>
<h2>Book Information</h2>

<form method="post">
Book Number : <input type="number" name="bookno" required><br><br>
Title : <input type="text" name="title" required><br><br>
Edition : <input type="text" name="edition" required><br><br>
Publisher : <input type="text" name="publisher" required><br><br>
<input type="submit" name="submit" value="SAVE">
</form>

<?php
$con = mysqli_connect("localhost", "root", "", "library");

if (isset($_POST['submit']))
{
    $bookno = $_POST['bookno'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO bookdetails VALUES('$bookno','$title','$edition','$publisher')";
    mysqli_query($con, $sql);
    echo "Book Details Saved Successfully <br><br>";
}

$result = mysqli_query($con, "SELECT * FROM bookdetails");
echo "<table border='1'>";
echo "<tr><th>Book No</th><th>Title</th><th>Edition</th><th>Publisher</th></tr>";

while ($row = mysqli_fetch_array($result))
{
    echo "<tr><td>" . $row['bookno'] . "</td>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['edition'] . "</td>";
    echo "<td>" . $row['publisher'] . "</td></tr>";
}
echo "</table>";
?>

</body>
</html>