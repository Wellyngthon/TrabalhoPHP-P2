<?php

require_once 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $cor = $_POST['cor'];

    $stmt = $db->prepare("INSERT INTO carros (marca, modelo, ano, cor) VALUES (?, ?, ?, ?)");
    $stmt->execute([$marca, $modelo, $ano, $cor]);
    header("Location: carros.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Novo Carro</title>
</head>
<body>
    <h2>Cadastrar Novo Carro</h2>
    <form method="POST">
        <input type="text" name="marca" placeholder="Marca" required>
        <input type="text" name="modelo" placeholder="Modelo" required>
        <input type="number" name="ano" placeholder="Ano" required>
        <input type="text" name="cor" placeholder="Cor" required>
        <button type="submit">Salvar</button>
    </form>
    <p><a href="carros.php">Cancelar</a></p>
</body>
</html>