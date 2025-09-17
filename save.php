<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'conn.php';

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome_cliente = isset($_POST['nome_cliente']) ? $_POST['nome_cliente'] : null;
        $nome_jogo = isset($_POST['nome_jogo']) ? $_POST['nome_jogo'] : null;
        $quantidade = isset($_POST['quantidade']) ? $_POST['quantidade'] : null;
        $preco_unitario = isset($_POST['preco_unitario']) ? $_POST['preco_unitario'] : null;

        if (!empty($nome_cliente) && !empty($nome_jogo) && !empty($quantidade) && !empty($preco_unitario)) {
            $sql = "INSERT INTO vendas_jogos (nome_cliente, nome_jogo, quantidade, preco_unitario, data_venda) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                throw new Exception("Erro ao preparar a consulta: " . $conn->error);
            }

            $stmt->bind_param("ssii", $nome_cliente, $nome_jogo, $quantidade, $preco_unitario);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Venda registrada com sucesso!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erro ao registrar a venda!";
                $_SESSION['message_type'] = "danger";
            }

            $stmt->close();
            header("Location: index.php");
            exit();
        } else {
            throw new Exception("Todos os campos do formulário são obrigatórios!");
        }
    } else {
        throw new Exception("Método de requisição inválido!");
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Erro: " . $e->getMessage();
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
} finally {
    $conn->close();
}