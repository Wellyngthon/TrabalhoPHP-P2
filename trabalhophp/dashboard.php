<?php require 'db.php';

require_once 'header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <h2>Bem-vindo, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
    <p>Você está logado.</p>
    <a href="logout.php">Sair</a>
</body>
</html>