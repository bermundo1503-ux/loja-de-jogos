<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" crossorigin="anonymous">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: #fff;
        }
        .main-card, .card {
            background: rgba(30, 30, 60, 0.97);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            color: #fff;
        }
        .main-card h3, .card h3 {
            color: #00fff7;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .btn-success, .btn-primary {
            border-radius: 25px;
            font-weight: bold;
            background: linear-gradient(90deg, #00fff7 0%, #00bfae 100%);
            color: #222;
            border: none;
            box-shadow: 0 2px 8px rgba(0,255,247,0.15);
        }
        .btn-success:hover, .btn-primary:hover {
            background: linear-gradient(90deg, #00bfae 0%, #00fff7 100%);
            color: #fff;
        }
        .alert {
            border-radius: 15px;
            font-weight: 500;
            background: linear-gradient(90deg, #00fff7 0%, #00bfae 100%);
            color: #222;
            border: none;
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
        a.text-secondary {
            color: #00fff7 !important;
            font-weight: bold;
        }
        a.text-secondary:hover {
            color: #00bfae !important;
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
    <div class="container">
    <!--session mensagem -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show mt-3" role="alert">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
            ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    <!--session mensagem -->

        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-body mt-5">
                    <h3 class="text-center">Login</h3>
                    <form action="authenticate.php" method="POST">
                        <div class="form-group">
                            <input type="email" name="email" id="email" class="form-control"
                                   placeholder="exemplo@email.com" required>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="********" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="register.php" class="text-secondary">Cadastre-se</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
        }, 1500);
    </script>
</body>
</html>