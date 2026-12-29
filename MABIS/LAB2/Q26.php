<?php
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
    exit();
}

$message = "";
$remembered_user = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $remember = isset($_POST['remember']);

    if ($username === "admin" && $password === "1234") {
        $_SESSION['user'] = $username;

        if ($remember) {
            setcookie('remember_user', $username, time() + (7 * 86400), "/");
            $remembered_user = $username;
        } else {
            setcookie('remember_user', '', time() - 3600, "/");
            $remembered_user = "";
        }

        $message = "<p style='color:green;'>Login success!</p>";
    } else {
        $message = "<p style='color:red;'>Invalid credential</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Session &amp; Cookie Login</title>
</head>

<body>
    <h2>Session &amp; Cookie Login Engine</h2>
    <?php echo $message; ?>

    <?php if (isset($_SESSION['user'])): ?>
        <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong></p>
        <a href="?logout=1">Logout</a>
    <?php else: ?>
        <form method="post" action="">
            <label>Username:</label><br>
            <input type="text" name="username" value="<?php echo htmlspecialchars($remembered_user); ?>"><br>
            <label>Password:</label><br>
            <input type="password" name="password"><br>
            <input type="checkbox" name="remember" <?php if ($remembered_user)
                echo "checked"; ?>>
            <label>Remember Me</label><br><br>
            <input type="submit" value="Login">
        </form>
    <?php endif; ?>
</body>

</html>
