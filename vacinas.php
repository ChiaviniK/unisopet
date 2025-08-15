<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO vacinas (nome_vacina, descricao) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['nome_vacina'], $_POST['descricao']);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM vacinas");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vacinas</title>
</head>
<body>
<h2>Vacinas Cadastradas</h2>
<ul>
<?php while ($vacina = $result->fetch_assoc()): ?>
    <li><?php echo $vacina['nome_vacina']; ?> - <?php echo $vacina['descricao']; ?></li>
<?php endwhile; ?>
</ul>

<h3>Cadastrar Nova Vacina</h3>
<form method="POST">
    Nome: <input name="nome_vacina"><br>
    Descrição: <textarea name="descricao"></textarea><br>
    <button type="submit">Cadastrar</button>
</form>

<a href="index.php">⬅ Voltar</a>
</body>
</html>
