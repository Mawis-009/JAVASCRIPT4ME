<?php
function wrapLastChars(string $str): string
{
    if (strlen($str) < 1) {
        return $str;
    }
    $lastChar = substr($str, -1);
    return $lastChar . $str . $lastChar;
}
$inputs = ["Red", "Green", "1"];
foreach ($inputs as $input) {
    echo "Input: '$input' => Output: <strong>" . wrapLastChars($input) . "</strong><br>";
}
?>

