<?php
require 'db.php';

function validarTelefone($telefone) {
    return preg_match('/^[0-9+\-\(\)\s\.]+$/', $telefone);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $turno = $_POST['turno'] ?? '';

    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        die("ID inválido. <a href='index.php'>Voltar</a>");
    }

    if ($nome === '' || $telefone === '' || $email === '' || $cargo === '' || $turno === '') {
        die("Erro: Todos os campos são obrigatórios. <a href='editar.php?id=$id'>Voltar</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Erro: E-mail inválido. <a href='editar.php?id=$id'>Voltar</a>");
    }

    $turnos_validos = ['Manhã', 'Tarde', 'Noite'];
    if (!in_array($turno, $turnos_validos)) {
        die("Erro: Turno inválido. <a href='editar.php?id=$id'>Voltar</a>");
    }

    if (!validarTelefone($telefone)) {
        die("Erro: Telefone inválido. <a href='editar.php?id=$id'>Voltar</a>");
    }

    // Atualizar banco
    try {
        $sql = "UPDATE funcionarios SET nome = ?, telefone = ?, email = ?, cargo = ?, turno = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $telefone, $email, $cargo, $turno, $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) { // email duplicado
            die("Erro: E-mail já cadastrado. <a href='editar.php?id=$id'>Voltar</a>");
        }
        die("Erro ao atualizar: " . $e->getMessage() . " <a href='editar.php?id=$id'>Voltar</a>");
    }
} else {
    header('Location: index.php');
    exit;
}
