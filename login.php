
<?php

session_start();

include "database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, username, password_hash
         FROM admin_users
         WHERE username = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {

        if (password_verify($password, $admin["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: orders.php");
            exit;

        }
    }

    $error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - Glowé</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .admin-login-page {
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #faf8f4;
            padding: 20px;
        }

        .admin-login-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: #fffdf9;
            border: 1px solid #e8dfd2;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(0,0,0,.07);
            box-sizing: border-box;
        }

        .admin-login-card h1 {
            text-align: center;
            color: #49392e;
            font-family: Georgia, serif;
            font-weight: normal;
        }

        .admin-login-card .brand {
            text-align: center;
            color: #ad8958;
            letter-spacing: 5px;
            font-size: 12px;
        }

        .admin-login-card label {
            display: block;
            margin: 18px 0 8px;
            color: #705a46;
            font-size: 13px;
        }

        .admin-login-card input {
            width: 100%;
            padding: 13px;
            border: 1px solid #e8dfd2;
            border-radius: 8px;
            box-sizing: border-box;
            background: #faf7f1;
        }

        .admin-login-card button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 8px;
            background: #a9875d;
            color: white;
            cursor: pointer;
        }

        .login-error {
            color: #b44;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <main class="admin-login-page">

        <div class="admin-login-card">

            <p class="brand">GLOWÉ BEAUTY</p>

            <h1>Admin Login</h1>

            <p style="text-align:center;color:#998c7d;">
                Sign in to manage your store.
            </p>

            <form method="POST">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    required
                    autocomplete="username"
                >

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >

                <?php if ($error): ?>

                    <p class="login-error">
                        <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                    </p>

                <?php endif; ?>

                <button type="submit">
                    Sign In
                </button>

            </form>

        </div>

    </main>

</body>
</html>
