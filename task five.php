<!DOCTYPE html>
<html>
<head>
<title>Arithmetic Operations</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        padding: 30px;
    }
    .box {
        background: #fff;
        border: 2px solid #ccc;
        border-radius: 10px;
        padding: 20px;
        width: 300px;
        margin: 0 auto;
        box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
    }
    p {
        font-size: 16px;
        color: #555;
        line-height: 1.6;
    }
</style>
</head>
<body>
<div class="box">
<h2>Arithmetic Operations</h2>

<?php
// Declare variables
$num1 = 12;
$num2 = 3;

// Perform arithmetic operations
$diff = $num1 - $num2;        // Subtraction
$product = $num1 * $num2;     // Multiplication
$sum = $num1 + $num2;         // Addition
$remainder = $num1 % $num2;   // Modulus
$quotient = $num1 / $num2;    // Division

// Display results
echo "<p>num1 = $num1<br>";
echo "num2 = $num2<br><br>";

echo "Subtraction: $num1 - $num2 = $diff<br>";
echo "Multiplication: $num1 * $num2 = $product<br>";
echo "Addition: $num1 + $num2 = $sum<br>";
echo "Modulus: $num1 % $num2 = $remainder<br>";
echo "Division: $num1 / $num2 = $quotient</p>";
?>
</div>
</body>
</html>
