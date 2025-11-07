<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'menu_formulario';
$conn = new mysqli($host, $user, $pass, $db);

$id = $_GET['id'] ?? 0;

// Atualiza dados se o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $mensagem = $_POST['mensagem'];

    $sql = "UPDATE contatos SET nome=?, email=?, celular=?, mensagem=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $nome, $email, $celular, $mensagem, $id);
    $stmt->execute();

    header("Location: listar.php");
    exit;
}

// Busca os dados do contato
$result = $conn->query("SELECT * FROM contatos WHERE id=$id");
$contato = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Cadastro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-weight: bold;
      margin-top: 10px;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      font-size: 14px;
    }

    textarea {
      resize: vertical;
      height: 80px;
    }

    button {
      width: 100%;
      background: #007bff;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 5px;
      font-size: 16px;
      margin-top: 20px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #0056b3;
    }

    .links {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .links a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
      transition: 0.3s;
    }

    .links a:hover {
      color: #0056b3;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Editar Cadastro</h2>

    <form method="post">
      <label for="nome">Nome:</label>
      <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($contato['nome']) ?>" required>

      <label for="email">Email:</label>
      <input type="email" name="email" id="email" value="<?= htmlspecialchars($contato['email']) ?>" required>

      <label for="celular">Celular:</label>
      <input type="text" name="celular" id="celular" value="<?= htmlspecialchars($contato['celular']) ?>">

      <label for="mensagem">Mensagem:</label>
      <textarea name="mensagem" id="mensagem"><?= htmlspecialchars($contato['mensagem']) ?></textarea>

      <button type="submit">Salvar Alterações</button>
    </form>

    <div class="links">
      <a href="listar.php">← Voltar à lista</a>
      <a href="formulario.html">🏠 Página inicial</a>
    </div>
  </div>

</body>
</html>