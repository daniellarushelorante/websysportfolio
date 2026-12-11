<?php
$file = fopen("names.txt", "w");
fwrite($file, "John Dave\n");
fwrite($file, "Jane Dee\n");
fclose($file);
echo "Names written successfully.";
?>
