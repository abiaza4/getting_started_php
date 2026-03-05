<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php switch</title>
</head>
<body>
    <h1>this is a simple switch statement</h1>
</body>
</html>


<?php
/*
$Sday = "Monday";

switch ($Sday) {
    case "Sunday":
        echo "Today is Sunday.";
        break;

    case "Monday":
        echo "Today is Monday.";
        break;

    case "Tuesday":
        echo "Today is Tuesday.";
        break;

    case "Wednesday":
        echo "Today is Wednesday.";
        break;

    case "Thursday":
        echo "Today is Thursday.";
        break;

    case "Friday":
        echo "Today is Friday.";
        break;

    case "Saturday":
        echo "Today is Saturday.";
        break;

    default:
        echo "Invalid day.";
}
        */
?>


<?php
$score = 80;

if ($score >= 80 && $score <= 100) {
    echo "Student got Grade A";
} 
elseif ($score >= 70) {
    echo "Student got Grade B";
}  
elseif ($score >= 60) {
    echo "Student got Grade C";
} 
elseif ($score >= 50) {
    echo "Student got Grade D";
} 
else {
    echo "Student Failed";
}
?>