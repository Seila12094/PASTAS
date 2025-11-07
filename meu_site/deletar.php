<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'menu_formulario';
$conn = new mysqli($host, $user, $pass, $db);

$id = $_GET['id'] ?? 0;
$conn->query("DELETE FROM contatos WHERE id=$id");
header("Location: listar.php");
exit;
?>