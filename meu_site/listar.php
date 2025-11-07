<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'menu_formulario';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$sql = "SELECT * FROM contatos ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Lista de Cadastros</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:hover {
      background: #f1f1f1;
    }
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      color: white;
    }
    .edit { background: #28a745; }
    .delete { background: #dc3545; }
  </style>
</head>
<body>

<h2>Lista de Cadastros</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Celular</th>
    <th>Mensagem</th>
    <th>Ações</th>
  </tr>

  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['nome']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['celular']) ?></td>
        <td><?= htmlspecialchars($row['mensagem']) ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>"><button class="btn edit">Editar</button></a>
          <a href="deletar.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja deletar?')"><button class="btn delete">Deletar</button></a>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="6">Nenhum registro encontrado.</td></tr>
  <?php endif; ?>

</table>

</body>
</html>