<?php
// Configuração de Conexão com Banco de Dados TechOS via PDO
$host = "localhost";
$dbname = "techos";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cria o banco de dados caso ele não exista
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $conn->exec("USE `$dbname`;");

    // Opcional: print para teste local (pode remover depois)
    // echo "Conexão com o banco de dados realizada com sucesso!";

} catch (PDOException $e) {
    echo "Erro na conexão com o banco de dados: " . $e->getMessage();
    exit();
}
?>