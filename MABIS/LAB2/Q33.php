<?php
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $to = trim($_POST["recipient"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (filter_var($to, FILTER_VALIDATE_EMAIL) && $subject !== "" && $message !== "") {
        $msg = "<p style='color:green;'>Email sent successfully! (Demo)</p>";
    } else {
        $msg = "<p style='color:red;'>Invalid recipient email address or missing subject/message.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        form input,
        form textarea {
            padding: 8px;
            margin-top: 4px;
        }

        form input[type="submit"] {
            cursor: pointer;
            padding: 8px 16px;
        }
    </style>
</head>
<body>
    <h2>Server Mail Notification</h2>
    <?php echo $msg; ?>

    <form method="post" action="">
        <label>Recipient Email:</label><br>
        <input type="email" name="recipient" required><br><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Message Body:</label><br>
        <textarea name="message" rows="5" cols="40" required></textarea><br><br>

        <input type="submit" value="Send Email">
    </form>
</body>
</html>
