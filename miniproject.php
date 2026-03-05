<?php
/*
Program: Students Marks Analysis
This program uses arrays and foreach loop
to determine pass or fail, total marks,
average, and number of students passed and failed.
*/


$marks = [85, 92, 78, 96, 88, 45, 67, 34, 59, 72];

$total = 0;
$pass = 0;
$fail = 0;
$student = 1;

echo "<h3>Students Marks Analysis using for each loops</h3>";

foreach ($marks as $mark) {

    echo "Student" . $student . " Marks: " . $mark;

    if ($mark >= 50) {
        echo " - Pass <br>";
        $pass++;
    } else {
        echo " - Fail <br>";
        $fail++;
    }

    $total += $mark;
    $student++;
}

// Calculate average
$average = $total / count($marks);

echo "<br>";
echo "Total Marks: " . $total . "<br>";
echo "Average Marks: " . $average . "<br>";
echo "Number of Students Passed: " . $pass . "<br>";
echo "Number of Students Failed: " . $fail . "<br>";
?>