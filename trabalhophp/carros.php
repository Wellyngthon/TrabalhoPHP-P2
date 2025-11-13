<?php

require_once 'header.php';


$carros = $db->query("SELECT * FROM carros ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Carros</title>
</head>
<body>
    <h2>Lista de Carros</h2>
    <a href="carro_novo.php">+ Novo Carro</a>
    <table>
        <tr>
            <th>ID</th><th>Marca</th><th>Modelo</th><th>Ano</th><th>Cor</th><th>Ações</th>
        </tr>
        <?php foreach ($carros as $carro): ?>
        <tr>
            <td><?= $carro['id'] ?></td>
            <td><?= htmlspecialchars($carro['marca']) ?></td>
            <td><?= htmlspecialchars($carro['modelo']) ?></td>
            <td><?= $carro['ano'] ?></td>
            <td><?= htmlspecialchars($carro['cor']) ?></td>
            <td>
                <a href="carro_editar.php?id=<?= $carro['id'] ?>">Editar</a> |
                <a href="carro_excluir.php?id=<?= $carro['id'] ?>" onclick="return confirm('Excluir este carro?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="dashboard.php">Voltar</a></p>
</body>
</html>