<?php

require_once 'header.php';

$id = $_GET['id'];
$stmt = $db->prepare("DELETE FROM carros WHERE id = ?");
$stmt->execute([$id]);

header("Location: carros.php");