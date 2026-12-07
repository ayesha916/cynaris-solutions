
<?php
// 1. Variables
$name = "Ayesha";
$age = 21;
$course = "BCA";

echo "<h2>PHP Fundamentals</h2>";

echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Course: " . $course . "<br>";

// 2. Array
$subjects = ["HTML", "CSS", "JavaScript", "PHP"];

echo "<h3>Subjects</h3>";

foreach ($subjects as $subject) {
    echo $subject . "<br>";
}

// 3. Conditional statement
if ($age >= 18) {
    echo "<br>You are eligible to vote.<br>";
} else {
    echo "<br>You are not eligible to vote.<br>";
}

// 4. For loop
echo "<h3>Numbers from 1 to 5</h3>";

for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}
?>
