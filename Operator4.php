<?php
$count = 100;
echo "Initial count: " . $count . "<br>";
 
// Pre-increment
echo "Pre-increment: " . (++$count) . "<br>";
 
// Post-increment
echo "Post-increment: " . $count;
$count++;
echo " (after increment: " . $count . ")<br>";
 
// Pre-decrement
echo "Pre-decrement: " . (--$count) . "<br>";
 
// Post-decrement
echo "Post-decrement: " . $count;
$count--;
echo " (after decrement: " . $count . ")<br>";
?>