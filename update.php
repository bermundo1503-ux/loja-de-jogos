<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'conn.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : null;
        $nome_cliente = isset($_POST['nome_cliente']) ? trim($_POST['nome_cliente']) : null;
        $nome_jogo = isset($_POST['nome_jogo']) ? trim($_POST['nome_jogo']) : null;
        $quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : null;
        $preco_unitario = isset($_POST['preco_unitario']) ? floatval($_POST['preco_unitario']) : null;

        if ($id && $nome_cliente && $nome_jogo && $quantidade && $preco_unitario !== null) {
            $sql = "UPDATE vendas_jogos SET nome_cliente = ?, nome_jogo = ?, quantidade = ?, preco_unitario = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Erro ao preparar a consulta: " . $conn->error);
            }

            $stmt->bind_param("ssidi", $nome_cliente, $nome_jogo, $quantidade, $preco_unitario, $id);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Venda atualizada com sucesso!";
                $_SESSION['message_type'] = "success";
                header("Location: index.php");
                exit();
            } else {
                throw new Exception("Erro ao executar a atualização: " . $stmt->error);
            }

            $stmt->close();
        } else {
            throw new Exception("ID, nome do cliente, nome do jogo, quantidade ou preço inválidos.");
        }
    } else {
        throw new Exception("Método de requisição inválido.");
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
} finally {
    $conn->close();
}