<?php
 
$city = "Manila";
$country = "Philippines";
 
$location = $city . ", " . $country;
$length = strlen($location);
$position = strpos($location, "Philippines");
 
echo "Location: " . $location . "<br>";
echo "Length: " . $length . "<br>";
echo "\"Philippines\" found at position: " . $position . "<br>";
?>
