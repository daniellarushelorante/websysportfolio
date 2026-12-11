<?php

$randomNumber = rand(1, 100);
$numbers = array(5, 10, -3, 45, 100, 0);
 
$minimum = min($numbers);
$maximum = max($numbers);
 
echo "Random number: " . $randomNumber . "<br>";
echo "Minimum: " . $minimum . "<br>";
echo "Maximum: " . $maximum . "<br>";
?>