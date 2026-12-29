<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Nepal Income Tax Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        form input,
        form select {
            padding: 6px;
            margin-top: 4px;
        }

        .breakdown {
            margin-top: 20px;
            padding: 14px;
            border: 1px solid #ccc;
            background: #f9f9f9;
            width: 420px;
        }
    </style>
</head>

<body>
    <h2>Nepal Government Income Tax Processor (FY 2083/84)</h2>
    <form method="post" action="">
        <label>Annual Taxable Income (NPR):</label><br>
        <input type="number" step="any" name="income" required><br><br>

        <label>Taxpayer Gender:</label><br>
        <select name="gender">
            <option value="male">Male</option>
            <option value="female">Female (10% Rebate)</option>
        </select><br><br>

        <input type="submit" name="calculate_tax" value="Calculate Income Tax">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['calculate_tax'])) {
        $income = filter_input(INPUT_POST, 'income', FILTER_VALIDATE_FLOAT);
        $gender = $_POST['gender'] ?? 'male';
        $allowedGenders = ['male', 'female'];

        if ($income === false || $income === null || $income <= 0 || !in_array($gender, $allowedGenders, true)) {
            echo "<p style='color:red;'>Please enter a valid positive income amount.</p>";
        } else {
            $rem = $income;
            $tax = 0.0;

            // Slab 1: 1% on first NPR 1,000,000
            if ($rem > 0) {
                $taxableInSlab = min($rem, 1000000);
                $tax += $taxableInSlab * 0.01;
                $rem -= $taxableInSlab;
            }

            // Slab 2: 10% on next NPR 500,000
            if ($rem > 0) {
                $taxableInSlab = min($rem, 500000);
                $tax += $taxableInSlab * 0.10;
                $rem -= $taxableInSlab;
            }

            // Slab 3: 20% on next NPR 1,000,000
            if ($rem > 0) {
                $taxableInSlab = min($rem, 1000000);
                $tax += $taxableInSlab * 0.20;
                $rem -= $taxableInSlab;
            }

            // Slab 4: 27% on next NPR 1,500,000 (aligning with the 4,000,000 threshold notes)
            if ($rem > 0) {
                $taxableInSlab = min($rem, 1500000);
                $tax += $taxableInSlab * 0.27;
                $rem -= $taxableInSlab;
            }

            // Slab 5: 29% on remaining balance above NPR 4,000,000
            if ($rem > 0) {
                $tax += $rem * 0.29;
            }

            $grossTax = $tax;
            if ($gender === "female") {
                $tax *= 0.90;
            }

            echo "<div class='breakdown'>";
            echo "<h3>Tax Breakdown</h3>";
            echo "Gross Annual Income: NPR " . htmlspecialchars(number_format($income, 2)) . "<br>";
            echo "Gender Category: " . htmlspecialchars(ucfirst($gender)) . "<br>";
            echo "Tax Before Rebate: NPR " . htmlspecialchars(number_format($grossTax, 2)) . "<br>";
            echo "<strong>Net Tax Obligation: NPR " . htmlspecialchars(number_format($tax, 2)) . "</strong>";
            echo "</div>";
        }
    }
    ?>
</body>

</html>
