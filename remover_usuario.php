<?php
session_start();
include 'conexao.php';

// Redireciona se não estiver logado (Segurança)
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Verifica se o ID foi enviado via POST e é um número válido
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && is_numeric($_POST['id'])) {
    
    $id_remover = $_POST['id'];
    
    // Usa Prepared Statement para evitar SQL Injection (Segurança)
    $sql = "DELETE FROM usuarios WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id_remover); // 'i' indica que é um integer
        
        if ($stmt->execute()) {
            // Sucesso: Redireciona de volta para o painel admin
            header("Location: admin.php?status=removido");
            exit;
        } else {
            // Erro na execução
            header("Location: admin.php?status=erro_bd");
            exit;
        }
    } else {
        // Erro na preparação da consulta
        header("Location: admin.php?status=erro_preparacao");
        exit;
    }
} else {
    // Acesso direto ou ID inválido
    header("Location: admin.php");
    exit;
}
?>