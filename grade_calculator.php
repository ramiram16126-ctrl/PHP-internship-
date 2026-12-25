<?php
$name = "Rami";

$marks = array(
    85,
    75,
    65,
    90,
    80
);

$total = 0;

foreach ($marks as $mark) {
    $total += $mark;
}

$percentage = $total / count($marks);

if ($percentage >= 80) {
    $grade = "A";
}
elseif ($percentage >= 60) {
    $grade = "B";
}
elseif ($percentage >= 40) {
    $grade = "C";
}
else {
    $grade = "Fail";
}

echo "<h2>Marks to Grade Calculator</h2>";
echo "Student Name: $name <br>";
echo "Total Marks: $total / 500 <br>";
echo "Percentage: $percentage% <br>";
echo "Grade: $grade";
?>