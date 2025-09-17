<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'conn.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id) {
    echo "ID da tarefa não fornecido!";
    $_SESSION['message'] = "ID da tarefa não fornecido!";
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
}

try {
    $sql = "SELECT * FROM vendas_jogos WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $venda = $result->fetch_assoc();
        } else {
            echo "Venda não encontrada!";
            exit();
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Erro ao preparar a consulta!";
        $_SESSION['message_type'] = "danger";
        header("Location: index.php");
        throw new Exception("Erro ao preparar a consulta: " . $conn->error);
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
    exit();
} finally {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <title>Editar Venda</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" crossorigin="anonymous">
    <style>
        body {
            background: linear-gradient(135deg, #2a2a49ff 0%, #2246a8ff 100%);
            min-height: 100vh;
            color: #fff;
        }
        .main-card, .card {
            background: rgba(82, 82, 160, 0.97);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(14, 16, 37, 0.37);
            margin-top: 40px;
            color: #fff;
        }
        .main-card h5, .card h5 {
            color: #092423ff;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .btn-success, .btn-primary, .btn-danger {
            border-radius: 25px;
            font-weight: bold;
            background: linear-gradient(90deg, #00fff7 0%, #071b1aff 100%);
            color: #222;
            border: none;
            box-shadow: 0 2px 8px rgba(0,255,247,0.15);
        }
        .btn-success:hover, .btn-primary:hover, .btn-danger:hover {
            background: linear-gradient(90deg, #2bb4a9ff 0%, #053836ff 100%);
            color: #fff;
        }
        .form-control {
            border-radius: 20px;
            background: #222a3f;
            color: #fff;
            border: 1px solid #00fff7;
        }
        .form-control:focus {
            border-color: #00bfae;
            box-shadow: 0 0 0 0.2rem rgba(0,255,247,.25);
            background: #1a1a2e;
            color: #fff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <img src="giphy.gif" alt="Gamepad" class="gamepad-img" style="width:60px;">
            <a class="navbar-brand ml-3" href="index.php" style="font-size:2rem; font-weight:bold;">Loja de Jogos</a>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="main-card p-4">
                    <h5 class="text-center mb-4"><i class="fas fa-edit"></i> Editar Venda</h5>
                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $venda['id']; ?>">
                        <div class="form-group">
                            <label for="nome_cliente">Nome do Cliente</label>
                            <input type="text" id="nome_cliente" name="nome_cliente" class="form-control" value="<?php echo htmlspecialchars($venda['nome_cliente']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="nome_jogo">Nome do Jogo</label>
                            <input type="text" id="nome_jogo" name="nome_jogo" class="form-control" value="<?php echo htmlspecialchars($venda['nome_jogo']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="quantidade">Quantidade</label>
                            <input type="number" id="quantidade" name="quantidade" class="form-control" min="1" value="<?php echo $venda['quantidade']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="preco_unitario">Preço Unitário</label>
                            <input type="number" step="0.01" id="preco_unitario" name="preco_unitario" class="form-control" min="0" value="<?php echo $venda['preco_unitario']; ?>" required>
                        </div>
                        <button class="btn btn-success btn-block" type="submit"><i class="fas fa-save"></i> Atualizar</button>
                        <a href="index.php" class="btn btn-danger btn-block"><i class="fas fa-times"></i> Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>
</body>
</html>
