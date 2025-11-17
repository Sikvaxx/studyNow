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
            <h1 class="titulo" href="">Acentuação Gráfica</h1>
            <p class="text">A acentuação gráfica é o uso de sinais (como ´, ` e ^) para mostrar como uma palavra deve
                ser pronunciada e qual é a sílaba mais forte (a sílaba tônica).
                Esses sinais são chamados de acentos gráficos e servem para evitar confusões na leitura e na escrita.
            </p>

            <div class="texticon">
                <p class="icon">• Acento agudo (´)</p>
                <p class="icon">• Acento grave (`)</p>
                <p class="icon">• Acento circunflexo (^)</p>
            </div>

            <p class="text">Os acentos gráficossão sinais usados para indicar a forma correta de pronunciar as palavras
                e destacar a sílaba mais forte (a tônica).
                Eles seguem regras específicas da língua portuguesa e ajudam a diferenciar palavras que se escrevem de
                forma parecida, mas têm significados diferentes </p>

            <h1 class="titulo" href="">Acentuação das palavras oxítonas</h1>

            <p class="text">As palavras oxítonas são aquelas em que a última sílaba é tônica (mais forte). Elas podem
                ser acentuadas com o acento agudo e com o acento circunflexo.</p>

            <h1 class="titulo" href="">Oxítonas que recebem acento agudo</h1>

            <h1 class="titulo">Acentuação Gráfica</h1>
            <p class="text">
                A acentuação gráfica é o uso de sinais (´, ` e ^) para mostrar a maneira correta de pronunciar uma
                palavra e destacar qual é a sílaba mais forte (a sílaba tônica).
                Esses sinais, chamados de <b>acentos gráficos</b>, ajudam a evitar confusões na leitura e na escrita das
                palavras.
            </p>

            <div class="texticon">
                <p class="icon">• Acento agudo (´): indica som aberto, como em "café"</p>
                <p class="icon">• Acento grave (`): usado na crase, como em "à escola"</p>
                <p class="icon">• Acento circunflexo (^): indica som fechado, como em "você"</p>
            </div>

            <p class="text">
                Os acentos gráficos seguem regras da língua portuguesa e são usados para indicar a pronúncia correta e
                diferenciar palavras parecidas, mas com significados diferentes, como:
                <b>pôde</b> (passado de poder) e <b>pode</b> (presente de poder).
            </p>

            <h1 class="titulo">Acentuação das Palavras Oxítonas</h1>
            <p class="text">
                As palavras <b>oxítonas</b> são aquelas cuja última sílaba é a mais forte (tônica).
                Elas podem receber acento agudo ou circunflexo, dependendo da terminação.
            </p>

            <h1 class="titulo">Oxítonas que Recebem Acento Agudo</h1>
            <p class="text">
                Recebem acento agudo as palavras que terminam em <b>-a, -e, -o, -em, -ens</b>, quando a última sílaba é
                tônica.
                Exemplos: <b>sofá, café, cipó, ninguém, parabéns</b>.
            </p>

            <h1 class="titulo">Paroxítonas</h1>
            <p class="text">
                As <b>paroxítonas</b> têm a penúltima sílaba mais forte.
                Recebem acento quando terminam em: <b>-l, -n, -r, -x, -ps, -ã, -ão, -i, -is, -us, -um, -uns, -ei,
                    -eis</b>. <br><br>
                <b>Exemplos: </b>fácil, órfão, júri, álbum, órgão, vírus.
            </p>

            <p class="text">
                Não se acentuam os ditongos <b>-ei</b> e <b>-oi</b> das paroxítonas, como em <b>assembleia, ideia,
                    heroico, jiboia</b>.
            </p>

            <h1 class="titulo">Uso do Acento Circunflexo</h1>
            <p class="text">
                O acento circunflexo aparece em palavras com som fechado, como <b>você, têxtil, plâncton</b>.
                Também é usado em formas verbais como <b>têm</b> e <b>vêm</b> (plural de tem e vem).
            </p>

            <p class="text">
                Não se usa o circunflexo em palavras como <b>leem, veem, creem</b>.
                Essas formas já estão corretas sem acento.
            </p>

            <h1 class="titulo">Vogais Tônicas</h1>
            <p class="text">
                As vogais <b>i</b> e <b>u</b> recebem acento quando são tônicas, estão sozinhas na sílaba e não formam
                ditongo com a vogal anterior.
                Exemplos: <b>baú, país, Luís, saída, ciúme, ruína</b>.
            </p>

            <p class="text">
                Não se usa acento quando o <b>i</b> ou <b>u</b> vem depois de <b>nh, l, m, n, r, z</b>, como em
                <b>rainha, moinho, ruim, juiz</b>.
            </p>

            <h1 class="titulo">Acentuação das Palavras Proparoxítonas</h1>
            <p class="text">
                As palavras <b>proparoxítonas</b> têm a antepenúltima sílaba como a mais forte.
                Todas as palavras desse tipo são acentuadas.
                Exemplos: <b>médico, lâmpada, público, música, lógico</b>.
            </p>

            <p class="text">
                As proparoxítonas podem receber acento agudo (á, é, í, ó, ú) ou circunflexo (â, ê, ô), conforme o som da
                sílaba tônica.
                Exemplos: <b>cômico, técnico, público, árabe, líquido</b>.
            </p>

            <h1 class="titulo">Atenção!</h1>
            <p class="text">
                ✔ O acento circunflexo é obrigatório em <b>pôde</b> (passado de poder) para diferenciá-lo de <b>pode</b>
                (presente).
                ✔ É opcional em <b>dêmos</b> (presente de “dar”) para distinguir de <b>demos</b> (pretérito).
                ✔ Também pode ser usado em <b>fôrma</b> para diferenciar de <b>forma</b> (verbo formar).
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