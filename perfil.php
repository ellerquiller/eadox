<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['user']; 
$user_id = $_SESSION['user_id']; 

// Obter dados do utilizador
$stmt_user = $conn->prepare("SELECT nome FROM utilizadores WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_data = $res_user->fetch_assoc();

$username = ($user_data) ? $user_data['nome'] : "Utilizador";


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EAE - My Profile</title>
    <link rel="stylesheet" href="css/profilestyle.css?v=<?= time(); ?>">
    <link rel="icon" href="pictures/eae.ico" type="image/png">
    
   

    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="icon" href="pictures/eae.ico" type="image/png">
</head>
</head>
<body>


<header class="site-header" id="top">
    <div class="nav">
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Open menu">
            <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 7h16M4 12h16M4 17h16"></path>
            </svg>
        </button>

        <nav id="site-menu" class="nav-links" aria-label="Main">
            <ul>
                <li><a href="dashboard.php#home">Home</a></li>
                <li><a href="dashboard.php#about">About</a></li>
                <li><a href="dashboard.php#plans">Plans</a></li>
                <li><a href="dashboard.php#contact">Contact</a></li>
            </ul>
        </nav>

    </div>
</header>


<div class="profile-box">
    <h3>My Profile</h3><br>
    <div class="profile-content">
        <br><img src="https://tableconvert.com/images/avatar.png" alt="Profile picture" class="pfp">
        <div class="profile-info">
            <p class="username"><?= htmlspecialchars($username) ?></p>
            <p class="email"><?= htmlspecialchars($email) ?></p>
            <a href="logout.php" style="text-decoration: none;">
                <button class="sign-out">Sign Out</button>
            </a>
        </div>
    </div>
</div>


<footer><script src="assets/js/main.js">
    script src="assets/css/style.css"
</script></footer>
</body>
</html>