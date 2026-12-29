<?php
function convertMinutesToSeconds(
    int $minutes
): int {
    return $minutes * 60;
}
$minutes = 5;
$seconds = convertMinutesToSeconds($minutes);
echo "$minutes Minutes is equal to <strong>$seconds Seconds</strong>";
?>

