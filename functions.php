<?php
function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    return array_map("trim", explode(",", $string));
}

function saveStudent($name, $email, $skills) {
    $data = "$name|$email|" . implode(",", $skills) . "\n";
    file_put_contents("students.txt", $data, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    $allowed = ["pdf", "jpg", "png"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception("Invalid file type");
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        throw new Exception("File too large");
    }

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    move_uploaded_file($file["tmp_name"], "uploads/" . time() . "_" . $file["name"]);
}
?>
