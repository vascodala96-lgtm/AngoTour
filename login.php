<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar se é login por formulário ou Google
    if (isset($_POST['email']) && isset($_POST['senha'])) {
        // Login por formulário
        $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
        $senha = trim($_POST['senha']);

        // Buscar usuário pelo email
        $query = "SELECT id, nome, senha, tipo FROM usuarios WHERE email = '$email'";
        $result = mysqli_query($conexao, $query);

        if (mysqli_num_rows($result) == 1) {
            $usuario = mysqli_fetch_assoc($result);

            // Verificar senha
            if (password_verify($senha, $usuario['senha'])) {
                // Login bem-sucedido
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $email;
                $_SESSION['usuario_tipo'] = $usuario['tipo'];

                // Atualizar último login
                $update_query = "UPDATE usuarios SET ultimo_login = NOW() WHERE id = " . $usuario['id'];
                mysqli_query($conexao, $update_query);

                // Redirecionar baseado no tipo
                if ($usuario['tipo'] == 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                // Senha incorreta
                echo "<script>alert('Email ou senha incorretos.'); window.location.href='login.html';</script>";
            }
        } else {
            // Email não encontrado
            echo "<script>alert('Email ou senha incorretos.'); window.location.href='login.html';</script>";
        }
    } elseif (isset($_POST['token'])) {
        // Login por Google (processar token)
        // Aqui você pode adicionar a lógica para processar o token JWT do Google
        // Por enquanto, redirecionar para dashboard ou index
        header('Location: index.php');
        exit();
    }
} else {
    // Se não for POST, mostrar a página de login (HTML)
    ?>
    <!DOCTYPE html>
    <html lang="pt">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AngoTour</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        height: 100vh;
        background: linear-gradient(135deg, #0a1f44, #1c3d73);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Card */
    .login-container {
        background: #fff;
        width: 350px;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        text-align: center;
    }

    /* Logo */
    .logo {
        font-size: 24px;
        font-weight: 600;
        color: #1c3d73;
        margin-bottom: 20px;
    }

    .input-group {
        margin-bottom: 15px;
        text-align: left;
    }

    .input-group label {
        font-size: 14px;
        color: #333;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
    }

    .input-group input:focus {
        border-color: #1c3d73;
    }

    .btn-login {
        width: 100%;
        padding: 10px;
        border: none;
        background: #1c3d73;
        color: white;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: #0a1f44;
    }

    .divider {
        margin: 20px 0;
        display: flex;
        align-items: center;
        font-size: 14px;
        color: #999;
    }

    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #ddd;
        margin: 0 10px;
    }

    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-google:hover {
        background: #f5f5f5;
    }

    .btn-google img {
        width: 20px;
    }

    .footer {
        margin-top: 15px;
        font-size: 13px;
    }

    .footer a {
        color: #1c3d73;
        text-decoration: none;
    }

    </style>
    </head>
    <body>

    <div class="login-container">

        <!-- Logo -->
        <div class="logo">
            AngoTour
        </div>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Digite seu email" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="btn-login">Entrar</button>
        </form>

        <div class="divider">ou</div>

        <!-- Botão Google -->
        <button class="btn-google" onclick="loginGoogle()">
            <img src="https://cdn-icons-png.flaticon.com/512/281/281764.png">
            Entrar com Google
        </button>

        <div class="footer">
            Não tem conta? <a href="cadastro.php">Criar conta</a>
        </div>
    </div>

    <script>
    function loginGoogle() {
        window.location.href = "google-login.php";
    }
    </script>

    </body>
    </html>
    <?php
}
?>