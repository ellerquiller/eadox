<?php
// Atalho: leva cada utilizador para a sua área (ou para o login).
require __DIR__ . '/includes/bootstrap.php';
$u = auth_user();
redirect($u ? home_for($u['perfil']) : 'login.php');
