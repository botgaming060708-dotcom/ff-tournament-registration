<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    // Change these credentials
    $admin_username = "tournament_reg";
    $admin_password = "Siva@2008";

    if ($username === $admin_username && $password === $admin_password) {

        session_regenerate_id(true);
        $_SESSION["admin_logged_in"] = true;

        header("Location: admin.php");
        exit;

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h1>ADMIN LOGIN 🔐</h1>

        <?php if ($error): ?>
            <p class="login-error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit">LOGIN</button>

        </form>

    </div>

</div>

</body>
</html>