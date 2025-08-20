<!DOCTYPE html>
<html>
<head>
    <title >Calculator</title>
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <form method="post" style="text-align: center;">
        <h2>Calculator</h2>
        <input type="number" name="num1" placeholder="First number" required><br><br>
        <input type="number" name="num2" placeholder="Second number" required><br><br>
        <div style="display: flex; justify-content: center; gap: 10px;">
            <button type="submit" name="operation" value="add">+</button>
            <button type="submit" name="operation" value="subtract">−</button>
            <button type="submit" name="operation" value="multiply">×</button>
            <button type="submit" name="operation" value="divide">÷</button>
        </div><br>
        <input type="submit" value="Calculate"><br><br>

        <?php
        function add($a, $b) { return $a + $b; }
        function subtract($a, $b) { return $a - $b; }
        function multiply($a, $b) { return $a * $b; }
        function divide($a, $b) { return $b != 0 ? $a / $b : "Cannot divide by zero"; }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $num1 = isset($_POST["num1"]) ? $_POST["num1"] : null;
            $num2 = isset($_POST["num2"]) ? $_POST["num2"] : null;
            $op = isset($_POST["operation"]) ? $_POST["operation"] : null;
            $result = "";

            if ($num1 !== null && $num2 !== null && $op !== null) {
                switch ($op) {
                    case "add": $result = add($num1, $num2); break;
                    case "subtract": $result = subtract($num1, $num2); break;
                    case "multiply": $result = multiply($num1, $num2); break;
                    case "divide": $result = divide($num1, $num2); break;
                    default: $result = "Invalid operation";
                }
                echo "<strong>Result: $result</strong>";
            }
        }
        ?>
    </form>
</body>
</html>
