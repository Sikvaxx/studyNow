<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/padrao.css') }}"> -->
    <link rel="stylesheet" href="padrao.css">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Química</title>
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

    <h1 class="newName">Química</h1>

    <div class="contents">
        <div class="estadosfisicosdaagua">
            <h1 class="titulo" href="">Estados Físicos da Água</h1>

            <p class="text">A água, uma das substâncias mais abundantes e essenciais da Terra, pode ser encontrada na
                natureza em três estados físicos: líquido, sólido e gasoso. Essa variação ocorre continuamente por meio
                do ciclo da água, que representa o movimento natural da água entre a superfície terrestre e a atmosfera,
                sendo impulsionado principalmente pela energia solar.

                Durante esse ciclo, a água passa por diferentes transformações físicas, sem alterar sua composição
                química. Essas mudanças de estado ocorrem por meio de processos bem definidos. A **fusão** é a passagem
                do estado sólido para o líquido, como acontece quando o gelo derrete. A **vaporização** pode ocorrer de
                forma gradual, pela **evaporação**, ou rapidamente, por **ebulição**, como ao ferver a água. Já a
                **solidificação** é o processo inverso da fusão, quando a água líquida se transforma em gelo. A
                **liquefação**, também chamada de **condensação**, ocorre quando o vapor de água retorna ao estado
                líquido, como na formação de gotas em uma superfície fria. Por fim, a **sublimação** é a transformação
                direta do estado sólido para o gasoso, ou vice-versa, sem passar pelo estado líquido, processo que pode
                ser observado em situações específicas, como com o gelo seco (dióxido de carbono sólido).

                Essas mudanças de estado não alteram a substância em si — a água continua sendo H₂O —, mas modificam sua
                forma e comportamento, desempenhando um papel fundamental na regulação do clima, na formação de nuvens,
                chuvas, rios e geleiras, além de influenciar diretamente os ecossistemas e as atividades humanas.
            </p>


            <h1 class="titulo" href="">Os três estados físicos da água</h1>

            <p class="text">A água pode ser encontrada na natureza em três estados físicos distintos: líquido, sólido e
                gasoso, dependendo das condições de temperatura e pressão às quais está submetida.

                No **estado líquido**, a água é a forma mais abundante no planeta, presente em rios, lagos, mares e
                oceanos. Nesse estado, ela não possui forma própria, assumindo o formato do recipiente em que se
                encontra, embora mantenha um volume definido. Suas moléculas estão relativamente próximas, mas com
                liberdade de movimento, o que permite seu escoamento.

                No **estado sólido**, a água adquire forma e volume definidos, como pode ser observado no gelo. Isso
                ocorre porque, em temperaturas mais baixas, as moléculas de água se organizam de maneira compacta e
                fixa, limitando seu movimento e conferindo rigidez ao material.

                Já no **estado gasoso**, como no vapor d’água, as moléculas estão muito afastadas umas das outras e se
                movimentam livremente em todas as direções. Nesse estado, a água não possui nem forma nem volume
                definidos, expandindo-se para ocupar todo o espaço disponível ao seu redor.

                Esses três estados físicos ilustram o comportamento versátil da água e mostram como sua estrutura pode
                se adaptar a diferentes condições ambientais, sendo fundamental para os processos naturais do planeta.
            </p>



            <h1 class="titulo">Mudanças de Estados Físicos da Água<h1>
                <p class="text">As mudanças de estado físico da água representam transformações em sua forma sem
                    alteração em sua composição química. Essas mudanças ocorrem em função da variação da temperatura
                    ou da pressão, e são classificadas em cinco principais processos: fusão, vaporização,
                    solidificação, liquefação (ou condensação) e sublimação.

                    Fusão é a passagem da água do estado sólido para o líquido, provocada pelo aumento da
                    temperatura. Um exemplo comum é o gelo que derrete em um dia quente. Essa mudança ocorre no
                    chamado ponto de fusão, que para a água é de **0 °C**, temperatura em que o gelo começa a se
                    transformar em água líquida.

                    Vaporização corresponde à mudança do estado líquido para o gasoso, causada pelo aquecimento.
                    Quando essa transformação ocorre de forma lenta e gradual, dá-se o nome de **evaporação** — como
                    na secagem de roupas no varal. Já quando acontece de forma rápida e visível, com formação de
                    bolhas, chamamos de **ebulição**. No caso da água, seu ponto de ebulição é de **100 °C**, em
                    condições normais de pressão.

                    Solidificação é o processo inverso da fusão, em que a água passa do estado líquido para o
                    sólido, geralmente por meio do resfriamento. Esse processo ocorre, por exemplo, quando colocamos
                    água no congelador para formar cubos de gelo. A solidificação da água também acontece a
                    0 °C.

                    Liquefação, também conhecida como **condensação**, é a transformação da água do estado
                    gasoso para o líquido, geralmente por meio do resfriamento do vapor. Um exemplo cotidiano é o
                    orvalho que se forma sobre as folhas das plantas ao amanhecer, quando o vapor de água presente
                    no ar se condensa em pequenas gotas.

                    Sublimação é a mudança direta do estado sólido para o gasoso, sem passar pelo estado
                    líquido, como ocorre com o **gelo seco** (dióxido de carbono sólido). O processo inverso, quando
                    o gás se transforma diretamente em sólido, é chamado de **ressublimação**. Um exemplo disso é a
                    formação de cristais de gelo em superfícies frias.

                    Esses processos ocorrem de forma contínua na natureza e são fundamentais para o equilíbrio do
                    clima, do ciclo da água e de diversos fenômenos ambientais e industriais.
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