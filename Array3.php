<?php
$hobbies = ["Reading wattpad books", "Drawing", "Playing Ukulele", "Watching Movies", "Biking"];
echo "My Hobbies:<br>";
foreach ($hobbies as $hobby) {
    echo $hobby . "<br>";
}
echo "Total Hobbies: " . count($hobbies) . "<br>";
echo "First Hobby: " . $hobbies[0] . "<br>";
echo "Last Hobby: " . $hobbies[count($hobbies) - 1];
?>
