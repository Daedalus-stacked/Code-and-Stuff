<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greatest Act</title>
</head>
<body>
    <h1>Find the Greatest Number</h1>
        <form action="" method="Post">
            <label for="num1">Enter first number:</label>
            <input type="text" name="num1" placeholder="Enter first number..." required><br>
            <label for="num2">Enter second number:</label>
            <input type="text" name="num2" placeholder="Enter second number..." required><br>
            <label for="num3">Enter third number:</label>
            <input type="text" name="num3" placeholder="Enter third number..." required><br>
            <input type="submit" value="Submit">
        </form>
<?php
    if(isset($_POST['num1'], $_POST['num2'], $_POST['num3'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $num3 = $_POST['num3'];
        $greatest = $num1;
        if($num2 > $greatest) {
            $greatest = $num2;
        }
        if($num3 > $greatest) {
            $greatest = $num3;
        }
        echo "<h2>The greatest number is: $greatest</h2>";
    }
?>
</body>
</html>