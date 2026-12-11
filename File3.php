<?php
$file = fopen("names.txt", "a");
fwrite($file, "Mickey Mouse\n");
fwrite($file, "Minnie Mouse\n");
fclose($file);
echo "Names appended successfully.";
?>
