<?php
 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
 
 
require_once 'conn.php';
 
try {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM vendas_jogos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Venda apagada com sucesso!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erro ao apagar a venda!";
                $_SESSION['message_type'] = "danger";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Erro na preparação da consulta: " . $conn->error;
            $_SESSION['message_type'] = "danger";
        }
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['message'] = "ID da venda não fornecido.";
        $_SESSION['message_type'] = "danger";
        header("Location: index.php");
        exit();
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Erro: " . $e->getMessage();
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
} finally {
    $conn->close();
}