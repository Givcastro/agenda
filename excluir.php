<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("ID inválido. <a href='index.php'>Voltar</a>");
}

try {
    $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    die("Erro ao excluir: " . $e->getMessage() . " <a href='index.php'>Voltar</a>");
}
