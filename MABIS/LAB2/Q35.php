<?php
$defaultFile = "lab_sample.txt";
$stateFile = __DIR__ . "/.active_file_path";
$filepath = $defaultFile;

if (file_exists($stateFile)) {
    $saved = trim((string) file_get_contents($stateFile));
    if ($saved !== "") {
        $filepath = basename($saved);
    }
}

$status = "";
$fileData = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['write'])) {
        $content = $_POST['file_content'] ?? "";
        $handle = fopen($filepath, "w");
        if ($handle) {
            fwrite($handle, $content);
            fclose($handle);
            $status = "File created and written successfully.";
        } else {
            $status = "Failed to open file for writing.";
        }
    }

    if (isset($_POST['read'])) {
        if (file_exists($filepath)) {
            $fileData = (string) file_get_contents($filepath);
            $status = "File read successfully.";
        } else {
            $status = "File does not exist!";
        }
    }

    if (isset($_POST['rename'])) {
        $rawNewName = trim($_POST['new_name'] ?? "");
        $newName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($rawNewName));
        if ($newName === "") {
            $status = "Please enter a valid new filename.";
        } elseif (file_exists($filepath)) {
            if (rename($filepath, $newName)) {
                $filepath = $newName;
                file_put_contents($stateFile, $filepath);
                $status = "File renamed to " . htmlspecialchars($newName);
            } else {
                $status = "Failed to rename file.";
            }
        } else {
            $status = "Source file does not exist!";
        }
    }

    if (isset($_POST['chmod'])) {
        if (file_exists($filepath)) {
            if (chmod($filepath, 0644)) {
                $status = "Permissions updated to 0644 for " . htmlspecialchars($filepath);
            } else {
                $status = "Failed to update permissions.";
            }
        } else {
            $status = "File does not exist!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>File Operations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        .status {
            padding: 8px 12px;
            background: #eef6ff;
            border-left: 4px solid #2b6cb0;
        }

        pre {
            background: #f0f0f0;
            padding: 10px;
            border: 1px solid #ccc;
            white-space: pre-wrap;
        }

        button,
        input[type="text"],
        textarea {
            padding: 6px;
            margin-top: 6px;
        }
    </style>
</head>

<body>
    <h2>File System Operations Manager</h2>
    <p class="status"><strong>Status:</strong>
        <?php echo htmlspecialchars($status ?: "Ready"); ?> | <strong>Active File:</strong>
        <?php echo htmlspecialchars($filepath); ?>
    </p>

    <form method="post">
        <h3>Write to File</h3>
        <textarea name="file_content" rows="4" cols="50" placeholder="Enter text here..."></textarea><br>
        <button type="submit" name="write">Create / Write File</button>
    </form>
    <hr>

    <form method="post">
        <h3>Read File</h3>
        <button type="submit" name="read">Read File Content</button>
        <?php if ($fileData !== ""): ?>
            <pre><?php echo htmlspecialchars($fileData); ?></pre>
        <?php endif; ?>
    </form>
    <hr>

    <form method="post">
        <h3>Rename File</h3>
        <input type="text" name="new_name" placeholder="new_filename.txt" required>
        <button type="submit" name="rename">Rename</button>
    </form>
    <hr>

    <form method="post">
        <h3>Check &amp; Update Permission</h3>
        <?php
        if (file_exists($filepath)) {
            $perms = substr(sprintf('%o', fileperms($filepath)), -4);
            echo "Current permissions: " . htmlspecialchars($perms) . "<br><br>";
        } else {
            echo "Current permissions: File does not exist<br><br>";
        }
        ?>
        <button type="submit" name="chmod">Set Standard Permission (0644)</button>
    </form>
</body>

</html>
