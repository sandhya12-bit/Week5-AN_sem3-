<?php include "functions.php"; ?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    padding: 20px;
    background: #d1ddeeff;
}
button {
    background: #2c7be5;
    color: white;
    border: none;
    padding: 5px 10px;
}
input {
    margin: 4px 0;
}
</style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = formatName($_POST["name"]);
        $email = $_POST["email"];
        $skills = cleanSkills($_POST["skills"]);

        if (!validateEmail($email)) {
            throw new Exception("Invalid Email");
        }

        saveStudent($name, $email, $skills);
        echo "<p style='color:green;'>Student saved successfully</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>" . $e->getMessage() . "</p>";
    }
}
?>

<h3>Add Student</h3>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Skills: <input type="text" name="skills"><br>
    <button type="submit">Save</button>
</form>

</body>
</html>
