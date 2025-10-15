<?php
require 'db.php';

function validarTelefone($telefone) {
    // Permite dígitos, espaços, parênteses, +, - e .
    return preg_match('/^[0-9+\-\(\)\s\.]+$/', $telefone);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $turno = $_POST['turno'] ?? '';

    // Validar campos
    if ($nome === '' || $telefone === '' || $email === '' || $cargo === '' || $turno === '') {
        die("Erro: Todos os campos são obrigatórios. <a href='criar.php'>Voltar</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Erro: E-mail inválido. <a href='criar.php'>Voltar</a>");
    }

    $turnos_validos = ['Manhã', 'Tarde', 'Noite'];
    if (!in_array($turno, $turnos_validos)) {
        die("Erro: Turno inválido. <a href='criar.php'>Voltar</a>");
    }

    if (!validarTelefone($telefone)) {
        die("Erro: Telefone inválido. <a href='criar.php'>Voltar</a>");
    }

    // Inserir no banco
    try {
        $sql = "INSERT INTO funcionarios (nome, telefone, email, cargo, turno) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $telefone, $email, $cargo, $turno]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) { // código erro duplicate key
            die("Erro: E-mail já cadastrado. <a href='criar.php'>Voltar</a>");
        }
        die("Erro ao salvar: " . $e->getMessage() . " <a href='criar.php'>Voltar</a>");
    }
} else {
    header('Location: criar.php');
    exit;
}
