<?php include "functions.php"; ?>

<!DOCTYPE html>
<html>
<head>
<style> 
body {
    font-family: Arial;
    padding: 20px;
    background: #d7e4f6ff;
}
button {
    background: #2c7be5;
    color: white;
    border: none;
    padding: 5px 10px;
}
</style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        uploadPortfolioFile(file: $_FILES["file"]);
        echo "<p style='color:green;'>File uploaded successfully</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>" . $e->getMessage() . "</p>";
    }
}
?>

<h3>Upload Portfolio</h3>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="file" required><br><br>
    <button type="submit">Upload</button>
</form>

</body>
</html>
