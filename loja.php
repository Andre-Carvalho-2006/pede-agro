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
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lojas - Pede agro</title>
    <link rel="icon" href="imagens/logo.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
    <script>
     function irParaProduto(botaoClicado){
      const caixaProduto = botaoClicado.closest('.caixa');

      const nome = caixaProduto.getAttribute('data-nome');
      const preco = caixaProduto.getAttribute('data-preco');
      const imagemSrc = caixaProduto.getAttribute('data-imagem');
      const loja = caixaProduto.getAttribute('data-loja');
      const lojaimg = caixaProduto.getAttribute('data-lojaimg');

      // Codifica os valores para que possam ser passados via URL
      const nomeCodificado = encodeURIComponent(nome);
      const precoCodificado = encodeURIComponent(preco);
      const imagemSrcCodificado = encodeURIComponent(imagemSrc);
      const lojacodificado = encodeURIComponent(loja) 
      const lojaimgcodificado = encodeURIComponent(lojaimg)            
      
      // Constrói o URL com os parâmetros
      const urlDestino = `produto.php?nome=${nomeCodificado}&preco=${precoCodificado}&imagem=${imagemSrcCodificado}&loja=${lojacodificado}&lojaimg=${lojaimgcodificado}`;
                                    
      // Redireciona o navegador
      window.location.href = urlDestino;
      }
    </script>
    
</head>
<body class="bodyloja">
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
        <div class="loja lojahorizontal">
            <div >
                <img src="imagens/adubaria.png" alt="" style="width: 260px; height: 260px;">
            </div>
            <div >
                    <h4 id="loja">Adubaria São Paulo</h4>
                    <div>
                        <p>Rua das Oliveiras n° 400,Jardim Campos - 4.7km</p>
                        <br>
                    </div>
                    <div class="cinza">
                        <p >Tempo estimado: 50 a 60 min</p>
                        <br>
                        <p >Taxa de entrega: R$ 30,00</p>
                    </div>
            </div>
        </div>
        <div class="itensalto">
            <div class="itensaltotitulo"> <p>Itens em promoção</p> </div>
            <div class="scroll">
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                data-lojaimg="imagens/shoplocal.jpg"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                data-lojaimg="imagens/adubaria.png"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
            </div>
            <div style="background-color: #ffffff;width: 1407px;height: 9px; position: absolute;top: 897px;"></div>
            <div style="background-color: #ffffff;width: 1407px;height: 9px; position: absolute;top: 910px;"></div>
        </div>
        
        <div class="servproximos" style="height: 1254px;">
            <div class="itensaltotitulo"> <p>Todos os itens</p>  </div>
            <div class="tabela tabelalojamenor">
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                data-lojaimg="imagens/shoplocal.jpg"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                data-lojaimg="imagens/adubaria.png"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                data-lojaimg="imagens/shoplocal.jpg"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                data-lojaimg="imagens/adubaria.png"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoAdubo" 
                data-nome="Adubo Natural" 
                data-preco="R$ 120,00" 
                data-imagem="imagens/adubo.jpg"
                data-loja="Adubaria São Paulo"
                id="produto-123">
                    <img src="imagens/adubo.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Adubaria São Paulo</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 30,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Adubo Natural</p> </div>
                        <div style="display: flex;">
                            <p>4.7Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 120,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
                <div class="caixa" id="produtoSementes"
                data-nome="Ração Bovina" 
                data-preco="R$ 85,00"
                data-imagem="imagens/sementes.jpg"
                data-loja="Loja Vet São Miguel"
                id="produto-321">
                    <img src="imagens/sementes.jpg" alt="" style="width: 255px; height: 256px;border-radius: 16px;">
                    <div class="caixainfo">  
                        <div style="display: flex;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="currentColor"  
                            style="width: 16px; color: #000000;">
                            <path fill-rule="evenodd" 
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"                    clip-rule="evenodd"/>
                            </svg>  
                            <p style="color: #64A44D;">Loja Vet São Miguel</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 20,00</li></ul>
                        </div>
                        <div> <p style="font-size: 24px;">Ração Bovina</p> </div>
                        <div style="display: flex;">
                            <p>2.3Km</p>
                            <ul style="font-size: 10px;color: #737373;margin: 0;"><li>R$ 85,00</li></ul>
                        </div>
                        <div>
                           <button class="btncaixa" onclick="irParaProduto(this)"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.2601 5.33674C18.2185 5.21424 18.1235 5.11674 18.001 5.07507C17.9193 5.04674 16.4018 4.5359 13.3326 4.2934C13.4001 2.41257 11.8851 0.83007 9.99929 0.834237C8.11345 0.83007 6.59845 2.41257 6.66595 4.2934C3.59762 4.5359 2.08012 5.04757 1.99762 5.07507C1.87595 5.11757 1.78012 5.21424 1.73845 5.33674C1.70179 5.4484 0.831787 8.09757 0.831787 11.6667C0.831787 15.2359 1.70179 17.8851 1.73845 17.9967C1.78012 18.1192 1.87512 18.2167 1.99762 18.2584C2.10512 18.2951 4.67762 19.1667 9.99929 19.1667C15.321 19.1667 17.8935 18.2951 18.001 18.2584C18.1226 18.2159 18.2185 18.1192 18.2601 17.9967C18.2968 17.8851 19.1668 15.2359 19.1668 11.6667C19.1668 8.09757 18.2968 5.4484 18.2601 5.33674ZM7.50012 4.16674C7.50012 2.7884 8.62179 1.66674 10.0001 1.66674C11.4043 1.66424 12.5385 2.83424 12.5001 4.23674C11.7451 4.1934 10.9168 4.16674 10.0001 4.16674C9.08345 4.16674 8.25512 4.19424 7.50012 4.23674V4.16674ZM17.531 17.5301C16.8426 17.7259 14.3526 18.3334 10.0001 18.3334C5.64762 18.3334 3.15762 17.7259 2.46929 17.5301C2.27179 16.8534 1.66679 14.5467 1.66679 11.6667C1.66679 8.78674 2.27179 6.48007 2.46929 5.8034C3.15762 5.60757 5.64762 5.00007 10.0001 5.00007C14.3526 5.00007 16.8426 5.60757 17.531 5.8034C17.7285 6.48007 18.3335 8.78674 18.3335 11.6667C18.3335 14.5467 17.7285 16.8534 17.531 17.5301ZM14.0835 11.4167C14.1943 11.5651 14.1943 11.7684 14.0835 11.9167C13.2301 13.0542 12.221 14.0634 11.0826 14.9176C10.9001 15.0542 10.6385 15.0192 10.4993 14.8334C10.3618 14.6492 10.3993 14.3884 10.5835 14.2501C11.4235 13.6201 12.171 12.8817 12.851 12.0834H6.25012C6.02012 12.0834 5.83345 11.8967 5.83345 11.6667C5.83345 11.4367 6.02012 11.2501 6.25012 11.2501H12.8518C12.1718 10.4517 11.4243 9.7134 10.5843 9.0834C10.4001 8.94507 10.3626 8.68424 10.5001 8.50007C10.6393 8.31507 10.901 8.27924 11.0835 8.4159C12.221 9.26924 13.2293 10.2784 14.0835 11.4167Z" fill="#FEFEFE"/>
                            </svg>
                            Compre agora </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="carrinho" style="z-index: 1;bottom: 20px;right: 20px; position: fixed;">
           <a href="carinho.php"><img src="imagens/carrinho.png" alt=""></a>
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