<?php
$errors = [];
$success = "";
$username = "";
$email = "";
$dob = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $dob = trim($_POST['dob'] ?? "");
    $phone = trim($_POST['phone'] ?? "");

    if (strlen($username) < 8) {
        $errors[] = "Username must be at least 8 characters long.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    $d = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$d || $d->format('Y-m-d') !== $dob) {
        $errors[] = "Please select a valid date of birth.";
    }

    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must be 10 numbers.";
    }

    if (empty($errors)) {
        $success = "<p style='color:green;'>User Registration success!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Reg</title>
</head>

<body>
    <h2>Registration Pipeline</h2>
    <?php
    if (!empty($errors)) {
        foreach ($errors as $e) {
            echo "<p style='color:red;'>" . htmlspecialchars($e) . "</p>";
        }
    }
    echo $success;
    ?>
    <form method="post" action="">
        <label>Username (min 8 chars):</label><br>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>"><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>"><br><br>

        <label>Phone Number:</label><br>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>"><br>

        <input type="submit" value="Register">
    </form>
</body>

</html>
