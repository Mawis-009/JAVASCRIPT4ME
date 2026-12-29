<?php
function recursiveStrlen(string $str): int
{
    if ($str === '')
        return 0;
    return 1 + recursiveStrlen(substr($str, 1));
}
$sampleText = "BCA Scripting";
$length = recursiveStrlen($sampleText);
echo "The recursive length of '$sampleText' is: <strong>$length</strong>";
?>

