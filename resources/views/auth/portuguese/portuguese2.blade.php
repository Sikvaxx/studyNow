<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/padrao.css') }}"> -->
    <link rel="stylesheet" href="padrao.css">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Português</title>
</head>

<body>
    <header id="header">
        <div class="container">
            <div class="logo">
                <a href=""><img class="image" id="headerImage"
                        src="https://blog.geekhunter.com.br/wp-content/uploads/2021/07/framework-laravel.png"></a>
            </div>

            <nav class="botoesheader">
                <ul>
                    <li><a href="{{ url('/menu') }}">Menu</a></li>
                    <li><a href="{{ url('/favorite') }}">Favoritos</a></li>
                    <li><a href="{{ url('/settings') }}">Configurações</a></li>
                    <li><a href="{{ url('/content') }}">Conteúdo</a></li>
                    <li><a class="logout" href="{{ url('/content') }}">Log Out</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- <div class="imageLogo">
            <img class="imageLogo" src="https://designportugal.net//wp-content/uploads/2014/06/logotipo_da_nike.jpg" alt="">
        </div> -->

    <h1 class="newName">Português</h1>

    <div class="contents">
        <div class="acentuacaografica">
            <h1 class="titulo" href="">Uso das Aspas ( " " )</h1>
            <p class="text">As aspas (“ ”) são um sinal de pontuação usado para enfatizar palavras ou expressões,
                indicar citações ou destacar palavras estrangeiras e gírias dentro de um texto.

            <p class="text">Exemplos de uso de aspas:</p>

            <div class="texticon">
                <p class="icon">• O plano era "infalível", até dar errado no primeiro passo.</p>
                <p class="icon">• Segundo o autor, "a leitura é a chave para o conhecimento".</p>
                <p class="icon">• O termo "feedback" é muito usado no ambiente corporativo.</p>
            </div>

            <p class="text">Quando usar aspas:</p>

            <p class="text">As aspas devem ser usadas nas seguintes situações.

                1. Para enfatizar palavras e expressões ou quando queremos transmitir ironia, dúvida, surpresa ou
                crítica.

                Exemplos:

                Que “calor” é esse?
                Ela disse que estava "trabalhando", mas foi vista no shopping.
                Após encontrar o vaso quebrado, minha mãe disse: Muito “bonito” o que você fez.

                2. Para indicar citações de textos ou falas.

                Exemplos:

                João afirmou: "Farei o melhor que puder para cumprir o prazo".
                Meu pai sempre dizia: “Respeito é bom e todo mundo gosta”.
                Segundo o Presidente da República: “Iremos combater a crise”.
                Note que as aspas vêm identificar as palavras proferidas pelo presidente. Quando as citações diretas são
                escritas por meio digital, podemos acrescentar o itálico. </p>

            <h1 class="titulo" href="">Tipos de aspas</h1>

            <p class="text">As aspas podem ser: duplas e simples.

                Aspas duplas (“ ”): são as que utilizamos normalmente. São empregadas para enfatizar palavras,
                expressões ou para fazer citações, por exemplo: Manuela preferiu dizer logo o que estava pensando: “Não
                gosto mais do curso.”

                Aspas simples (‘ ’): utilizamos esse tipo de aspas quando as aspas duplas já estão sendo utilizadas, ou
                seja, para usar aspas dentro de aspas, por exemplo: “A menina estava muito feliz no congresso em
                apresentar a ‘Nova Tese’ sobre o tema polêmico do aborto.”.
                ..</p>

            <h1 class="titulo">Aspas antes ou depois do ponto?</h1>
            <p class="text"> As aspas devem ser usadas antes do ponto. É o ponto final que encerra uma frase. </p>

            <h1 class="titulo">Curiosidade sobre as aspas</h1>
            <p class="text">
                Nós utilizamos o modelo de aspas denominado de aspas inglesas (“a”) ou aspas curvas.
                No entanto, há outros tipos de representar as aspas: aspas alemãs („a”); aspas francesas («a»), chamadas
                de aspas angulares; e as aspas japonesas (「a」).
            </p>

        </div>


        <!-- BOTOES FOOTER  -->
        <div class="footer">
            <footer class="rodape">
                <div class="atalhosfooter">
                    <nav class="botoesfooter">
                        <ul>
                            <li><a class="links" href="{{ url('/menu') }}">Menu</a></li>
                            <li><a class="links" href="{{ url('/favorite') }}">Favoritos</a></li>
                            <li><a class="links" href="{{ url('/settings') }}">Configurações</a></li>
                            <li><a class="links" href="{{ url('/content') }}">Conteúdo</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="logofooter">
                    <a href="index.html"><img class="image_footer" id="headerImage"
                            src="https://blog.geekhunter.com.br/wp-content/uploads/2021/07/framework-laravel.png"></a>
                </div>
            </footer>
        </div>


        <!-- FOOTER DESKTOP -->

        </footer>
    </div>

    <script src="script.js"></script>
