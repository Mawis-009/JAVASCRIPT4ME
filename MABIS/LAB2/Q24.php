<?php
$students = [
    ["name" => "Rajesh", "roll" => 25, "web_tech" => 56, "dbms" => 89, "economics" => 57, "dsa" => 65, "account" => 70],
    ["name" => "Hari", "roll" => 5, "web_tech" => 56, "dbms" => 45, "economics" => 60, "dsa" => 50, "account" => 55],
    ["name" => "Shayam", "roll" => 6, "web_tech" => 87, "dbms" => 28, "economics" => 49, "dsa" => 42, "account" => 48]
];

function calculateTotal(array $s): int
{
    return (int) (
        ($s['web_tech'] ?? 0) +
        ($s['dbms'] ?? 0) +
        ($s['economics'] ?? 0) +
        ($s['dsa'] ?? 0) +
        ($s['account'] ?? 0)
    );
}

function getResultStatus(array $s): string
{
    $passMark = 40;
    $subjects = ['web_tech', 'dbms', 'economics', 'dsa', 'account'];
    foreach ($subjects as $subject) {
        if (($s[$subject] ?? 0) < $passMark) {
            return "fail";
        }
    }
    return "pass";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Mark Sheet</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 24px;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .pass-row {
            background-color: #55efc4;
            color: #000000;
        }

        .fail-row {
            background-color: #ff3838;
            color: #ffffff;
        }

        .alt-table tr:nth-child(odd) {
            background-color: #333333;
            color: #ffffff;
        }

        .alt-table tr:nth-child(even) {
            background-color: #acacac;
            color: #000000;
        }

        .alt-pass {
            background-color: #55efc4;
            color: #000000;
        }

        .alt-fail {
            background-color: #ff3838;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <h2>Mark Ledger</h2>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Name</th>
                <th>Roll</th>
                <th>Web Tech</th>
                <th>DBMS</th>
                <th>Economics</th>
                <th>Total</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sn = 1;
            foreach ($students as $s):
                $total = calculateTotal($s);
                $result = getResultStatus($s);
                $rowClass = ($result === "pass") ? "pass-row" : "fail-row";
                ?>
                <tr class="<?php echo htmlspecialchars($rowClass); ?>">
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['roll']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['web_tech']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['dbms']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['economics']); ?></td>
                    <td><?php echo htmlspecialchars((string) $total); ?></td>
                    <td><?php echo htmlspecialchars($result); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Alternative Color</h2>
    <table class="alt-table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Name</th>
                <th>Roll</th>
                <th>Web Tech</th>
                <th>Economics</th>
                <th>Total</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sn = 1;
            foreach ($students as $s):
                $total = calculateTotal($s);
                $result = getResultStatus($s);
                $resultClass = ($result === "pass") ? "alt-pass" : "alt-fail";
                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['roll']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['web_tech']); ?></td>
                    <td><?php echo htmlspecialchars((string) $s['economics']); ?></td>
                    <td><?php echo htmlspecialchars((string) $total); ?></td>
                    <td class="<?php echo htmlspecialchars($resultClass); ?>"><?php echo htmlspecialchars($result); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>
