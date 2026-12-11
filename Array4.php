<?php
$grades = [85, 72, 90, 68, 78];
$count = 1;
foreach ($grades as $grade) {
    if ($grade >= 75) {
        echo "Student " . $count . ": " . $grade . " - Passed<br>";
    } else {
        echo "Student " . $count . ": " . $grade . " - Failed<br>";
    }
    $count++;
}
?>
