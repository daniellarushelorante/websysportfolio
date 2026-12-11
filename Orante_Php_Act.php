<?php

// Full Name of the student
$fullName = "Daniella Rushel N. Orante";
// Course of the student
$course = "Bachelor of Science in Information Technology";
// Year Level of the student
$yearLevel = "3rd Year";
// Address of the student
$address = "Dolorosa Nabua, Camarines Sur";
// School of the student
$school = "Camarines Sur Polytechnic Colleges";
// Age of the student
$age = 21;
// Average Grade of the student
$averageGrade = 93;
// Student Status
$studentStatus = true;

// Display all information using different forms of echo
ECHO "Full Name: " . $fullName . "<br>";
echo "Course: " . $course . "<br>";
EcHo "Year Level: " . $yearLevel . "<br>";
echo "Address: " . $address . "<br>";
echo "School: " . $school . "<br>";
echo "Age: " . $age . "<br>";
echo "Average Grade: " . $averageGrade . "<br>";
echo "Student Status: ";
echo $studentStatus ? "Yes, I am a student." : "No, I am not a student.";
echo "<br><br>";

// Display course using print
print "My Course is: " . $course . "<br><br>";

// Array containing the names of five classmates
$classmates = array(
    "Queen John Paul",
    "Marie Belle Saliente",
    "Alhea Tombado",
    "Ma Felisa Awa",
    "Shey-Ann Priela"
);

echo "My Five Classmates:<br>";
foreach ($classmates as $classmate) {
echo $classmate . "<br>";
}

echo "<br>";

// Constant for the school name
define("SCHOOL_NAME", "Camarines Sur Polytechnic Colleges");
// Display the value of the school name constant
echo "School Name Constant: " . SCHOOL_NAME . "<br><br>";
// Array containing three hobbies
$hobbies = array(
"Watching Movies",
"Doom Scrolling on tiktok",
"Reading"
);

// Display all three hobbies
echo "My Three Hobbies:<br>";
echo $hobbies[0] . "<br>";
echo $hobbies[1] . "<br>";
echo $hobbies[2] . "<br><br>";

// Create a middle name variable with an initial value
$middleName = "Rushel";

// Change the value of middleName to NULL
$middleName = NULL;

// Display the result using var_dump()
echo "Result of var_dump():<br>";
var_dump($middleName);

?>
