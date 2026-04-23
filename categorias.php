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
    <title>Categorias - Pede agro</title>
    <link rel="icon" href="imagens/logo.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
    
</head>
<body class="bodycategoria">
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
        <div class="categorias">
            <div class="itensaltotitulo"> <p>Categorias</p> </div>
            <div class="tabela tabelamenor">
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
                <hr style="z-index: 2; width: 2px; background: #64A44D; position: relative; bottom: 0px;">
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>
             
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
               
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/petcare.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Farmácia e veterinaria</p>
                        </div>
                    </div>

                </div>
                <div class="unitabela unitabmaior">
                    <img src="imagens/categorias/farmer.jpg" alt="" style="width: 154px; height: 154px;">
                    <div class="caixainfo menor center">  
                        <div style="display: flex;">
                            <p style="color: #64A44D;font-size: 24px;">Adubos</p>
                        </div>
                    </div>

                </div>            
                
                <hr style="
                position: relative;
                height: 700px;
                bottom: 564px;
                width: 2px;
                background: #b7b7b7;
                border: none;
                z-index: 1;">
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
