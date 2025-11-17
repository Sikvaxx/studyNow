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
            <h1 class="titulo">Matemática Financeira</h1>
            <p class="text">A matemática financeira é uma área da matemática voltada para o estudo da equivalência de
                capitais ao longo do tempo, ou seja, analisa como o valor do dinheiro se comporta à medida que o tempo
                passa. Por ser uma disciplina aplicada, ela abrange diversas operações que fazem parte do cotidiano das
                pessoas, tornando essencial o entendimento de suas aplicações.

                Entre as operações abordadas por essa área, podemos destacar desde as aplicações financeiras, como
                investimentos e financiamentos, até questões mais comuns, como a renegociação de dívidas ou o cálculo de
                descontos em produtos. Em todos esses casos, a matemática financeira fornece as ferramentas necessárias
                para tomar decisões mais informadas e planejar o futuro financeiro de maneira eficiente.

            </p>

            <h1 class="titulo">Conceitos básicos da matemática financeira</h1>

            <p class="text"> <b> Capital (C):</b>

                O valor presente é aquele que representa o montante de dinheiro no momento atual, podendo ser referente
                a um investimento, dívida ou empréstimo. Ele reflete o valor que temos no agora, seja para aplicar,
                pagar ou obter.

                <b> Juros (J): Os juros, por sua vez, são os valores obtidos pela remuneração de um capital. Eles podem
                    ser vistos como o custo do dinheiro emprestado, ou o retorno obtido por meio de uma aplicação
                    financeira. Nos empréstimos, os juros indicam o valor adicional que se paga ao utilizar o dinheiro
                    de outra pessoa. Eles também podem surgir em uma transação comercial, representando a diferença
                    entre o valor à vista e o valor a prazo.</b>

                <b>Montante (M): </b> O montante futuro, por outro lado, é o valor total que será obtido ao fim de um
                determinado período, composto pelo capital inicial mais os juros acumulados. A relação entre o
                montante, o capital e os juros pode ser expressa pela fórmula M = C + J, onde M é o montante, C é o
                capital inicial e J é o valor dos juros.
                <b> Taxa de Juros (i): </b> A taxa de juros é o percentual que representa o custo ou a remuneração pelo
                uso do dinheiro. Essa taxa sempre está associada a um período de tempo específico, que pode ser diário,
                mensal ou anual, dependendo da negociação ou operação financeira em questão.
            </p>
        </div>

        <h1 class="titulo">Cálculos básicos da matemática financeira </h1>


        <p class="text"> <b> Porcentagem:</b> A porcentagem (%) representa uma parte de cada 100 partes, ou seja, é uma
            maneira de expressar uma razão entre números. Ela pode ser escrita como fração ou convertida em número
            decimal. Por exemplo, 30% é equivalente a 30 dividido por 100, o que resulta em 0,3.

            Com frequência, a porcentagem é usada para calcular aumentos e descontos. Um exemplo comum disso é quando
            uma roupa que custava 120 reais está com 50% de desconto. Sabemos que 50% corresponde à metade do valor
            original, então, nesse caso, o preço da roupa com desconto será 60 reais. Para entender isso, podemos
            escrever 50% como 50/100, ou o equivalente a ½ ou 0,5 em forma decimal. Logo, ao aplicar o desconto de 50%,
            o valor de 120 reais fica reduzido a 60 reais, pois 50% de 120 é 60.

            Agora, se o desconto fosse de 23%, precisaríamos calcular quanto seria 23/100 de 120 reais. Para isso,
            transformamos a porcentagem em fração e multiplicamos pelo valor total. Assim, temos 23/100 multiplicado por
            120/1. Dividindo o 100 e o 120 por 2, obtemos 23/50 multiplicado por 60/1. O resultado é 1380/50, que dá
            27,6 reais. Portanto, um desconto de 23% em um produto de 120 reais resulta em 27,6 reais de desconto,
            deixando o preço final em 92,4 reais.

            Por fim, podemos pensar na porcentagem também para calcular aumentos. Se, por exemplo, o preço do feijão,
            que antes custava 8 reais, aumentou 30%, devemos calcular quanto é 30% de 8 reais. Usamos o mesmo processo:
            transformamos a porcentagem em fração e multiplicamos. Assim, temos 30/100 multiplicado por 8/1. Dividindo
            100 e 8 por 2, obtemos 30/50 multiplicado por 4/1, o que resulta em 120/50, ou 2,4 reais. Isso significa que
            o feijão, com um aumento de 30%, passaria de 8 para 10,40 reais.
        </p>

        <h1 class="titulo">Variação Percentual</h1>

        <p class="text">Outro conceito relacionado à porcentagem é a variação percentual, que se refere à diferença
            entre as taxas percentuais de aumento ou diminuição de um valor. Por exemplo, no início do mês, o preço do
            quilo da carne era de 25 reais. No final do mês, esse preço subiu para 28 reais o quilo. A partir dessa
            mudança, podemos calcular a variação percentual, que indica o aumento do preço do produto.

            Primeiro, observamos que o aumento foi de 3 reais, já que 28 reais menos 25 reais resulta em 3 reais. Para
            calcular a variação percentual, dividimos esse aumento pelo valor inicial de 25 reais. Fazendo a conta,
            temos 3 dividido por 25, o que dá 0,12, ou 12%. Portanto, podemos concluir que houve uma variação percentual
            de 12% no preço da carne durante o mês.
        </p>

        <h1 class="titulo">Juros, Juros Simples, e Juros Compostos</h1>

        <p class="text">O cálculo de juros pode ser realizado de duas formas principais: simples e composto. No regime
            de capitalização simples, os juros são calculados sempre com base no valor do capital inicial, sem
            considerar os juros acumulados de períodos anteriores. Por outro lado, no regime de juros compostos, a taxa
            de juros é aplicada sobre o montante acumulado, ou seja, sobre o capital inicial somado aos juros dos
            períodos anteriores. Este último modelo é o mais comum em transações financeiras e comerciais.

            Nos juros simples, o cálculo leva em conta um período fixo e é feito de acordo com a fórmula ( J = C \times
            i \times n ), onde ( C ) é o capital aplicado, ( i ) é a taxa de juros e ( n ) é o número de períodos. O
            montante final dessa aplicação será dado por ( M = C + J ), ou seja, ( M = C + C \times i \times n ), o que
            pode ser simplificado para ( M = C \times (1 + i \times n) ).

            Já nos juros compostos, o sistema de capitalização é acumulado, o que significa que, ao final de cada
            período, os juros gerados são adicionados ao capital inicial e, nos períodos subsequentes, a taxa de juros
            incide sobre esse novo montante. Para calcular o montante em um regime de juros compostos, usamos a fórmula
            ( M_n = C \times (1 + i)^n ), onde ( C ) é o capital inicial, ( i ) é a taxa de juros e ( n ) é o número de
            períodos.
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