<?php
$msg = "";
$maxSize = 1048576; // 1 MB

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['cv'])) {
    $file = $_FILES['cv'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $msg = "<p style='color:red;'>Upload error occurred.</p>";
    } else {
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileTmp = $file['tmp_name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx'];

        if (!in_array($fileExt, $allowed, true)) {
            $msg = "<p style='color:red;'>Invalid file type! Only PDF and DOC/DOCX files are allowed.</p>";
        } elseif ($fileSize >= $maxSize) {
            $msg = "<p style='color:red;'>File size must be less than 1 MB.</p>";
        } else {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($fileName));
            $destination = $uploadDir . time() . "_" . $safeName;

            if (move_uploaded_file($fileTmp, $destination)) {
                $msg = "<p style='color:green;'>CV uploaded successfully! (" . htmlspecialchars($safeName) . ")</p>";
            } else {
                $msg = "<p style='color:red;'>Failed to upload file.</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload CV</title>
</head>

<body>
    <h2>CV Document Uploader</h2>
    <?php echo $msg; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Select CV (PDF, DOC, DOCX &lt; 1MB):</label><br>
        <input type="file" name="cv" accept=".pdf,.doc,.docx" required><br><br>
        <input type="submit" value="Upload CV">
    </form>
</body>

</html>
