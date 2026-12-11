<?php
$arr1 = array("a" => "red", "b" => "green", "c" => "blue");
$arr2 = array("d" => "yellow", "e" => "orange", "f" => "purple");
 
$union = $arr1 + $arr2;
echo "Union: ";
print_r($union);
echo "<br>";
 
echo "Equality: " . (($arr1 == $arr2) ? "true" : "false") . "<br>";
 
echo "Identity: " . (($arr1 === $arr2) ? "true" : "false") . "<br>";
?>