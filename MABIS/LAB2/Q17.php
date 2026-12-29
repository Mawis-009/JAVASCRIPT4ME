<?php
function addIf(string $str): string
{
    if (strpos(trim($str), 'if') === 0) {
        return $str;
    }
    return "if" . $str;
}
$inputs = ["if else", "else", "if "];
foreach ($inputs as $input) {
    echo "Input: '$input' => Output: <strong>" . addIf($input) . "</strong><br>";
}
?>

