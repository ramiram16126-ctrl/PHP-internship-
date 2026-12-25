<?php
$marks = 75;

if ($marks >= 80) {
    echo "Grade A";
}
elseif ($marks >= 60) {
    echo "Grade B";
}
else {
    echo "Grade C";
}

echo "<br>";

$day = 2;

switch ($day) {
    case 1:
        echo "Monday";
        break;

    case 2:
        echo "Tuesday";
        break;

    default:
        echo "Invalid Day";
}
?>