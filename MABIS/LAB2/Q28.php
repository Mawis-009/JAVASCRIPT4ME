<?php
$msg = "";
$maxSize = 512000; // 500 KB

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $msg = "<p style='color:red;'>Upload error occurred.</p>";
    } else {
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileTmp = $file['tmp_name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['png', 'jpg', 'jpeg'];

        if (!in_array($fileExt, $allowed, true)) {
            $msg = "<p style='color:red;'>Invalid format</p>";
        } elseif ($fileSize > $maxSize) {
            $msg = "<p style='color:red;'>Image size exceeds 500kb!</p>";
        } else {
            $uploadDir = "avatars/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($fileName));
            $destination = $uploadDir . time() . "_" . $safeName;

            if (move_uploaded_file($fileTmp, $destination)) {
                $msg = "<p style='color:green;'>Profile image uploaded successfully! (" . htmlspecialchars($safeName) . ")</p>";
            } else {
                $msg = "<p style='color:red;'>Upload failed.</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Profile Image</title>
</head>

<body>
    <h2>Profile Image Uploader</h2>
    <?php echo $msg; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Select Avatar (PNG/JPEG &lt; 500KB):</label><br><br>
        <input type="file" name="profile_image" accept=".png,.jpg,.jpeg" required>
        <input type="submit" value="Upload Image">
    </form>
</body>

</html>
