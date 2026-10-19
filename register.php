<?php
session_start();
include("config/db.php");

$signup_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $signup_error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $signup_error = 'The passwords do not match.';
    } else {
        // Verificar se o email já existe usando Prepared Statement
        $stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $signup_error = 'Email already registered.';
        } else {
            // Criptografar a password com segurança
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $perfil = 'ALUNO'; // Perfil padrão para novos registos
            $estado = 'ATIVO';

            // Inserir utilizador com Prepared Statement (evita SQL Injection)
            $insert_stmt = $conn->prepare("INSERT INTO utilizadores (nome, email, password_hash, perfil, estado) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssss", $name, $email, $password_hash, $perfil, $estado);

            if ($insert_stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $signup_error = 'Error: ' . $conn->error;
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="pictures/eae.ico" type="image/png">
    <link rel="stylesheet" href="css/createstyle.css">
    <meta charset="UTF-8">
    <title>EAE Vision</title>
</head>
<body>

<div class="main-container">
    <div class="left-side"></div>
    <div class="right-side">
        <h1 class="brand-title"><span style="font-weight: normal; font-size: 150px;">EAE</span> <span style="font-weight: normal; font-size: 75px;"> Vision</span></h1>

        <p class="brand-subtitle">Create an account to start!</p>
        <p class="footer-text">Already have an account? <a href="login.php"> Sign in!!</a></p>
        <div class="card">
            <form method="POST">
                <div class="input-group"><label>Name:</label>
                    <input type="text" name="name" placeholder="Enter your name" required></div>
                <div class="input-group"><label>Email:</label>
                    <input type="email" name="email" placeholder="Enter your email" required></div>
                <div class="input-group"><label>Password:</label>
                    <input type="password" name="password" placeholder="Create a password" required></div>
                <div class="input-group"><label>Retype your password:</label>
                    <input type="password" name="confirm_password" placeholder="Retype your password" required></div>
                <button type="submit" class="create-btn">CREATE!</button>
            </form>
            <?php if (!empty($signup_error)): ?>
                <p class="error"><?= htmlspecialchars($signup_error) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>