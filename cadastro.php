<?php
session_start();
// pra conectar com o banco de dados
require_once 'conecxao.php';

$feedback = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Filtra e coleta dados do POST
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? ''; // Senha bruta
    $foto = filter_input(INPUT_POST, 'foto', FILTER_SANITIZE_URL); 
    
    // Valores padrão se caso os campos estejam vazios ou inválidos
    if (!$nome || !$email || !$password) {
        $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Preencha todos os campos obrigatórios.</div>';
    } else {
        
       
        // Esta é a parte mais importante para a segurança nunca salvar a senha bruta
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // valor padrao do bagulho
        $foto = $foto ?: 'imagens/logofotter.jpg';

        try {
            // 3. Verifica se o email já está cadastrado
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
            $stmt_check->execute([$email]);
            $count = $stmt_check->fetchColumn();

            if ($count > 0) {
                // Email já existe
                $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Este email já está cadastrado. Tente outro.</div>';
            } else {
                $sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES (?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                
                $stmt->execute([$nome, $email, $hashed_password, $foto]);
                
                $feedback = '<div style="color: green; text-align: center; margin-bottom: 10px;">Cadastro realizado com sucesso! Redirecionando para o login...</div>';
                
                // Redirecionamento após o cadastro
                header("Refresh: 3; url=login.php");
                exit;
            }

        } catch (PDOException $e) {
            // Captura erros de banco de dados exibe o erro
            $feedback = '<div style="color: red; text-align: center; margin-bottom: 10px;">Erro ao cadastrar: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Pede agro</title>
    <link rel="icon" href="imagens/logo.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        /* CSS REPLICADO DO LOGIN.PHP */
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
            border-radius: 10px;
            overflow: hidden;
        }
        .loginspace{
            text-align: start;
            color: #333;
            display: flex;
            flex-direction: column;
            gap: 15px; /* Reduzido o gap para caber mais campos */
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
            margin-top: 10px;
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
            background-color: #FFFFFF;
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
            <form class="loginspace" action="cadastro.php" method="POST">
                <?= $feedback ?>
                <div>
                <h1>Bem vindo ao Pedeagro!</h1>
                <h1><strong>Crie sua conta</strong></h1>
                </div>
                
                <div>
                    <label for="nome">Nome Completo</label> <br>
                    <input type="text" class="logininterac" name="nome" id="nome" placeholder="Insira seu nome" required>
                </div>
                
                <div>
                    <label for="email">Email</label> <br>
                    <input type="email" class="logininterac" name="email" id="email" placeholder="Insira seu Email" required>
                </div>
                
                <div>
                    <label for="password">Senha</label> <br>
                    <input type="password" class="logininterac" name="password" id="password" placeholder="Crie uma senha" required>
                </div>

                <div>
                    <label for="foto">URL da Imagem de Perfil (Opcional)</label> <br>
                    <input type="text" class="logininterac" name="foto" id="foto" value="imagens/logofotter.jpg" placeholder="Link da sua foto (ex: imagens/perfil.jpg)">
                </div>

                <div class="centralizado">
                    <input id="confirma" type="submit" class="loginsbutton" value="Cadastrar">
                    <p>Já possui uma conta? <span><a href="login.php">Fazer Login</a></span></p>
                </div>
            
            </form>
        </div>
    </Div>  
</body>
</html>