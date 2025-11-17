<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/padrao.css') }}"> -->
    <link rel="stylesheet" href="padrao.css">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Geografia</title>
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

    <h1 class="newName">Geografia</h1>

    <div class="contents">
        <div class="acentuacaografica">
            <h1 class="titulo">Continentes do Mundo</h1>
            <p class="text">Continente é uma extensa porção de terra que está cercada pelos oceanos. Há milhões de anos,
                existia
                apenas um continente chamado Pangeia, mas com o passar do tempo, as porções de terra, conhecidas como
                placas tectônicas, foram se separando gradualmente.</p>

            <p class="text">Da divisão desse espaço terrestre surgem os seis continentes do mundo:</p>

            <div class="texticon">
                <p class="icon">• América</p>
                <p class="icon">• Europa</p>
                <p class="icon">• África</p>
                <p class="icon">• Ásia</p>
                <p class="icon">• Oceania</p>
                <p class="icon">• Antártida (ou Antártica)</p>
            </div>

            <h1 class="titulo">Principais caraterísticas dos continentes</h1>


            <p class="text">Ásia:A Ásia é o maior continente do planeta, com uma extensão tão vasta que abrange quase um
                terço da
                superfície terrestre e se estende por 11 fusos horários. Além disso, a Ásia se destaca por sua
                população, que representa mais de 50% do total mundial, somando aproximadamente 4,5 bilhões de
                habitantes.</p>

            <p class="text">
            <p class="text">América:A maior ilha do mundo, a Groenlândia, e o segundo maior país do planeta, o Canadá,
                estão localizados na América do Norte. Na América Central, surgiu a civilização maia, que se destacou
                pelos avanços em arte, arquitetura, matemática e medicina. Já na América do Sul encontra-se a Floresta
                Amazônica, conhecida por ser a região com a maior biodiversidade do mundo.</p>
            </p>

            <p class="text">A África é o continente com os piores indicadores sociais do mundo. São seis os Países
                Africanos de Língua Oficial Portuguesa (PALOP):</p>

            <div class="texticon">
                <p class="icon">• Angola</p>
                <p class="icon">• Cabo Verde</p>
                <p class="icon">• Guiné-Bissau</p>
                <p class="icon">• Guiné Equatorial</p>
                <p class="icon">• Moçambique</p>
                <p class="icon">• São Tomé e Príncipe</p>
            </div>

            <h1 class="titulo">Antártida</h1>
            <p class="text"> A Antártida, também conhecida como Polo Sul, é a região mais fria e seca do planeta.
                Diferentemente do
                Polo Norte, que não é um continente por não possuir nenhuma porção de terra e ser completamente coberto
                de gelo, a Antártida tem sua camada de gelo cobrindo cerca de 90% de seu território. A ausência de
                países e de população faz com que alguns autores não considerem a Antártida como um continente. </p>

            <h1 class="titulo">Europa</h1>

            <p class="text">
                A Europa é considerada o berço da nossa cultura e abriga a União Europeia (UE), que é o maior bloco
                econômico do mundo. Entre os 50 países que compõem o continente, apenas 27 fazem parte desse bloco
                econômico.

            <h1 class="titulo">Oceania</h1>
            <p class="text">
                A Austrália é o maior país da Oceania, ocupando cerca de 90% de toda a sua extensão, e a Oceania é
                conhecida como o "Novíssimo Mundo" devido ao fato de sua descoberta ter ocorrido em 1770.

            <h1 class="titulo">Transcontinentalidade</h1>

            <p class="text">
                Existem países que estão localizados em dois continentes e, por isso, são chamados de “Nações
                Transcontinentais”, como é o caso da Rússia, que abrange a Ásia e a Europa, da Turquia, também situada
                entre a Ásia e a Europa, e do Egito, que se estende pela África e Ásia. Além disso, há uma cidade
                considerada bicontinental, Istambul, na Turquia, que é a única no mundo dividida entre dois continentes,
                Ásia e Europa.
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