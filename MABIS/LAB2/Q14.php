<?php
function carsNeeded(int $n): int
{
    return (int) ceil($n / 4);
}
$people = 11;
echo "Number of cars needed for $people people: " . carsNeeded($people) . " car(s)";
?>

