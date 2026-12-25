<?php
// Indexed Array
$fruits = array("Apple", "Mango", "Banana");

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}

// Associative Array
$student = array(
    "name" => "Rami",
    "course" => "BCA",
    "city" => "Ahmedabad"
);

foreach ($student as $key => $value) {
    echo $key . ": " . $value . "<br>";
}
?>