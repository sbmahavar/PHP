<!DOCTYPE html>
<html>
<head>
    <title>Pro 28</title>
</head>
<body>

    <form action="php_file.php" method="post">
        Name : <input type="text" name="sname"><br><br>
        Age : <input type="text" name="sage"><br><br>
        <input type="submit" value="Submit">
    </form>

</body>
</html>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    $name = $_POST['sname'];
    $age = $_POST['sage'];

    echo "Welcome " . $name . ". Your age is " . $age;
}
?>
