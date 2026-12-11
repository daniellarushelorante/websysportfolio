<?php
    $student= [
        "Name"=>"Daniella",
        "Course"=>"Bachelor of Science in Information Technology",
        "Year Level"=> 3,
        "Age"=> 21,
        "Address"=>"Nabua, Camarines Sur"

    ];

    foreach($student as $key => $value){
        echo $key . ": " . $value . "<br>";
    }
?>