<?php
$uploadDir = "uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

foreach ($_FILES['files']['name'] as $key => $name) {
    $tmpName = $_FILES['files']['tmp_name'][$key];

    // keep folder structure
    $filePath = $uploadDir . $name;
    $folderPath = dirname($filePath);

    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    move_uploaded_file($tmpName, $filePath);
}

echo "Folder uploaded successfully!";
?>
  