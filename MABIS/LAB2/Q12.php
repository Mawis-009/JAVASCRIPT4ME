<?php
function findStringIndex(array $arr, string $target)
{
    $index = array_search($target, $arr, true);
    return ($index !== false) ? $index : -1;
}
$fruits = ["Apple", "Banana", "mango", "orange"];
$target = "Mango";
echo "Index of '$target': " . findStringIndex($fruits, $target);
?>

