<?php
$stringVar = "hello, bca 4th sem";
$integerVar = 42;
$floatVar = 98.6;
$boolVar = true;
$arrayVar = ["php", "javascript", "msql", 2026];

// a. Print values using echo and print
echo $stringVar . "<br>";
print $integerVar . "<br>";
echo $floatVar . "<br>";
print $boolVar . "<br>";

// b. Display the array
echo "<pre>";
print_r($arrayVar);
var_dump($arrayVar);
echo "</pre>";

// c. Check data types
var_dump(is_string($stringVar));
var_dump(is_int($integerVar));
var_dump(is_float($floatVar));
var_dump(is_bool($boolVar));
var_dump(is_array($arrayVar));
?>
