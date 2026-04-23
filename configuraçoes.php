<?php
session_start();
require_once 'conecxao.php';
$is_logged_in = isset($_SESSION['user_id']);

// Dados do usuário logado (armazenados na sessão)

$nome_usuario = $is_logged_in ? ($_SESSION['user_name'] ?? 'Usuário') : 'Não logado';
$foto_perfil = $is_logged_in ? ($_SESSION['user_photo'] ?? 'imagens/logofotter.jpg') : 'imagens/logofotter.jpg';

$perfil_display = $is_logged_in ? 'flex' : 'none'; 
$buttons_display = $is_logged_in ? 'none' : 'flex';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuraçoes - Pede agro</title>
    <link rel="icon" href="imagens/logo.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
    
</head>
<body class="bodyconfiguracoes">
      <header>
        <div class="hug">
            <a href="inicio.php"><img class="logo" src="imagens/logo.png" alt=""></a>

            <div>
            <svg id="iconepesq" width="24" height="24" viewBox="0 0 24 24" style="position: absolute; top:16px; left:131px" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_33_42)">
            <path d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="#737373"/>
            </g>
            <defs><clipPath id="clip0_33_42"><rect width="24" height="24" fill="white"/></clipPath>
            </defs>
            </svg>
            <input class="pesqheader" type="text" placeholder= "Pesquise por produto, serviço ou loja">
            </div>

            <div class="localheader">
                <script>
                    function ajustarLarguraInput() {
                        const local = document.getElementById("local");
                        const valorlocal = local.value;
                        const lupa = document.getElementById("iconepesq");
                        if (valorlocal != "") {
                            local.style.width = "180px";
                            lupa.style.left = "77px"
                        } else {
                            local.style.width = "67px";
                            lupa.style.left = "131px"
                        }
                    }
                </script>

                    <label for="local"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                    style="width: 22px; color: #000000;position: absolute;">
                    <path fill-rule="evenodd" 
                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"clip-rule="evenodd"/>
                    </svg></label>
                    <input id="local" oninput="ajustarLarguraInput()" class="textpesq" list="localvalues" name="Local" placeholder="Local" style="padding: 0 0 0 20px;width: 67px;height: 24px;border: none;">                        
                    <DATALIST ID="localvalues">
                        <OPTION VALUE="Rua das Laranjeiras n° 100">Rua das Laranjeiras n° 100</option>
                    </DATALIST>  
            </div>
            <div class="linksheader">
                <div class="localheader">
                <a href="categorias.php">Categorias</a>
                <a href="meus-pedidos.php">Meus Pedidos</a>
                <a href="configuraçoes.php">Configuraçoes</a>
                </div>
              <div class="buttonsheader">
                    <div class="buttonsheader">
                    <div id="buttons" style="display: <?php echo $buttons_display; ?>; gap:8px">
                        <a href="cadastro.php"><button class="button1">Cadastrar-Se</button></a>
                        <a href="login.php"><button class="button2">Fazer Login</button></a>
                    </div>
                    
                    <div id="perfil" style="display: <?php echo $perfil_display; ?>; gap: 16px; align-items: center;">
                        
                        <h1 style="color: #64A44D; font-size: 16px; font-weight: 500; margin: 0; white-space: nowrap;">
                            <?php echo htmlspecialchars($nome_usuario); ?>
                        </h1>
                        
                       
                        <img src="<?php echo htmlspecialchars($foto_perfil); ?>" 
                             style="width: 50px; height: 50px; border-radius: 25px; object-fit: cover;" 
                             alt="Foto de Perfil"
                             onerror="this.onerror=null; this.src='https://placehold.co/50x50/aaaaaa/ffffff?text=PF';"
                        ></div>
                    </div>
                </div>
            </div>
            
        </div>
    </header>
    <article>
        <div class="menuconfig">
            <div style="text-align: center;">
                <img src="imagens/logologin.jpg" alt="" style="width:248px; height: 248px;">
                <h1 style="font-size: 20px; color: #64A44D;"><?php echo htmlspecialchars($nome_usuario); ?></h1>
                <div style="justify-content: center;display: <?php echo $perfil_display; ?>">
                <a href="logout.php"><button class="button2">logout</button></a>
                </div>
               
            </div>
            <div class="butonsmenu">
                <button class="botoesdomenu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"  fill="currentColor"  
                    style="width: 32px; color:#737373;;position: relative; top: 10px; padding: 0 0 0 7px;">
                    <path fill-rule="evenodd" 
                    d="M5.13333 20.1333C6.26667 19.2667 7.53333 18.5833 8.93333 18.0833C10.3333 17.5833 11.8 17.3333 13.3333 17.3333C14.8667 17.3333 16.3333 17.5833 17.7333 18.0833C19.1333 18.5833 20.4 19.2667 21.5333 20.1333C22.3111 19.2222 22.9167 18.1889 23.35 17.0333C23.7833 15.8778 24 14.6444 24 13.3333C24 10.3778 22.9611 7.86111 20.8833 5.78333C18.8056 3.70556 16.2889 2.66667 13.3333 2.66667C10.3778 2.66667 7.86111 3.70556 5.78333 5.78333C3.70556 7.86111 2.66667 10.3778 2.66667 13.3333C2.66667 14.6444 2.88333 15.8778 3.31667 17.0333C3.75 18.1889 4.35556 19.2222 5.13333 20.1333ZM13.3333 14.6667C12.0222 14.6667 10.9167 14.2167 10.0167 13.3167C9.11667 12.4167 8.66667 11.3111 8.66667 10C8.66667 8.68889 9.11667 7.58333 10.0167 6.68333C10.9167 5.78333 12.0222 5.33333 13.3333 5.33333C14.6444 5.33333 15.75 5.78333 16.65 6.68333C17.55 7.58333 18 8.68889 18 10C18 11.3111 17.55 12.4167 16.65 13.3167C15.75 14.2167 14.6444 14.6667 13.3333 14.6667ZM13.3333 26.6667C11.4889 26.6667 9.75555 26.3167 8.13333 25.6167C6.51111 24.9167 5.1 23.9667 3.9 22.7667C2.7 21.5667 1.75 20.1556 1.05 18.5333C0.35 16.9111 0 15.1778 0 13.3333C0 11.4889 0.35 9.75555 1.05 8.13333C1.75 6.51111 2.7 5.1 3.9 3.9C5.1 2.7 6.51111 1.75 8.13333 1.05C9.75555 0.35 11.4889 0 13.3333 0C15.1778 0 16.9111 0.35 18.5333 1.05C20.1556 1.75 21.5667 2.7 22.7667 3.9C23.9667 5.1 24.9167 6.51111 25.6167 8.13333C26.3167 9.75555 26.6667 11.4889 26.6667 13.3333C26.6667 15.1778 26.3167 16.9111 25.6167 18.5333C24.9167 20.1556 23.9667 21.5667 22.7667 22.7667C21.5667 23.9667 20.1556 24.9167 18.5333 25.6167C16.9111 26.3167 15.1778 26.6667 13.3333 26.6667Z" fill="#737373"/>
                    </svg>Perfil</button>
                <button class="botoesdomenu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19 26"  fill="currentColor"  
                    style="width: 19px; color:#737373;;position: relative; top: 10px; padding: 0px 9px 4px 10px;">
                    <path fill-rule="evenodd" 
                     d="M9.33333 0C4.17333 0 0 4.17333 0 9.33333C0 14.8933 5.89333 22.56 8.32 25.48C8.85333 26.12 9.82667 26.12 10.36 25.48C12.7733 22.56 18.6667 14.8933 18.6667 9.33333C18.6667 4.17333 14.4933 0 9.33333 0ZM9.33333 12.6667C7.49333 12.6667 6 11.1733 6 9.33333C6 7.49333 7.49333 6 9.33333 6C11.1733 6 12.6667 7.49333 12.6667 9.33333C12.6667 11.1733 11.1733 12.6667 9.33333 12.6667Z" fill="#737373"/>
                    </svg>Endereços</button>
                <button class="botoesdomenu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"  fill="currentColor"  
                    style="width: 32px; color:#737373;;position: relative; top: 10px; padding: 0 0 0 7px;">
                    <path fill-rule="evenodd" 
                    d="M5.13333 20.1333C6.26667 19.2667 7.53333 18.5833 8.93333 18.0833C10.3333 17.5833 11.8 17.3333 13.3333 17.3333C14.8667 17.3333 16.3333 17.5833 17.7333 18.0833C19.1333 18.5833 20.4 19.2667 21.5333 20.1333C22.3111 19.2222 22.9167 18.1889 23.35 17.0333C23.7833 15.8778 24 14.6444 24 13.3333C24 10.3778 22.9611 7.86111 20.8833 5.78333C18.8056 3.70556 16.2889 2.66667 13.3333 2.66667C10.3778 2.66667 7.86111 3.70556 5.78333 5.78333C3.70556 7.86111 2.66667 10.3778 2.66667 13.3333C2.66667 14.6444 2.88333 15.8778 3.31667 17.0333C3.75 18.1889 4.35556 19.2222 5.13333 20.1333ZM13.3333 14.6667C12.0222 14.6667 10.9167 14.2167 10.0167 13.3167C9.11667 12.4167 8.66667 11.3111 8.66667 10C8.66667 8.68889 9.11667 7.58333 10.0167 6.68333C10.9167 5.78333 12.0222 5.33333 13.3333 5.33333C14.6444 5.33333 15.75 5.78333 16.65 6.68333C17.55 7.58333 18 8.68889 18 10C18 11.3111 17.55 12.4167 16.65 13.3167C15.75 14.2167 14.6444 14.6667 13.3333 14.6667ZM13.3333 26.6667C11.4889 26.6667 9.75555 26.3167 8.13333 25.6167C6.51111 24.9167 5.1 23.9667 3.9 22.7667C2.7 21.5667 1.75 20.1556 1.05 18.5333C0.35 16.9111 0 15.1778 0 13.3333C0 11.4889 0.35 9.75555 1.05 8.13333C1.75 6.51111 2.7 5.1 3.9 3.9C5.1 2.7 6.51111 1.75 8.13333 1.05C9.75555 0.35 11.4889 0 13.3333 0C15.1778 0 16.9111 0.35 18.5333 1.05C20.1556 1.75 21.5667 2.7 22.7667 3.9C23.9667 5.1 24.9167 6.51111 25.6167 8.13333C26.3167 9.75555 26.6667 11.4889 26.6667 13.3333C26.6667 15.1778 26.3167 16.9111 25.6167 18.5333C24.9167 20.1556 23.9667 21.5667 22.7667 22.7667C21.5667 23.9667 20.1556 24.9167 18.5333 25.6167C16.9111 26.3167 15.1778 26.6667 13.3333 26.6667Z" fill="#737373"/>
                    </svg>Formas de pagamento</button>
                <button class="botoesdomenu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 27 27"  fill="currentColor"  
                    style="width: 27px; color:#737373;;position: relative; top: 10px; padding: 0 5px 0 7px;">
                    <path fill-rule="evenodd" 
                    d="M9.73333 26.6667L9.2 22.4C8.91111 22.2889 8.63889 22.1556 8.38333 22C8.12778 21.8444 7.87778 21.6778 7.63333 21.5L3.66667 23.1667L0 16.8333L3.43333 14.2333C3.41111 14.0778 3.4 13.9278 3.4 13.7833V12.8833C3.4 12.7389 3.41111 12.5889 3.43333 12.4333L0 9.83333L3.66667 3.5L7.63333 5.16667C7.87778 4.98889 8.13333 4.82222 8.4 4.66667C8.66667 4.51111 8.93333 4.37778 9.2 4.26667L9.73333 0H17.0667L17.6 4.26667C17.8889 4.37778 18.1611 4.51111 18.4167 4.66667C18.6722 4.82222 18.9222 4.98889 19.1667 5.16667L23.1333 3.5L26.8 9.83333L23.3667 12.4333C23.3889 12.5889 23.4 12.7389 23.4 12.8833V13.7833C23.4 13.9278 23.3778 14.0778 23.3333 14.2333L26.7667 16.8333L23.1 23.1667L19.1667 21.5C18.9222 21.6778 18.6667 21.8444 18.4 22C18.1333 22.1556 17.8667 22.2889 17.6 22.4L17.0667 26.6667H9.73333ZM12.0667 24H14.7L15.1667 20.4667C15.8556 20.2889 16.4944 20.0278 17.0833 19.6833C17.6722 19.3389 18.2111 18.9222 18.7 18.4333L22 19.8L23.3 17.5333L20.4333 15.3667C20.5444 15.0556 20.6222 14.7278 20.6667 14.3833C20.7111 14.0389 20.7333 13.6889 20.7333 13.3333C20.7333 12.9778 20.7111 12.6278 20.6667 12.2833C20.6222 11.9389 20.5444 11.6111 20.4333 11.3L23.3 9.13333L22 6.86667L18.7 8.26667C18.2111 7.75556 17.6722 7.32778 17.0833 6.98333C16.4944 6.63889 15.8556 6.37778 15.1667 6.2L14.7333 2.66667H12.1L11.6333 6.2C10.9444 6.37778 10.3056 6.63889 9.71667 6.98333C9.12778 7.32778 8.58889 7.74444 8.1 8.23333L4.8 6.86667L3.5 9.13333L6.36667 11.2667C6.25556 11.6 6.17778 11.9333 6.13333 12.2667C6.08889 12.6 6.06667 12.9556 6.06667 13.3333C6.06667 13.6889 6.08889 14.0333 6.13333 14.3667C6.17778 14.7 6.25556 15.0333 6.36667 15.3667L3.5 17.5333L4.8 19.8L8.1 18.4C8.58889 18.9111 9.12778 19.3389 9.71667 19.6833C10.3056 20.0278 10.9444 20.2889 11.6333 20.4667L12.0667 24ZM13.4667 18C14.7556 18 15.8556 17.5444 16.7667 16.6333C17.6778 15.7222 18.1333 14.6222 18.1333 13.3333C18.1333 12.0444 17.6778 10.9444 16.7667 10.0333C15.8556 9.12222 14.7556 8.66667 13.4667 8.66667C12.1556 8.66667 11.05 9.12222 10.15 10.0333C9.25 10.9444 8.8 12.0444 8.8 13.3333C8.8 14.6222 9.25 15.7222 10.15 16.6333C11.05 17.5444 12.1556 18 13.4667 18Z" fill="#737373"/>
                    </svg>Configurações</button>
            </div>
        </div>
    </article>
    <footer>
        <div class="itensfotter">
            <div>
                <img src="imagens/logofotter.jpg" alt="" style="width: 96px;height: 96px;">
                <p>PedeAgro! O jeito mais fácil de cuidar do <br> seu negócio.</p>
            </div>
            <div style="display: flex;flex-direction: column; gap: 24px;">
                <h1>Pedeagro</h1>
                <div style="display: flex; flex-direction: row; gap: 56px;">
                    <div class="linkboxfotter">
                        <a href="">Quem somos</a>
                        <a href="">Termos de uso</a>
                        <a href="">Politica de cancelamento</a>
                        <a href="">Politica de privacidade</a>
                    </div>
                    <div class="linkboxfotter">
                        <a href="">Politica de cookies</a>
                        <a href="">Trabalhe Conosco</a>
                        <a href="">Central de ajuda</a>
                    </div>
                </div>
            </div>
            <div>
                <h1>Pague com</h1>
                <img src="imagens/Logos.png" alt="">
            </div>
        </div>

        <div style="padding: 0 80px;">
            <div style="justify-content: flex-end; align-items: center; display: flex; gap: 80px;">
                <h1>Fique por dentro de tudo</h1>
                <div style="display: flex; gap: 40px;">
                    <img src="imagens/icones/insta.png" alt="">
                    <img src="imagens/icones/tiktok.png" alt="">
                    <img src="imagens/icones/face.png" alt="">
                </div>
            </div>
            <hr>
            <div>
                <h6>PEDEAGRO LTDA | Av. Paulista, 7753 - Bela Vista, São Paulo - SP - CEP 09090-090 | CNPJ: 52.525.252/0001-55</h6>
            </div>
        </div>
    </footer>
</body>
</html>
