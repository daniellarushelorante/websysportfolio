<?php
$user = "";
$default = "Guest123";
 
$resultTernary = $user ? $user : $default;
echo "Using Ternary: " . $resultTernary . "<br>";
 
$user2 = null;
$resultNullCoalescing = $user2 ?? $default;
echo "Using Null Coalescing: " . $resultNullCoalescing . "<br>";
?>