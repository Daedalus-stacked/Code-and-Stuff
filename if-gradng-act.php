<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" contents=width-device, initial-scale=1.0>
    <title>Grading Activity</title>
</head>
<body>
    <form method="post" action="">
        <label for="grade">Enter Student Grade:</label>
        <input type="number" name="grade" min="0" max="100" placeholder="Enter grade..." required>
        <input type="submit" value="Submit">
    </form>
    <?php
    if (isset($_POST['grade'])) {
        $grade = $_POST['grade'];
        if ($grade >= 90 && $grade <= 100) {
            $remark = "Excellent";
        } elseif ($grade >= 85 && $grade <= 89) {
            $remark = "Good";
        } elseif ($grade >= 80 && $grade <= 84) {
            $remark = "Fair";
        } elseif ($grade >= 75 && $grade <= 79) {
            $remark = "Poor";
        } elseif ($grade >= 60 && $grade <= 74) {
            $remark = "Fail";
        } else {
            $remark = "Invalid grade.";
        }
        echo "<h3>Remark: $remark</h3>";
    }
    ?>
</body>
</html>