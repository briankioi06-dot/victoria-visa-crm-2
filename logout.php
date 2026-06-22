<?php
// ============================================================
// Login Page — Victoria Visa Consultants CRM
// ============================================================
session_start();
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

require_once 'includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM employees WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['full_name'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_avatar']= $user['avatar'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Login — Victoria Visa CRM</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/feather-icons@4.29.0/dist/feather.min.js"></script>
</head>
<body class="login-body">
<div class="login-wrapper">

    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <svg width="56" height="56" viewBox="0 0 48 48" fill="none">
                <path d="M6 32 Q10 44 24 44 Q38 44 42 32" stroke="#e63946" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <path d="M4 14 Q6 4 24 4 Q42 4 44 14" stroke="#e63946" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <circle cx="24" cy="24" r="17" fill="#1976D2"/>
                <path d="M7 24 Q7 7 24 7 Q41 7 41 24Z" fill="#e63946"/>
                <line x1="24" y1="7" x2="24" y2="41" stroke="white" stroke-width="1.2" opacity="0.55"/>
                <line x1="9" y1="16" x2="39" y2="16" stroke="white" stroke-width="1" opacity="0.55"/>
                <line x1="7" y1="24" x2="41" y2="24" stroke="white" stroke-width="1" opacity="0.55"/>
                <line x1="9" y1="32" x2="39" y2="32" stroke="white" stroke-width="1" opacity="0.45"/>
                <ellipse cx="24" cy="24" rx="8" ry="17" stroke="white" stroke-width="1" opacity="0.45" fill="none"/>
                <path d="M8 30 Q24 26 40 30" stroke="white" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <g transform="translate(10,26) rotate(-18 10 4)">
                    <path d="M0 4 L18 2.5 L20 4 L18 5.5 L0 4Z" fill="#0d2144"/>
                    <path d="M5 4 L8 0 L11 0 L9.5 4Z" fill="#0d2144"/>
                    <path d="M3 4 L5.5 7.5 L8 7.5 L6.5 4Z" fill="#0d2144"/>
                </g>
            </svg>
            <div class="login-logo-text">
                <span class="login-brand">Victoria Visa</span>
                <span class="login-sub">Consultants CRM</span>
            </div>
        </div>

        <h2 class="login-heading">Sign in to your account</h2>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <i data-feather="alert-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="login-form">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-icon">
                    <i data-feather="mail"></i>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="you@victoriavisa.com" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon">
                    <i data-feather="lock"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full">
                <i data-feather="log-in"></i> Sign In
            </button>
        </form>

        <div class="login-demo">
            <p><strong>Demo Accounts (password: <code>password</code>)</strong></p>
            <p>🔑 Admin: <code>admin@victoriavisa.com</code></p>
            <p>👤 Agent: <code>essy@victoriavisa.com</code></p>
        </div>
    </div>

</div>
<script>feather.replace();</script>
</body>
</html>
