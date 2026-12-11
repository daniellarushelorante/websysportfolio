<?php

$sentence = "   Welcome to PHP Programming!   ";
 
$trimmed = trim($sentence);
$uppercase = strtoupper($trimmed);
$lowercase = strtolower($trimmed);
$wordCount = str_word_count($trimmed);
 
echo "Original: " . $sentence . "<br>";
echo "Trimmed: " . $trimmed . "<br>";
echo "Uppercase: " . $uppercase . "<br>";
echo "Lowercase: " . $lowercase . "<br>";
echo "Word Count: " . $wordCount . "<br>";
?>