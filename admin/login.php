<?php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Kérjük, tölts ki minden mezőt!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Hibás felhasználónév vagy jelszó!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Belépés</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-login-body">

    <div class="login-container">
        <h2>Adminisztrátori Belépés</h2>
        
        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Felhasználónév:</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Jelszó:</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">Belépés</button>
        </form>
        
        <p style="margin-top:15px; text-align:center;">
            <a href="../index.php">← Vissza a főoldalra</a>
        </p>
    </div>

</body>
</html>