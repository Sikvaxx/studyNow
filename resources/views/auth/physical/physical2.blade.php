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
            <h1 class="titulo">Capacitor: o que é, fórmula e função</h1>
            <p class="text">Capacitores são componentes eletrônicos utilizados para armazenar carga elétrica. Eles
                possuem dois terminais, também chamados de armaduras, sendo um positivo e outro negativo. A estrutura de
                um capacitor é composta por duas placas metálicas separadas por um material isolante, responsável por
                impedir o contato direto entre as armaduras.

                Esse material isolante é conhecido como dielétrico e exerce um papel fundamental no funcionamento do
                capacitor. No entanto, dependendo da intensidade da carga elétrica aplicada, o dielétrico pode atingir
                um ponto de ruptura e tornar-se condutor, comprometendo o funcionamento do componente. Diversos
                materiais podem ser utilizados como dielétricos, entre eles o ar, a celulose, a cerâmica, o teflon e o
                vidro, cada um com características específicas que influenciam na capacidade e na aplicação dos
                capacitores em diferentes circuitos.

                .
            </p>

            <h1 class="titulo">Capacitância (C)</h1>

            <p class="text"> A capacitância (C), ou capacidade eletrostática, é a capacidade que um condutor possui em
                armazenar cargas elétricas. Trata-se de uma grandeza física escalar, ou seja, pode ser medida e definida
                unicamente pelo seu valor ou módulo.

                Daí o nome capacitores, condutores elétricos com propriedade para armazenar cargas eletrostáticas.

                Esta capacidade para armazenar carga é medida pela razão entre a quantidade Q de carga e o potencial V,
                sendo medida em farad (F), pela fórmula:

                começar estilo tamanho matemático 18px reto C igual a reto Q sobre reto V fim do estilo

                Onde,

                C: capacitância;
                Q: carga elétrica, medido em coulomb;
                V: tensão ou diferença de potencial, medido em volt.

                Assim, 1 F (farad) = 1 C / 1 V (coulomb/volt)

                Na prática, é comum o uso de submúltiplos do farad F: </p>
        </div>

        <h1 class="titulo">Energia potencial eletrostática em um capacitor</h1>


        <p class="text">Um condutor eletrizado com uma carga ( Q ) e submetido a um potencial elétrico ( V ) armazena
            energia potencial eletrostática. No caso específico de um capacitor, essa energia é armazenada entre dois
            condutores, ou armaduras, e a energia total corresponde à soma da energia potencial eletrostática acumulada
            em cada uma delas.

            O valor da energia armazenada em um capacitor pode ser calculado de duas maneiras distintas. A primeira é em
            função da capacitância ( C ) e da diferença de potencial ( U ) entre as armaduras, dada pela expressão:

            [
            E_{p} = \frac{1}{2} C U^2
            ]

            Nesse caso, ( C ) representa a capacitância do capacitor, enquanto ( U ) é a diferença de potencial elétrico
            entre suas armaduras.

            A segunda forma de cálculo é em função da carga ( Q ) armazenada e da capacitância ( C ), expressa por:

            [
            E_{p} = \frac{Q^2}{2C}
            ]

            Aqui, ( Q ) é a carga acumulada nas armaduras e ( C ) continua sendo a capacitância.

            Em ambos os casos, a energia potencial eletrostática ( E_p ) é medida em joules (J), que é a unidade de
            energia no Sistema Internacional.
        </p>

        <h1 class="titulo"> Associação de Capacitores</h1>

        <p class="text">
        <p class="text">Circuitos elétricos necessitam de utilizar, geralmente, mais de um capacitor. De toda forma, em
            muitos casos é possível simplificar e reduzir a quantidade de capacitores, ao substituí-los por um capacitor
            equivalente, principalmente a efeito de cálculos.

            A associação de capacitores pode acontecer em série, de forma paralela ou mista.

        <h1 class="titulo">Associação de capacitores em série</h1>

        <p class="text">Na associação em série de capacitores, a placa positiva de um capacitor é ligada à placa
            negativa do próximo, formando uma sequência contínua. Como resultado dessa configuração, a carga armazenada
            em todos os capacitores da associação é a mesma, ou seja, a carga ( Q ) é constante. Já a tensão total
            aplicada ao conjunto corresponde à soma das tensões individuais de cada capacitor.
            A capacitância equivalente dessa associação em série é calculada utilizando a seguinte relação:
            [
            \frac{1}{C_{eq}} = \frac{1}{C_1} + \frac{1}{C_2} + \frac{1}{C_3} + \cdots + \frac{1}{C_n}
            ]
            No caso de todos os capacitores da associação terem a mesma capacitância, a fórmula se simplifica para:
            [
            C_{eq} = \frac{C}{n}
            ]
            em que ( C ) representa a capacitância de cada capacitor e ( n ) o número total de capacitores conectados em
            série.
            Quando apenas dois capacitores estão ligados em série, a capacitância equivalente é dada por:
            [
            C_{eq} = \frac{C_1 \cdot C_2}{C_1 + C_2}
            ]
            Essa fórmula específica facilita o cálculo em casos simples, mantendo o princípio de que a capacitância
            total de uma associação em série é sempre menor que a menor capacitância individual do conjunto.
            .

        </p>
        </p>
        <h1 class="titulo">Associação de capacitores em paralelou</h1>

        <p class="text"> Na associação em paralelo, as placas negativas dos capacitores ligam-se entre si, tal como as
            placas positivas ligam-se com as placas positivas.

            Neste caso, a tensão elétrica, também chamada de diferença de potencial elétrico, é constante (V =
            constante).

            A quantidade total de carga é a soma das cargas parciais. Q = Q1 + Q2 + Q3 + ... Qn.

            O capacitor equivalente é dado por:

            reto C com eq subscrito igual a reto C com 1 subscrito mais reto C com 2 subscrito mais reto C com 3
            subscrito mais espaço... espaço reto C com reto n subscrito

            Se os capacitores forem iguais, o capacitor equivalente é:

            reto C com eq subscrito igual a reto n espaço. espaço reto C

            Onde n é o número de capacitores.

            Na associação mista, os capacitores ligam-se das duas formas, em série e em paralelo.
            .

        </p>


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