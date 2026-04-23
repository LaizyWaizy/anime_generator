<?php
session_start();

if (isset($_SESSION['userID'])) {
    header("Location: index.php");
    exit;
}

require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login    = trim($_POST['login']);
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT userID, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['userID']   = $user['userID'];
            $_SESSION['username'] = $user['username'];

            if (isset($_POST['remember'])) {
                setcookie('remember_token', bin2hex(random_bytes(32)), time() + 60*60*24*30, '/');
            }

            header("Location: view_ideas.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="login" placeholder="Username or Email" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>"> <br><br>
        <input type="password" name="password" placeholder="Password"> <br><br>
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Remember me</label> <br><br>
        <input type="submit" value="Login"> <br><br>
    </form>

    <a href="register.php">Don't have an account? Register</a>
</body>
</html>
