<?php
$errors = [];
$formData = [
    'name' => '',
    'user' => '',
    'email' => '',
    'phone' => '',
    'url' => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['user'] = trim($_POST['user'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['phone'] = trim($_POST['phone'] ?? '');
    $formData['url'] = trim($_POST['url'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z]+(?:\s+[a-zA-Z]+)*$/', $formData['name'])) {
        $errors[] = "Full name can only contain letters and spaces.";
    }

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $formData['user'])) {
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }

    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (!preg_match('/^(98|97|96)\d{8}$/', $formData['phone'])) {
        $errors[] = "Phone must have 10 digits and start with 98, 97, or 96.";
    }

    if (!filter_var($formData['url'], FILTER_VALIDATE_URL)) {
        $errors[] = "Enter a valid URL, such as https://example.com.";
    }

    $passPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
    if (!preg_match($passPattern, $password)) {
        $errors[] = "Password must have at least 8 characters, including uppercase, lowercase, a number, and a special character.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Validation Engine</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        .err {
            color: red;
            margin: 2px 0;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error-box {
            border: 1px solid red;
            padding: 10px;
            margin-bottom: 15px;
            max-width: 480px;
        }

        form input {
            padding: 6px;
            margin-top: 4px;
            width: 320px;
            box-sizing: border-box;
        }

        form input[type="submit"] {
            width: auto;
            cursor: pointer;
            padding: 8px 16px;
        }
    </style>
</head>

<body>
    <h2>User Registration Engine</h2>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $e): ?>
                    <p class="err"><?php echo htmlspecialchars($e); ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="success">All fields passed validation successfully!</p>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="">
        <label>Full Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="user" value="<?php echo htmlspecialchars($formData['user']); ?>" required><br><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required><br><br>

        <label>Phone Number:</label><br>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($formData['phone']); ?>" required><br><br>

        <label>Website URL:</label><br>
        <input type="url" name="url" value="<?php echo htmlspecialchars($formData['url']); ?>" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Submit Form">
    </form>
</body>

</html>
