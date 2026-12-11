<?php
$file = fopen("students.txt", "r");
$content = fread($file, filesize("students.txt"));
echo nl2br($content);
fclose($file);
?>
