<?php
function sumOrTriple(int $a, int $b): int
{
    $sum = $a + $b;
    return ($a === $b) ? (3 * $sum) : $sum;
}
echo "sum of 3 and 2: " . sumOrTriple(3, 2) . "<br>";
echo "sum of 3 and 3: " . sumOrTriple(3, 3);
?>

