<?php
function isSameLength(string $str1, string $str2): bool
{
    return strlen($str1) === strlen($str2);
}
$stringA = "Nepal";
$stringB = "India";
$stringC = "ktm";
echo "Comparing '$stringA' and '$stringB': " . (isSameLength($stringA, $stringB) ? "True (same)" : "False") . "<br>";
echo "Comparing '$stringA' and '$stringC': " . (isSameLength($stringA, $stringC) ? "True (same)" : "False");
?>