</body>

<style>
    /* Padrão */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Sidebar */
    #header {
        position: fixed;
        left: 0;
        top: 0;
        width: 220px;
        height: 100%;
        background: rgb(100, 163, 255);
        padding: 20px 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        color: white;
        z-index: 1000;
    }

    /* Logo */
    .logo img {
        width: 100px;
        margin-bottom: 40px;
        transition: transform 0.3s ease;

        :hover {
            transform: scale(1.1);
        }
    }

    .newName {
        font-size: 120px;
        font-family: 'Times New Roman', Times, serif;
        text-align: center;
        margin-top: 20px;
    }

    /* .logo img:hover {
            transform: scale(1.1);
        } */

    /* Navegação */
    .botoesheader ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
    }

    .botoesheader a {
        text-decoration: none;
        color: white;
        font-weight: bold;
        font-family: Arial, sans-serif;
        transition: color 0.3s ease, background 0.3s ease;
        padding: 10px;
        display: block;
        border-radius: 8px;


    }

    .logout {
        bottom: 0;
    }

    .botoesheader a:hover {
        color: rgb(50, 105, 140);
        background: rgb(173, 215, 230);
    }

    /* Espaço para o conteúdo ao lado da sidebar */
    body {
        margin-left: 220px;
        font-family: Arial, sans-serif;
        height: 730vh;
    }

    .imageLogo {
        display: block;
        margin: 0 auto;
        flex-direction: row;
        justify-content: center;
    }

    .contents {
        font-size: 15px;
        /* margin-left: 30px;
        margin-right: 30px;
        margin-top: 30px; */
        margin: 30px;
        background-color: rgb(250, 250, 250);
        box-shadow: 0px 0px 30px rgba(0, 0, 0, 0.5);
        height: 680vh;
        

        .titulo {
            font-size: 40px;
            color: rgb(0, 90, 143);
            margin-top: 30px;
            margin-left: 10px;
        }

        .text {
            font-size: 18px;
            margin-top: 10px;
            margin-bottom: 10px;
            margin-right: 100px;
            margin-left: 25px;
        }

        .texticon {
            font-size: 20px;
            list-style: circle;
            margin-left: 50px;
        }

        .imagem1 {
            width: 85vh;
            float: right;
            /* margin-top: 80px; */
            margin: 15px;
            border: black solid 1px;
        }

        .imagens {
            .imagem2 {
                width: 85vh;
                /* float: right; */
                /* margin-top: 80px; */
                /* margin: 20px; */
                border: black solid 1px;
                display: flex;
                justify-content: center;
            }
        }
    }

    .rodape {
        /* position: fixed; */
        position: fixed;
        bottom: 0;
        left: 220px;
        width: calc(100% - 220px);
        background-color: rgb(0, 37, 77);
        color: rgb(255, 255, 255);
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        /* links à esquerda, logo à direita */
        align-items: center;
        z-index: 999;
    }

    /* organiza os links do footer lado a lado */
    .atalhosfooter ul {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
        padding: 0;

        :hover {
            color: rgb(50, 100, 156);
        }
    }

    .links {
        color: rgb(255, 255, 255);
        text-decoration: none;
        font-weight: bold;
        font-family: Arial, sans-serif;
        transition: color 0.3s ease;
    }

    .links:hover {
        color: rgb(0, 162, 255);
    }

    /* logo do footer */
    .logofooter img {
        height: 25px;
    }
</style>

</html>