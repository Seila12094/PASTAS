<?php
// salvar_contato.php

$servername = "localhost";
$username = "root"; // padrão do XAMPP
$password = ""; // deixe vazio se não tiver senha
$dbname = "janeiro"; // substitua pelo nome do seu banco

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$celular = $_POST['celular'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

$sql = "INSERT INTO contatos (nome, email, celular, mensagem) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nome, $email, $celular, $mensagem);

if ($stmt->execute()) {
    echo "Mensagem enviada com sucesso!";
} else {
    echo "Erro ao salvar: " . $conn->error;
}

$stmt->close();
$conn->close();
?>