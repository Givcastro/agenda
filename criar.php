<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Cadastrar Funcionário</title>
</head>
<body>
    <h1>Cadastrar Funcionário</h1>
    <form action="salvar.php" method="POST">
        <label>Nome: <input type="text" name="nome" required maxlength="100" /></label><br><br>
        <label>Telefone: <input type="text" name="telefone" required maxlength="20" /></label><br><br>
        <label>E-mail: <input type="email" name="email" required maxlength="120" /></label><br><br>
        <label>Cargo: <input type="text" name="cargo" required maxlength="60" /></label><br><br>
        <label>Turno:
            <select name="turno" required>
                <option value="">--Selecione--</option>
                <option value="Manhã">Manhã</option>
                <option value="Tarde">Tarde</option>
                <option value="Noite">Noite</option>
            </select>
        </label><br><br>
        <button type="submit">Salvar</button>
        <a href="index.php"><button type="button">Voltar</button></a>
    </form>
</body>
</html>
