<?php
session_start();
require_once 'conn.php';

// Verificação de login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Barra de pesquisa
$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
$vendas = [];
$sql = "SELECT * FROM vendas_jogos ";
if ($pesquisa !== '') {
    $pesquisa_sql = $conn->real_escape_string($pesquisa);
    $sql .= "WHERE nome_cliente LIKE '$pesquisa_sql' OR nome_jogo LIKE '$pesquisa_sql' ";
}
$sql .= "ORDER BY data_venda ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $vendas[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Jogos - Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootswatch/4.2.1/cyborg/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" crossorigin="anonymous">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: #fff;
        }
        .navbar {
            background: rgba(20, 20, 40, 0.95);
            border-radius: 0 0 20px 20px;
        }
        .main-card {
            background: rgba(30, 30, 60, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            margin-top: 40px;
        }
        .gamepad-img {
            width: 120px;
            margin: 0 auto 20px auto;
            display: block;
        }
        .table thead th {
            color: #00fff7;
        }
        .btn-custom {
            background: #00fff7;
            color: #222;
            border: none;
        }
        .btn-custom:hover {
            background: #00bfae;
            color: #fff;
        }
        .logout-btn {
            color: #fff;
            background: #e74c3c;
            border: none;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <img src="giphy.gif" alt="Gamepad" class="gamepad-img" style="width:60px;">
            <a class="navbar-brand ml-3" href="index.php" style="font-size:2rem; font-weight:bold;">Loja de Jogos</a>
            <div class="ml-auto">
                <form action="logout.php" method="POST" class="d-inline">
                    <button type="submit" class="btn logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if(isset($_SESSION['message_type'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['message']; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <div class="card main-card p-4">
            <img src="kcnb4lkkucfipej3ngqxm-scaled-e1674744655926 (1).jpeg" alt="Banner Loja de Jogos" class="img-fluid rounded mb-4" style="max-height:220px; object-fit:cover; width:100%;">
            <h2 class="text-center mb-4"><i class="fas fa-gamepad"></i> Vendas Recentes</h2>
            <form method="get" class="mb-4">
                <div class="input-group input-group-lg">
                    <input type="text" name="pesquisa" class="form-control" placeholder="Pesquisar por cliente ou jogo..." value="<?= htmlspecialchars($pesquisa) ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Pesquisar</button>
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-dark table-hover rounded">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Jogo</th>
                            <th>Quantidade</th>
                            <th>Preço Unitário</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($vendas) > 0): ?>
                            <?php foreach ($vendas as $venda): ?>
                                <tr>
                                    <td><?= $venda['id']; ?></td>
                                    <td><?= htmlspecialchars($venda['nome_cliente']); ?></td>
                                    <td><?= htmlspecialchars($venda['nome_jogo']); ?></td>
                                    <td><?= $venda['quantidade']; ?></td>
                                    <td>R$ <?= number_format($venda['preco_unitario'], 2, ',', '.'); ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($venda['data_venda'])); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $venda['id']; ?>" class="btn btn-sm btn-custom mr-1"><i class="fas fa-edit"></i></a>
                                        <a href="delete.php?id=<?= $venda['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta venda?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">Nenhuma venda registrada ainda.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-4">
                <a href="adicionar_cliente.php" class="btn btn-custom"><i class="fas fa-user-plus"></i> Adicionar Cliente</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 2000);
    </script>
</body>
</html>
<?php
// End of file  