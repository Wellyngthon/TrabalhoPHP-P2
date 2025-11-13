<?php
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header style="background:#f4f4f4; padding:10px; text-align:center;">
        <h3>Olá, <?= htmlspecialchars($_SESSION['user']) ?>!</h3>
        <nav>
            <a href="carros.php">🚗 Carros</a> |
            <a href="/testes/admin.php">👤 Usuários</a> |
            <a href="logout.php">🚪 Sair</a>
        </nav>
    </header>
    <hr>