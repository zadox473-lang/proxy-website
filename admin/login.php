
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!hash_equals($_SESSION['login_token'], $token)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare(
            "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1"
        );

        $stmt->bind_param('s', $username);
        $stmt->execute();

        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            unset($_SESSION['login_token']);

            header('Location: dashboard.php');
            exit;
        }

        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | PROXY</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #080808;
            padding: 20px;
        }
        .admin-login {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            background: #111;
            border: 1px solid #292929;
            border-radius: 18px;
        }
        .admin-login h1 {
            color: #fff;
            margin-bottom: 8px;
        }
        .admin-login p {
            color: #999;
            margin-bottom: 25px;
        }
        .admin-login label {
            display: block;
            color: #ddd;
            margin: 16px 0 8px;
        }
        .admin-login input {
            width: 100%;
            padding: 13px;
            background: #191919;
            color: #fff;
            border: 1px solid #333;
            border-radius: 8px;
        }
        .admin-login button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            background: #e32636;
            color: white;
            border: 0;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
        .login-error {
            color: #ff7777;
            margin: 12px 0;
        }
        .admin-logo {
            color: #fff;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 25px;
        }
        .admin-logo span { color: #e32636; }
    </style>
</head>
<body>
    <main class="admin-login">
        <div class="admin-logo">PROXY<span>.</span></div>
        <h1>Admin Login</h1>
        <p>Sign in to access your control panel.</p>

        <?php if ($error): ?>
            <div class="login-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="token"
                   value="<?= htmlspecialchars($_SESSION['login_token'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="username">Username</label>
            <input id="username" name="username"
                   type="text" required autocomplete="username">

            <label for="password">Password</label>
            <input id="password" name="password"
                   type="password" required autocomplete="current-password">

            <button type="submit">Sign In</button>
        </form>
    </main>
</body>
</html>
