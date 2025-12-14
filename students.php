<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    padding: 20px;
    background: #c8d5e9ff;
}
p {
    border-left: 4px solid #2c7be5;
    padding: 8px;
    background: #ffffff;
}
</style>
</head>
<body>

<h3>Students List</h3>

<?php
if (!file_exists("students.txt")) {
    echo "No students found";
    exit;
}

$students = file("students.txt");

foreach ($students as $student) {
    list($name, $email, $skills) = explode("|", $student);
    echo "<p>";
    echo "Name: $name<br>";
    echo "Email: $email<br>";
    echo "Skills: " . implode(", ", explode(",", $skills));
    echo "</p>";
}
?>

</body>
</html>
