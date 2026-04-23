<?php
session_start();

require_once 'conecxao.php';

$feedback = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Filtra e coleta dados do POST
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (!$email || !$password) {
        $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Preencha email e senha.</div>';
    } else {
        try {
          
            $sql = "SELECT id, nome, email, senha, foto FROM usuarios WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(); // Tenta buscar a linha do usuário

            if ($usuario) {
                // Compara a senha enviada com o hash salvo no banco de dados
                if (password_verify($password, $usuario['senha'])) {
                    
                    //Cria as variáveis de sessão pra funfar
                    $_SESSION['user_id'] = $usuario['id'];
                    $_SESSION['user_name'] = $usuario['nome'];
                    $_SESSION['user_email'] = $usuario['email'];
                    $_SESSION['user_photo'] = $usuario['foto'];
                    
                    
                    header("Location: inicio.php");
                    exit;

                } else {
                    // Senha incorreta
                    $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Senha incorreta.</div>';
                }
            } else {
                // Usuário não encontrado
                $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Email não encontrado.</div>';
            }

        } catch (PDOException $e) {
            $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Erro no banco de dados: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pede agro</title>
    <style>
        body{
            font-family: "Poppins", sans-serif;
            width: 100vw; 
            height: 100vh;
            background-color: #64A44D;
            text-align: center;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .imglog{
            width: 810px;
            height: 810px;
            object-fit: cover;
        }
        .contlogin{
            display: flex;
            flex-direction: row;
            align-items: center; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            background-color: #64a44d;
            border-radius: 10px;
            overflow: hidden;
        }
        .loginspace{
            text-align: start;
            color: #333;
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 40px;
            background-color: #64A44D;
            color: white;
        }

        .loginsbutton{
            background: #B0D13C;
            width: 100%;
            height: 40px;
            padding: 10px 16px;
            gap: 8px;
            border-radius: 10px;
            border: none;
            color: white;
            font-size: 20px;
            font-weight: 600;
            line-height: 120%;
            cursor: pointer;
        }
        .loginsbutton:hover{
            background-color: #99b633;
        }

        .loginspace h1{
            font-family: "Poppins", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size: 32px;
            line-height: 120%;
            letter-spacing: -1%;
            margin: 0;
        }
        .loginspace label{
            font-family: "Poppins", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size: 16px;
            line-height: 120%;
            letter-spacing: -1%;
            vertical-align: middle;
        }
        .loginspace a{
            color: #B0D13C;
            text-decoration: none;
            font-weight: 600;
        }
        .logininterac{
            width: 90%;
            height: 40px;
            padding: 0 16px;
            gap: 8px;
            border-radius: 10px;
            border: none;
            background-color: #ffffffff;
            margin-top: 5px;
        }
        .centralizado{
            text-align: center;
            width: 100%;
        }
    </style>
</head>
<body>
    
    <Div class="contlogin">
        <div>
            <img src="imagens/logologin.jpg" alt="Ilustração agrícola" class="imglog">
        </div>
        <div>
            <?= $feedback ?>

            <form class="loginspace" action="login.php" method="POST">
                <div>
                <h1>Bem vindo ao Pedeagro!</h1>
                <h1><strong>Faça seu login</strong></h1>
                </div>
                
                <div>
                    <label for="email">Email</label> <br>
                    <input type="email" class="logininterac" name="email" id="email" placeholder="Insira seu Email" required>
                </div>
                
                <div>
                    <label for="password">Senha</label> <br>
                    <input type="password" class="logininterac" name="password" id="password" placeholder="Insira sua senha" required>
                </div>

                <div class="centralizado">
                <input id="confirma" type="submit" class="loginsbutton" value="Entrar">
                <p>Ainda nâo possui uma conta? <span><a href="cadastro.php">Cadastre-se</a></span></p>
                </div>
                
            </form>
        </div>
    </Div>
    
</body>
</html>