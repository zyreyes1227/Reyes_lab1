<?php
session_start();


define('DB_HOST', 'localhost');
define('DB_NAME', 'student_management');
define('DB_USER', 'root');
define('DB_PASS', '');


if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: home.php');
    exit;
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    
    if (strlen($username) === 0 || strlen($password) === 0) {
        $error = 'Please fill in all fields.';
    } else {
        $loggedIn = false;

       
        try {
            $pdo  = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        
            $stmt = $pdo->prepare(
                'SELECT id FROM users WHERE username = :u AND password = SHA2(:p, 256) LIMIT 1'
            );
            $stmt->execute([':u' => strtolower(trim($username)), ':p' => $password]);
            if ($stmt->fetch()) $loggedIn = true;

        } catch (Exception $e) {
        
            $loggedIn = false;
        }

        
        if (!$loggedIn && strtolower($username) === 'admin' && $password === 'admin123') {
            $loggedIn = true;
        }

        
        if ($loggedIn) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username']  = htmlspecialchars($username);
            header('Location: home.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Georgia, serif;
            background: linear-gradient(135deg, #dedbd2, #b0c4b1);
            
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 60px 50px;
            width: 90%;
            max-width: 780px;
        }
        h1 { text-align: center; font-size: 1.6rem; font-weight: 700; color: #1a1a1a; margin-bottom: 6px; }
        .sub { text-align: center; color: #888; font-size: 0.95rem; margin-bottom: 36px; }
        .fg { margin-bottom: 20px; }
        label { display: block; font-size: 0.9rem; color: #333; margin-bottom: 6px; }
        input[type=text], input[type=password] {
            width: 100%; padding: 10px 12px;
            border: 1px solid #ccc; border-radius: 4px;
            font-size: 0.95rem; outline: none;
        }
        input:focus { border-color: #999; }
        .err {
            background: #fff0f0; border: 1px solid #ffcccc;
            color: #cc0000; padding: 10px 14px;
            border-radius: 4px; font-size: 0.88rem; margin-bottom: 18px;
        }
        .btn {
            display: block; margin: 28px auto 0;
            padding: 10px 28px; background: #fff;
            border: 1.5px solid #333; border-radius: 4px;
            font-size: 0.95rem; cursor: pointer;
        }
        .btn:hover { background: #1a1a1a; color: #fff; }
        .hint { text-align: center; margin-top: 18px; font-size: 0.82rem; color: #aaa; }
    </style>
</head>
<body>
<div class="card">
    <h1>Welcome to Student Management System</h1>
    <p class="sub">Enter your Credentials to Login!</p>

    <?php if ($error): ?>
        <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <div class="fg">
            <label>Username</label>
            <input type="text" name="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                   autocomplete="off">
        </div>
        <div class="fg">
            <label>Password</label>
            <input type="password" name="password">
        </div>
        <button type="submit" class="btn">Login &#10140;</button>
    </form>

    <p class="hint">Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>admin123</strong></p>
</div>
</body>
</html>