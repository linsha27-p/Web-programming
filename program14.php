
<?php
// Store student names in an array
$students = array("Rahul", "Anu", "Vishnu", "Akhil", "Meera");

echo "<h3>Original Student Names</h3>";
print_r($students);

// Sort in ascending order
asort($students);
echo "<h3>Ascending Order</h3>";
print_r($students);

// Sort in descending order
arsort($students);
echo "<h3>Descending Order</h3>";
print_r($students);
?>

