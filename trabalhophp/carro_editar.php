<?php

require_once 'header.php';

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM carros WHERE id = ?");
$stmt->execute([$id]);
$carro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$carro) {
    die("Carro não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $cor = $_POST['cor'];

    $stmt = $db->prepare("UPDATE carros SET marca = ?, modelo = ?, ano = ?, cor = ? WHERE id = ?");
    $stmt->execute([$marca, $modelo, $ano, $cor, $id]);
    header("Location: carros.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Editar Carro</title>
</head>
<body>
    <h2>Editar Carro</h2>
    <form method="POST">
        <input type="text" name="marca" value="<?= htmlspecialchars($carro['marca']) ?>" required>
        <input type="text" name="modelo" value="<?= htmlspecialchars($carro['modelo']) ?>" required>
        <input type="number" name="ano" value="<?= $carro['ano'] ?>" required>
        <input type="text" name="cor" value="<?= htmlspecialchars($carro['cor']) ?>" required>
        <button type="submit">Salvar</button>
    </form>
    <p><a href="carros.php">Cancelar</a></p>
</body>
</html>