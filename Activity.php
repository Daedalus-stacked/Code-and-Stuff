<!DOCTYPE html>
<html>
    <head>
        <title>Area of a Circle</title>
</head>
<body>
    <h2>Area of a Circle</h2>

<form method= "post">
    Enter Radiis: <input type="number" name="radius" step="0.01" required>
    <input type="submit" value="OK">
</form>

<?php
if (isset($_POST['radius'])) {
    $radius = $_POST['radius'];
    $area = pi() * $radius * $radius;
    echo "Area is: " . round($area, 2);
}
?>

</body>
</html>