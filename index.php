<?php require 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Agenda de Funcionários</title></head>
<body>

<h2>Funcionários</h2>
<a href="criar.php">Cadastrar novo</a><br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Nome</th><th>Telefone</th><th>Email</th><th>Cargo</th><th>Turno</th><th>Ações</th>
    </tr>
<?php
$result = $mysqli->query("SELECT * FROM funcionarios ORDER BY criado_em DESC");

if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?=$row['id']?></td>
        <td><?=htmlspecialchars($row['nome'])?></td>
        <td><?=htmlspecialchars($row['telefone'])?></td>
        <td><?=htmlspecialchars($row['email'])?></td>
        <td><?=htmlspecialchars($row['cargo'])?></td>
        <td><?=$row['turno']?></td>
        <td>
            <a href="editar.php?id=<?=$row['id']?>">Editar</a> |
            <a href="excluir.php?id=<?=$row['id']?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </td>
    </tr>
<?php
    endwhile;
else:
    echo '<tr><td colspan="7">Nenhum funcionário cadastrado.</td></tr>';
endif;
?>
</table>
</body>
</html>
