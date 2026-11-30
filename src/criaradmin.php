<?php
require_once 'conexao.php';

$nome = "Administrador TechOS";
$email = "admin@techos.com";
$senhaPura = "123456";

// Gera o hash seguro para a senha '123456'
$senhaHash = password_hash($senhaPura, PASSWORD_DEFAULT);

try {
    // Insere ou atualiza o admin caso já exista
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)
            ON DUPLICATE KEY UPDATE senha = :senha";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senhaHash
    ]);

    echo "<h3>Usuário Administrador criado/atualizado com sucesso!</h3>";
    echo "<p>E-mail: <strong>admin@techos.com</strong></p>";
    echo "<p>Senha: <strong>123456</strong></p>";
    echo "<br><a href='login.php'>Ir para a Página de Login</a>";

} catch (PDOException $e) {
    echo "Erro ao criar usuário: " . $e->getMessage();
}
?>