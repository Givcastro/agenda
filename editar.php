<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("ID inválido. <a href='index.php'>Voltar</a>");
}

// Buscar funcionário
$stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
$stmt->execute([$id]);
$func = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$func) {
    die("Funcionário não encontrado. <a href='index.php'>Voltar</a>");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Editar Funcionário</title>
</head>
<body>
    <h1>Editar Funcionário</h1>
    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($func['id']) ?>" />
        <label>Nome: <input type="text" name="nome" required maxlength="100" value="<?= htmlspecialchars($func['nome']) ?>" /></label><br><br>
        <label>Telefone: <input type="text" name="telefone" required maxlength="20" value="<?= htmlspecialchars($func['telefone']) ?>" /></label><br><br>
        <label>E-mail: <input type="email" name="email" required maxlength="120" value="<?= htmlspecialchars($func['email']) ?>" /></label><br><br>
        <label>Cargo: <input type="text" name="cargo" required maxlength="60" value="<?= htmlspecialchars($func['cargo']) ?>" /></label><br><br>
        <label>Turno:
            <select name="turno" required>
                <option value="">--Selecione--</option>
                <option value="Manhã" <?= $func['turno'] == 'Manhã' ? 'selected' : '' ?>>Manhã</option>
                <option value="Tarde" <?= $func['turno'] == 'Tarde' ? 'selected' : '' ?>>Tarde</option>
                <option value="Noite" <?= $func['turno'] == 'Noite' ? 'selected' : '' ?>>Noite</option>
            </select>
        </label><br><br>
        <button type="submit">Atualizar</button>
        <a href="index.php"><button type="button">Voltar</button></a>
    </form>
</body>
</html>
