<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'menu_formulario';
$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $mensagem = $_POST['mensagem'];

    $sql = "INSERT INTO contatos (nome, email, celular, mensagem) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nome, $email, $celular, $mensagem);
    $stmt->execute();

    // Resposta simples (sem HTML)
    http_response_code(200);
    exit;
}
?>