<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Interactive Marksheet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #dedede;
        }

        .pass {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Enter Subject Marks</h2>
    <form method="POST" action="">
        <label>Student Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Roll No:</label>
        <input type="number" name="roll" min="1" required><br><br>

        <label>Web Tech:</label>
        <input type="number" name="web" min="0" max="100" required><br><br>

        <label>DBMS:</label>
        <input type="number" name="dbms" min="0" max="100" required><br><br>

        <label>DSA:</label>
        <input type="number" name="dsa" min="0" max="100" required><br><br>

        <input type="submit" name="generate" value="Generate Marksheet">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['generate'])) {
        $name = trim($_POST['name'] ?? "");
        $roll = trim($_POST['roll'] ?? "");

        $marks = [
            "Web Tech" => (int) ($_POST['web'] ?? 0),
            "DBMS" => (int) ($_POST['dbms'] ?? 0),
            "DSA" => (int) ($_POST['dsa'] ?? 0),
        ];

        $total = array_sum($marks);
        $fullMarksTotal = count($marks) * 100;
        $percentage = count($marks) > 0 ? ($total / $fullMarksTotal) * 100 : 0;

        $isPass = true;
        foreach ($marks as $subject => $mark) {
            if ($mark < 40) {
                $isPass = false;
                break;
            }
        }

        $status = $isPass ? "Pass" : "Fail";
        $statusClass = $isPass ? "pass" : "fail";

        echo "<h3>Academic Mark Sheet</h3>";
        echo "<p><strong>Student:</strong> " . htmlspecialchars($name) . " | <strong>Roll no:</strong> " . htmlspecialchars($roll) . "</p>";
        echo "<table>";
        echo "<tr><th>Subject</th><th>Full Marks</th><th>Pass Marks</th><th>Obtained Marks</th></tr>";

        foreach ($marks as $sub => $score) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($sub) . "</td>";
            echo "<td>100</td>";
            echo "<td>40</td>";
            echo "<td>" . htmlspecialchars((string) $score) . "</td>";
            echo "</tr>";
        }

        echo "<tr><th colspan='3'>Total Marks</th><td><strong>" . htmlspecialchars((string) $total) . " / " . htmlspecialchars((string) $fullMarksTotal) . "</strong></td></tr>";
        echo "<tr><th colspan='3'>Percentage</th><td>" . htmlspecialchars(number_format($percentage, 2)) . "%</td></tr>";
        echo "<tr><th colspan='3'>Result</th><td class='" . htmlspecialchars($statusClass) . "'>" . htmlspecialchars($status) . "</td></tr>";
        echo "</table>";
    }
    ?>
</body>

</html>
