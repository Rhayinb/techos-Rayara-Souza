<?php
require_once 'verificar.php';
require_once 'conexao.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $conn->prepare("DELETE FROM ordens_servico WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        // Em caso de erro, redireciona com aviso (opcional)
        header("Location: os_listar.php?erro=1");
        exit;
    }
}

header("Location: os_listar.php");
exit;