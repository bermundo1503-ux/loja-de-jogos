    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    require_once 'conn.php';

    $mensagem = '';
    $mensagem_tipo = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome_cliente = isset($_POST['nome_cliente']) ? trim($_POST['nome_cliente']) : null;
        $nome_jogo = isset($_POST['nome_jogo']) ? trim($_POST['nome_jogo']) : null;
        $quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : null;
        $preco_unitario = isset($_POST['preco_unitario']) ? floatval($_POST['preco_unitario']) : null;

        if ($nome_cliente && $nome_jogo && $quantidade && $preco_unitario !== null) {
            $sql = "INSERT INTO vendas_jogos (nome_cliente, nome_jogo, quantidade, preco_unitario, data_venda) 
                    VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssid", $nome_cliente, $nome_jogo, $quantidade, $preco_unitario);
                if ($stmt->execute()) {
                    $mensagem = "Venda adicionada com sucesso!";
                    $mensagem_tipo = "success";
                } else {
                    $mensagem = "Erro ao adicionar venda: " . $stmt->error;
                    $mensagem_tipo = "danger";
                }
                $stmt->close();
            } else {
                $mensagem = "⚠️ Erro na preparação da query.";
                $mensagem_tipo = "warning";
            }
        } else {
            $mensagem = "Preencha todos os campos corretamente.";
            $mensagem_tipo = "warning";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Vendas de Jogos</title>
        <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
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
                margin-top: 30px;
                color: #fff;
            }
            .main-card h5, .card h5 {
                color: #092423ff;
                font-weight: bold;
                letter-spacing: 1px;
            }
            .table {
                background: transparent;
                border-radius: 12px;
                overflow: hidden;
            }
            .table thead th {
                background: #7391ddff;
                color: #000202ff;
                font-weight: bold;
            }
            .table tbody tr {
                background: rgba(85, 62, 141, 0.53);
            }
            .table tbody tr:hover {
                background: rgba(0,255,247,0.07);
            }
            .btn-success, .btn-primary {
                border-radius: 25px;
                font-weight: bold;
                background: linear-gradient(90deg, #00fff7 0%, #071b1aff 100%);
                color: #222;
                border: none;
                box-shadow: 0 2px 8px rgba(0,255,247,0.15);
            }
            .btn-success:hover, .btn-primary:hover {
                background: linear-gradient(90deg, #2bb4a9ff 0%, #053836ff 100%);
                color: #fff;
            }
            .alert {
                border-radius: 15px;
                font-weight: 500;
                background: linear-gradient(90deg, #00fff7 0%, #00bfae 100%);
                color: #222;
                border: none;
            }
            .badge-info {
                background: #d0ff00ff;
                color: #222;
                font-weight: bold;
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

    <div class="container mt-4">
        <?php if ($mensagem): ?>
            <div class="alert alert-<?php echo $mensagem_tipo; ?> alert-dismissible fade show text-center" role="alert">
                <?php echo $mensagem; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
    </div>

    <main class="container p-4">
        <div class="row">
            <!-- Formulário -->
            <div class="col-md-4">
                <div class="main-card p-4">
                    <h5 class="text-center mb-4"><i class="fas fa-plus-circle"></i> Adicionar Nova Venda</h5>
                    <form action="adicionar_cliente.php" method="POST">
                        <div class="form-group">
                            <input type="text" name="nome_cliente" class="form-control" placeholder="Nome do Cliente" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="nome_jogo" class="form-control" placeholder="Nome do Jogo" required>
                        </div>
                        <div class="form-group">
                            <input type="number" name="quantidade" class="form-control" placeholder="Quantidade" min="1" required>
                        </div>
                        <div class="form-group">
                            <input type="number" step="0.01" name="preco_unitario" class="form-control" placeholder="Preço Unitário" min="0" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i> Adicionar Venda</button>
                    </form>
                </div>
            </div>
            <!-- /Formulário -->

            <!-- Tabela de Vendas -->
            <div class="col-md-8">
                <div class="main-card p-4">
                    <h5 class="text-center mb-4"><i class="fas fa-list"></i> Histórico de Vendas</h5>
                    <table class="table table-bordered table-hover text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Jogo</th>
                                <th>Qtd</th>
                                <th>Preço</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT id, nome_cliente, nome_jogo, quantidade, preco_unitario, data_venda 
                                    FROM vendas_jogos ORDER BY data_venda DESC";
                            $result = $conn->query($query);
                            if ($result && $result->num_rows > 0){
                                while($row = $result->fetch_assoc()){
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['nome_cliente']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nome_jogo']); ?></td>
                                        <td><?php echo $row['quantidade']; ?></td>
                                        <td><span class="badge badge-info">R$ <?php echo number_format($row['preco_unitario'], 2, ',', '.'); ?></span></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['data_venda'])); ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>Nenhuma venda encontrada!</td></tr>";
                            }
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <a href="index.php" class="btn btn-primary">&larr; Voltar para o Início</a>
                </div>
            </div>
            <!-- /Tabela de Vendas -->
        </div>
    </main>

    <!-- BOOTSTRAP 4 SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
        //timer para sumir a mensagem
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 2000);
    </script>
    <!-- Font Awesome para ícones -->
    <script src="https://kit.fontawesome.com/4e5b2b7e8a.js" crossorigin="anonymous"></script>
    </body>
    </html>
