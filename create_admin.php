
<?php
include "database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 8) {

        $message = "Enter a username and a password of at least 8 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM admin_users WHERE username = ?"
        );

        $check->bind_param("s", $username);
        $check->execute();

        $exists = $check->get_result();

        if ($exists->num_rows > 0) {

            $message = "This username already exists.";

        } else {

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO admin_users (username, password_hash)
                 VALUES (?, ?)"
            );

            $stmt->bind_param(
                "ss",
                $username,
                $passwordHash
            );

            if ($stmt->execute()) {
                $message = "Admin account created successfully!";
            } else {
                $message = "Unable to create account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin - Glowé</title>
</head>

<body>

    <h2>Create Admin Account</h2>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <br><br>

        <label>Password</label>
        <input
            type="password"
            name="password"
            minlength="8"
            required
        >

        <br><br>

        <button type="submit">
            Create Account
        </button>

    </form>

    <p>
        <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
    </p>

</body>
</html>
