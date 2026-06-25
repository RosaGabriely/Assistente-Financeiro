<?php
// Dados para conectar no seu banco de dados
$host = "localhost";
$user = "root";
$password = "root"; 
$dbname = "dbassistant";

// Cria a conexão oficial do sistema
$conexao = mysqli_connect($host, $user, $password, $dbname);

// Se a conexão falhar, avisa o erro
if (!$conexao) {
    die("Erro ao conectar com o banco: " . mysqli_connect_error());
}
?>



