<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Moon Kingdom</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #000; }
        .login-card { width: 100%; max-width: 400px; padding: 40px; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: #fff; border-radius: 5px; }
        .error { color: #ff4d4d; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="login-card glass">
        <h2 class="brand" style="text-align: center; color: var(--primary); margin-bottom: 30px;">ADMIN ACCESS</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">LOGIN</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="../index.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.8rem;">BACK TO WEBSITE</a></p>
    </div>
</body>
</html>
