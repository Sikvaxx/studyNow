<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/padrao.css') }}"> -->
    <link rel="stylesheet" href="padrao.css">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Matemática</title>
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

    <h1 class="newName">Matemática</h1>

    <div class="contents">
        <div class="acentuacaografica">
            <h1 class="titulo">Gráficos: os principais tipos e suas funções</h1>
            <p class="text">Gráficos são representações visuais de dados, e podem assumir diversas formas, como colunas,
                linhas, pizzas e áreas. Eles desempenham um papel importante no cotidiano, sendo encontrados em
                diferentes meios de comunicação, como jornais, revistas e na internet. A capacidade de interpretar
                gráficos é essencial, especialmente em exames como concursos, vestibulares e no Enem, que frequentemente
                os utilizam como parte das questões.

                Essas ferramentas visuais são valiosas para ilustrar padrões, tendências e comparações em dados, sejam
                eles quantitativos ou qualitativos, ao longo do tempo. Além disso, os gráficos são amplamente utilizados
                em diversas áreas do conhecimento, como matemática, estatística, geografia, economia e história, pois
                ajudam a tornar as informações mais acessíveis e facilitam a compreensão dos dados.


            </p>

            <h1 class="titulo">Gráfico de Colunas</h1>

            <p class="text"> Também conhecido como “Gráfico de Barra”, eles são usados para comparar quantidades ou
                mesmo demostrar valores pontuais de determinado período. As colunas podem surgir de duas maneiras:

                Horizontal:
                <!-- colocar imagem  -->

                Vertical:

                <!-- colocar imagem  -->

            </p>
        </div>

        <h1 class="titulo">Gráficos de Linha </h1>


        <p class="text"> O gráfico de linha, também conhecido como "gráfico de segmento", é utilizado para mostrar a
            evolução ou a diminuição de um fenômeno ao longo do tempo. Ele é ideal para representar sequências
            numéricas, permitindo visualizar de forma clara as variações de um determinado valor ou indicador.

        </p>

        <h1 class="titulo">Gráfico Pizza</h1>

        <p class="text">
        <p class="text">O gráfico de pizza, ou "gráfico de setores", tem uma estrutura circular, assemelhando-se a uma
            pizza. Esse modelo é utilizado para representar dados proporcionais, reunindo diferentes valores que compõem
            um todo. Ele é muito útil quando se deseja ilustrar a distribuição de partes dentro de um conjunto.


        <h1 class="titulo">Gráfico de Área</h1>

        <p class="text">O gráfico de área, por sua vez, é frequentemente usado para mostrar alterações e comparações de
            valores ao longo do tempo. Ele combina linhas e pontos para representar os dados, com a área abaixo da linha
            sendo preenchida para destacar as variações entre os valores apresentados.

        </p>
        </p>
        <h1 class="titulo">Histograma</h1>

        <p class="text"> O histograma é uma ferramenta utilizada na análise de dados, composta por vários retângulos
            justapostos, ou barras verticais. Embora se assemelhe ao gráfico de colunas, a principal diferença é que, no
            histograma, as barras não apresentam espaços entre si. Essa característica faz com que ele seja
            especialmente útil na área da estatística, sendo um importante indicador para a visualização da distribuição
            dos dados. De acordo com sua representação gráfica, os histogramas podem ser classificados de diferentes
            formas, dependendo da distribuição e das características dos dados apresentados.

        <p class="icon">• <b> Histogramas Simétricos: </b>composto de uma frequência mais alta (no centro) e que
            gradualmente vai diminuindo
            conforme se aproxima das bordas.</p>
        <p class="icon">• <b> Histogramas Assimétricos:</b>apresenta somente um ponto mais alto, sendo que o resto dos
            retângulos são
            assimétricos</p>
        <p class="icon">• <b> Histograma Despenhadeiro:</b> nesse tipo, a representação parece incompleta, ao ser usado
            quando alguns dados
            são eliminados.</p>
        <p class="icon">• <b> Histograma com Dois Picos:</b> nesse caso, temos duas análises de dados distintas que
            apresentam dois picos
            (pontos maiores).</p>
        <p class="icon">• <b> Histograma Platô:</b> no centro da figura nota-se a aproximação das frequências, formando
            uma figura
            menos desigual.</p>
        <p class="icon">• <b> Histograma Retângulos Isolados:</b> também chamado de “ilha isolada”, esse caso de
            histograma apresenta
            lacunas, que por sua vez, indicam uma anormalidade ou erros no processo.</p>

        <h1 class="titulo">Infográficos</h1>

        <p class="text"> Os infográficos combinam imagens com textos informativos, criando uma representação visual que
            facilita a compreensão de um determinado tema. As imagens incluídas podem conter gráficos de diversos tipos,
            o que torna a informação mais acessível e clara. Assim como os gráficos, os infográficos ajudam a transmitir
            dados ou conceitos de forma rápida e eficaz. Eles são amplamente utilizados no meio jornalístico, além de
            serem comuns em livros didáticos, onde auxiliam na apresentação de conteúdo de maneira mais visual e
            didática.

            <!-- colocar imagem -->

        <h1 class="titulo">Diagramas</h1>

        <p class="text"> Os diagramas são representações gráficas utilizadas para ilustrar, por exemplo, esquemas ou
            maquetes. Eles têm a função de simplificar ideias ou conceitos, tornando a interpretação de um tema mais
            fácil e clara. Normalmente, os diagramas incluem elementos como linhas, setas e desenhos, o que ajuda a
            organizar e explicar visualmente a informação. São amplamente empregados em áreas como estatísticas e
            administração, onde facilitam a compreensão de processos e dados complexos.

            <!-- colocar imagem -->

        <h1 class="titulo">Elementos dos gráficos com exemplo:</h1>

        <!-- colocar imagem -->

        <p class="icon">• <b> Título: </b> geralmente possuem um título a respeito da informação que será apresentada.
        <p class="icon">• <b> Fonte:</b> muitos gráficos, sobretudo os da área de estatística, apresentam a fonte, ou
            seja,
            de onde as informações foram retiradas. Também podem apresentar o ano de publicação da fonte referida.
        <p class="icon">• <b> Números:</b> estes são essenciais para comparar as informações dadas pelos gráficos. A
            maioria deles utilizam números, seja para indicar quantidade ou tempo (mês, ano, trimestre).
        <p class="icon">• <b> Legendas:</b> grande parte dos gráficos apresentam legendas que auxiliam na leitura das
            informações apresentadas. Junto a ela, cores que destacam diferentes informações, dados ou períodos, são
            utilizadas.

        <h1 class="titulo">Tabelas</h1>

        <p class="text"> As tabelas são ferramentas utilizadas para organizar informações ou dados de maneira clara e
            estruturada. Assim como os gráficos, elas facilitam a compreensão, apresentando os dados de forma ordenada,
            com linhas e colunas que ajudam a separá-los e categorizá-los. Esse formato facilita a visualização e
            interpretação das informações em diversas áreas do conhecimento. Além disso, as tabelas são frequentemente
            utilizadas em concursos e vestibulares, onde são uma maneira eficiente de apresentar e analisar dados de
            forma objetiva.

             <!-- colocar imagem -->
        </p>

        </p>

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