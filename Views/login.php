<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.use_only_cookies', '1');

session_start();

require_once __DIR__ . '/../conn/ControllerAPI.php';
require_once __DIR__ . '/../Helpers/Security.php';

/*
|--------------------------------------------------------------------------
| Configuration
|--------------------------------------------------------------------------
*/
$redirectAfterLogin = '/standrard-template/home';

/*
|--------------------------------------------------------------------------
| Redirect if already authenticated
|--------------------------------------------------------------------------
*/
if (isset($_SESSION['user_id'])) {
    header("Location: {$redirectAfterLogin}");
    exit;
}

$error = '';

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        if (!validateCsrfToken()) {
            throw new Exception('Invalid request.');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (
            empty($username) ||
            strlen($username) < 3 ||
            strlen($username) > 50
        ) {
            throw new Exception('Invalid credentials.');
        }

        $db = (new ConnectionDatabase())->db();

        $stmt = $db->prepare("
            SELECT *
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {
            throw new Exception('Invalid username or password.');
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: {$redirectAfterLogin}");
        exit;

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $error = 'Invalid username or password.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Standard PHP Login Template</title>

    <?php require_once __DIR__ . '/../Assets/Styles.php'; ?>

    <style>

        *{
            font-family: Poppins, sans-serif;
            box-sizing:border-box;
        }

        body{
            margin:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
        }

        .login-card{
            width:100%;
            max-width:460px;
            border:none;
            border-radius:20px;
            overflow:hidden;
            background:#fff;
            box-shadow:0 25px 60px rgba(0,0,0,.15);
        }

        .login-body{
            padding:40px;
        }

        .logo-circle{
            width:80px;
            height:80px;
            margin:auto;
            border-radius:50%;
            background:#4f46e5;
            color:#fff;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:32px;
        }

        .login-title{
            text-align:center;
            font-weight:700;
            margin-top:20px;
            margin-bottom:8px;
        }

        .login-subtitle{
            text-align:center;
            color:#6b7280;
            margin-bottom:30px;
        }

        .form-label{
            font-weight:600;
        }

        .form-control{
            height:52px;
            border-radius:12px;
            border:1px solid #d1d5db;
        }

        .form-control:focus{
            border-color:#4f46e5;
            box-shadow:none;
        }

        .btn-login{
            height:52px;
            border:none;
            border-radius:12px;
            background:#4f46e5;
            font-weight:600;
            transition:.2s;
        }

        .btn-login:hover{
            background:#4338ca;
        }

        .alert{
            border-radius:12px;
        }

        .footer-note{
            margin-top:25px;
            text-align:center;
            color:#9ca3af;
            font-size:13px;
        }

    </style>

</head>

<body>

<div class="card login-card">

    <div class="login-body">

        <div class="logo-circle">
            <i class="fas fa-user-lock"></i>
        </div>

        <h2 class="login-title">
            Welcome
        </h2>

        <p class="login-subtitle">
            Sign in with your account to continue.
        </p>

        <?php if (!empty($error)) : ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <?php csrfField(); ?>

            <div class="mb-3">

                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter your username"
                    maxlength="50"
                    autocomplete="username"
                    required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required>

            </div>

            <button
                type="submit"
                class="btn btn-primary btn-login w-100">

                Sign In

            </button>

        </form>

        <div class="footer-note">
            Standard PHP Login Template
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../Assets/Scripts.php'; ?>

</body>
</html>