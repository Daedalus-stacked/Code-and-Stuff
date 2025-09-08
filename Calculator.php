<!DOCTYPE html>
<html lang="en">
<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<head>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/1828/1828884.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</title>
    <style>
        /* Form fade-in */
        .form-fade-in {
            animation: fadeInForm 1s;
        }
        @keyframes fadeInForm {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Button hover scale */
        input[type="submit"] {
            transition: background 0.2s, transform 0.2s;
        }
        input[type="submit"]:hover {
            background: #388e3c;
            transform: scale(1.07);
        }
        input[type="submit"][name="clear"]:hover {
            background: #d32f2f;
        }
        /* Input focus shadow */
        input[type="text"]:focus {
            outline: none;
            box-shadow: 0 0 0 2px #4CAF50;
            border-color: #4CAF50;
            transition: box-shadow 0.2s, border-color 0.2s;
        }
        /* Result box slide-in */
        .result-box.fade-in {
            animation: slideInResult 0.7s;
        }
        @keyframes slideInResult {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        /* Error box shake */
        .error-box.fade-in {
            animation: shakeError 0.5s;
        }
        @keyframes shakeError {
            0% { transform: translateX(0); }
            20% { transform: translateX(-8px); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-8px); }
            80% { transform: translateX(8px); }
            100% { transform: translateX(0); }
        }
        .fade-in {
            animation: fadeIn 0.7s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        h1 {
            color: #4CAF50;
            margin-top: 40px;
            margin-bottom: 20px;
        }
        form {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 320px;
        }
        label {
            font-weight: 500;
            color: #333;
        }
        input[type="text"] {
            padding: 8px 12px;
            border: 1px solid #bdbdbd;
            border-radius: 6px;
            font-size: 1em;
            margin-bottom: 8px;
        }
        select {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #bdbdbd;
            font-size: 1em;
        }
        input[type="submit"] {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            background: #4CAF50;
            color: #fff;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            margin-right: 8px;
            transition: background 0.2s;
        }
        input[type="submit"][name="clear"] {
            background: #f44336;
        }
        input[type="submit"]:hover {
            background: #388e3c;
        }
        input[type="submit"][name="clear"]:hover {
            background: #d32f2f;
        }
        .result-box {
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #4CAF50;
            background: #f9fff9;
            color: #333;
            font-size: 1.2em;
            border-radius: 8px;
            width: fit-content;
        }
        .error-box {
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #f44336;
            background: #fff9f9;
            color: #d32f2f;
            font-size: 1.1em;
            border-radius: 8px;
            width: fit-content;
        }
    </style>
</head>
<body>
<h1>Simple PHP Calculator</h1>
<form action="" method="post" class="form-fade-in" id="calcForm">
    <div class="float-label">
        <input type="text" name="num1" id="num1" value="<?php if(isset($_POST['num1'])) echo htmlspecialchars($_POST['num1']); ?>" required placeholder=" " title="Type the first number here">
        <span>Enter a number</span>
    </div>
    <div class="float-label">
        <input type="text" name="num2" id="num2" value="<?php if(isset($_POST['num2'])) echo htmlspecialchars($_POST['num2']); ?>" required placeholder=" " title="Type the second number here">
        <span>Enter a number</span>
    </div>
    <br><br>
    <label for="menu">Select from the Menu</label>
    <select name="menu" id="menu" title="Choose the operation">
        <option value="Addition" <?php if(isset($_POST['menu']) && $_POST['menu'] == 'Addition') echo 'selected'; ?>>Add (+)</option>
        <option value="Multiplication" <?php if(isset($_POST['menu']) && $_POST['menu'] == 'Multiplication') echo 'selected'; ?>>Multiply (×)</option>
        <option value="Division" <?php if(isset($_POST['menu']) && $_POST['menu'] == 'Division') echo 'selected'; ?>>Divide (/)</option>
        <option value="Subtraction" <?php if(isset($_POST['menu']) && $_POST['menu'] == 'Subtraction') echo 'selected'; ?>>Subtract (-)</option>
    </select>
    <div style="display:flex;gap:8px;">
        <button type="submit" name="submit" class="ripple" value="Calculate Result" title="Click to calculate">Calculate Result</button>
        <button type="submit" name="clear" class="ripple" value="Clear Form" title="Click to clear all fields">Clear Form</button>
    </div>
</form>

<?php
if (isset($_POST['clear'])) {
    $_POST = array();
} elseif (isset($_POST['submit'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $menu = $_POST['menu'];
    $result = "";
    $error = "";
    $symbol = '';

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Please enter valid numbers.";
    } elseif ($menu === 'Division' && $num2 == 0) {
        $error = "Division by zero is not allowed.";
    }

    if ($error) {
        echo '<div class="error-box fade-in">' . htmlspecialchars($error) . '</div>';
    } else {
        if ($menu === 'Addition') {
            $result = $num1 + $num2;
            $symbol = '+';
        } elseif ($menu === 'Subtraction') {
            $result = $num1 - $num2;
            $symbol = '-';
        } elseif ($menu === 'Multiplication') {
            $result = $num1 * $num2;
            $symbol = '×';
        } elseif ($menu === 'Division') {
            $result = $num1 / $num2;
            $symbol = '/';
        }
        echo '<div class="result-box fade-in">' . htmlspecialchars($num1) . ' ' . $symbol . ' ' . htmlspecialchars($num2) . ' = <span class="result-number" id="resultNum">' . $result . '</span></div>';
        echo '<script>if(document.getElementById("resultNum")){animateCountUp(document.getElementById("resultNum"), ' . $result . ');}</script>';
    }
}
?>
<script>
// Auto-focus on first input
window.onload = function() {
    document.getElementById('num1').focus();
};
// Keyboard support: Enter submits form
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('form').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            this.submit();
        }
    });
    // Button ripple effect
    document.querySelectorAll('.ripple').forEach(function(btn){
        btn.addEventListener('click', function(e){
            var circle = document.createElement('span');
            circle.className = 'ripple-effect';
            var rect = btn.getBoundingClientRect();
            circle.style.left = (e.clientX - rect.left) + 'px';
            circle.style.top = (e.clientY - rect.top) + 'px';
            btn.appendChild(circle);
            setTimeout(function(){ circle.remove(); }, 600);
        });
    });
    // Form pulse on submit
    document.getElementById('calcForm').addEventListener('submit', function(){
        this.classList.add('form-pulse');
        setTimeout(()=>this.classList.remove('form-pulse'), 500);
    });
});
// Result count-up animation
function animateCountUp(element, endValue) {
    let start = 0;
    endValue = Number(endValue);
    let duration = 700;
    let startTime = null;
    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        let progress = Math.min((timestamp - startTime) / duration, 1);
        let value = Math.floor(progress * (endValue - start) + start);
        element.textContent = value;
        if (progress < 1) {
            requestAnimationFrame(step);
        } else {
            element.textContent = endValue;
        }
    }
    requestAnimationFrame(step);
}
</script>