<?php
$x = (500 > 200);
$y = (1000 < 300);
 
echo "x && y : " . (($x && $y) ? "true" : "false") . "<br>";
echo "x || y : " . (($x || $y) ? "true" : "false") . "<br>";
echo "!x : " . ((!$x) ? "true" : "false") . "<br>";
echo "x xor y : " . (($x xor $y) ? "true" : "false") . "<br>";
?>