<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Simple Interest Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        form input {
            padding: 6px;
            margin-top: 4px;
        }

        .result-box {
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #ccc;
            background: #f9f9f9;
            width: 360px;
        }
    </style>
</head>

<body>
    <h2>Simple Interest Calculator</h2>
    <form method="post" action="">
        <label>Principal Amount (P):</label><br>
        <input type="number" step="any" name="principal" required><br><br>

        <label>Time Period in Years (T):</label><br>
        <input type="number" step="any" name="time" required><br><br>

        <label>Annual Rate of Interest in % (R):</label><br>
        <input type="number" step="any" name="rate" required><br><br>

        <input type="submit" name="calculate_interest" value="Calculate Interest">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['calculate_interest'])) {
        $p = filter_input(INPUT_POST, 'principal', FILTER_VALIDATE_FLOAT);
        $t = filter_input(INPUT_POST, 'time', FILTER_VALIDATE_FLOAT);
        $r = filter_input(INPUT_POST, 'rate', FILTER_VALIDATE_FLOAT);

        if ($p !== false && $p !== null && $t !== false && $t !== null && $r !== false && $r !== null && $p > 0 && $t > 0 && $r > 0) {
            $interest = ($p * $t * $r) / 100;
            $totalAmount = $p + $interest;

            echo "<div class='result-box'>";
            echo "<h3>Calculation Result</h3>";
            echo "Principal: NPR " . htmlspecialchars(number_format($p, 2)) . "<br>";
            echo "Time: " . htmlspecialchars((string) $t) . " years<br>";
            echo "Rate: " . htmlspecialchars((string) $r) . "%<br>";
            echo "<strong>Simple Interest: NPR " . htmlspecialchars(number_format($interest, 2)) . "</strong><br>";
            echo "<strong>Total Payable Amount: NPR " . htmlspecialchars(number_format($totalAmount, 2)) . "</strong>";
            echo "</div>";
        } else {
            echo "<p style='color:red;'>Please enter valid positive numbers.</p>";
        }
    }
    ?>
</body>

</html>
