<?php
session_start();
include("config/db.php");

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $raw_password = $_POST['senha'] ?? ''; // Corresponde ao name="senha" do formulário

    if (!empty($email) && !empty($raw_password)) {
        // Consulta segura à base de dados com Prepared Statement
        $stmt = $conn->prepare("SELECT * FROM utilizadores WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $hash = $user['password_hash'];
            $ok = false;

            // Verifica se a password está correta
            if (function_exists('password_verify') && @password_verify($raw_password, $hash)) {
                $ok = true;
            } elseif ($hash === $raw_password) {
                $ok = true; 
            } elseif ($hash === md5($raw_password)) {
                $ok = true; 
            }

            // SÓ REDIRECIONA SE $ok FOR TRUE
            if ($ok) {
                session_regenerate_id(true);
            
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = $user['email'];
            
                header("Location: perfil.php");
                exit;
                
            } else {
                $login_error = 'Invalid email or password.';
            }
        } else {
            $login_error = 'Invalid email or password.';
        }
        $stmt->close();
    } else {
        $login_error = 'Please fill in all fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EAE Vision</title>
</head>
<body>
  <div class="login-container">
    <div class="right-side">
        <h1 class="brand-title">
            <span style="font-weight: normal; font-size: 150px;">EAE</span> 
            <span style="font-weight: normal; font-size: 75px;"> Vision</span>
        </h1>
        <p class="brand-subtitle">Welcome back! To start please sign in!</p>

        <p class="footer-text">
            Don't have an account? <a href="register.php">Sign up!!</a>
        </p> 
        
        <div class="card">
            <form method="post">
                <div class="input-group">
                    <label>EMAIL:</label>
                    <input type="email" name="email" placeholder="Please insert your email" required>
                </div>

                <div class="input-group">
                    <label>PASSWORD:</label>
                    <input type="password" name="senha" placeholder="Please insert your password" required>
                </div>

                <button type="submit" class="login-btn">SIGN IN!</button>
            </form>

            <?php if (!empty($login_error)): ?>
                <p class="error" style="color: red;"><?= htmlspecialchars($login_error) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html> 