<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO pets (nome, especie, raca, data_nascimento, tutor_nome, tutor_contato) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $_POST['nome'], $_POST['especie'], $_POST['raca'], $_POST['data_nascimento'], $_POST['tutor_nome'], $_POST['tutor_contato']);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM pets");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pets</title>
</head>
<body>
<h2>Pets Cadastrados</h2>
<ul>
<?php while ($pet = $result->fetch_assoc()): ?>
    <li><?php echo $pet['nome']; ?> - <a href="carteirinha.php?id=<?php echo $pet['id_pet']; ?>">Ver Carteirinha</a></li>
<?php endwhile; ?>
</ul>

<h3>Cadastrar Novo Pet</h3>
<form method="POST">
    Nome: <input name="nome"><br>
    Espécie: <input name="especie"><br>
    Raça: <input name="raca"><br>
    Data Nascimento: <input type="date" name="data_nascimento"><br>
    Nome Tutor: <input name="tutor_nome"><br>
    Contato Tutor: <input name="tutor_contato"><br>
    <button type="submit">Cadastrar</button>
</form>

<a href="index.php">⬅ Voltar</a>
</body>
</html>
