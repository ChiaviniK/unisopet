<?php
include "conexao.php";

$id_pet = $_GET['id'];
$pet = $conn->query("SELECT * FROM pets WHERE id_pet = $id_pet")->fetch_assoc();
$vacinas = $conn->query("SELECT * FROM vacinas");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO carteirinha (id_pet, id_vacina, data_aplicacao, proxima_dose, veterinario) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $id_pet, $_POST['id_vacina'], $_POST['data_aplicacao'], $_POST['proxima_dose'], $_POST['veterinario']);
    $stmt->execute();
    $stmt->close();
}

$registros = $conn->query("
    SELECT c.*, v.nome_vacina 
    FROM carteirinha c
    JOIN vacinas v ON c.id_vacina = v.id_vacina
    WHERE c.id_pet = $id_pet
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Carteirinha - <?php echo $pet['nome']; ?></title>
</head>
<body>
<h2>Carteirinha de <?php echo $pet['nome']; ?></h2>

<table border="1">
<tr><th>Vacina</th><th>Data Aplicação</th><th>Próxima Dose</th><th>Veterinário</th></tr>
<?php while ($row = $registros->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['nome_vacina']; ?></td>
    <td><?php echo $row['data_aplicacao']; ?></td>
    <td><?php echo $row['proxima_dose']; ?></td>
    <td><?php echo $row['veterinario']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Registrar Nova Vacina</h3>
<form method="POST">
    Vacina:
    <select name="id_vacina">
        <?php while ($v = $vacinas->fetch_assoc()): ?>
            <option value="<?php echo $v['id_vacina']; ?>"><?php echo $v['nome_vacina']; ?></option>
        <?php endwhile; ?>
    </select><br>
    Data Aplicação: <input type="date" name="data_aplicacao"><br>
    Próxima Dose: <input type="date" name="proxima_dose"><br>
    Veterinário: <input name="veterinario"><br>
    <button type="submit">Registrar</button>
</form>

<a href="pets.php">⬅ Voltar</a>
</body>
</html>
