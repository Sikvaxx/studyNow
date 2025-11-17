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
            <h1 class="titulo">Expressões Algébricas</h1>
            <p class="text">Expressões algébricas são combinações de números, letras e operações matemáticas. Elas são
                frequentemente utilizadas em fórmulas e equações, ajudando a representar relações e resolver problemas
                de forma geral.

                Nas expressões algébricas, as letras, que também são chamadas de variáveis, têm o papel de representar
                valores desconhecidos. Já os números que aparecem multiplicando as letras são chamados de coeficientes,
                e indicam o valor pelo qual a variável deve ser multiplicada.

                Por exemplo, na expressão (x + 5), (x) é a variável e o número 5 é um valor constante. Na expressão (b^2
                - 4ac), temos as variáveis (a), (b) e (c), e os coeficientes são 4 e 2, associados respectivamente às
                variáveis (a) e (b).

                Essas expressões são fundamentais em várias áreas da matemática, desde a resolução de equações até a
                construção de fórmulas que modelam fenômenos do cotidiano.

            </p>

            <h1 class="titulo">Cálculo de uma Expressão Algébrica </h1>

            O valor de uma expressão algébrica varia conforme os valores atribuídos às letras nela presentes. Para
            calcular o valor de uma expressão algébrica, basta substituir as variáveis pelos valores fornecidos e
            realizar as operações indicadas. Vale ressaltar que a operação entre o coeficiente e a variável é sempre
            de multiplicação, caso contrário, a operação será explicitada na expressão.

            Por exemplo, para calcular o perímetro de um retângulo, utilizamos a fórmula (P = 2b + 2h), onde (b)
            representa a base e (h) a altura do retângulo. Para encontrar o perímetro, basta substituir os valores
            das variáveis na fórmula e realizar os cálculos correspondentes.

            Assim, se tivermos valores específicos para (b) e (h), podemos calcular diretamente o perímetro do
            retângulo.

            <!-- colocar imagem -->

            <h1 class="titulo">Simplificação de Expressões Algébricas</h1>

            <p class="text"> Podemos simplificar expressões algébricas agrupando e somando os termos semelhantes, ou
                seja, aqueles que possuem a mesma parte literal. Para isso, somamos ou subtraímos os coeficientes dos
                termos semelhantes e mantemos a parte literal inalterada.

                Por exemplo, na expressão ( 3xy + 7xy^4 - 6x^3y + 2xy - 10xy^4 ), podemos agrupar os termos semelhantes:
                ( (3xy + 2xy) + (7xy^4 - 10xy^4) - 6x^3y ). Ao realizar as operações, temos ( 5xy - 3xy^4 - 6x^3y ).

                Outro exemplo seria a expressão ( ab - 3cd + 2ab - ab + 3cd + 5ab ). Ao agrupar os termos semelhantes,
                temos ( (ab + 2ab - ab + 5ab) + (-3cd + 3cd) ), o que simplifica para ( 7ab ).

                Essa técnica de simplificação ajuda a tornar as expressões algébricas mais fáceis de manipular e
                entender.

            </p>
        </div>

        <h1 class="titulo">Fatoração de Expressões Algébricas</h1>


        <p class="text"> Fatorar significa escrever uma expressão como produto de termos.

            Transformar uma expressão algébrica em uma multiplicação de termos, frequentemente nos permite simplificar a
            expressão.

            Para fatorar uma expressão algébrica podemos usar os seguintes casos:</p>

        <p class="icon"> <b> Fator comum em evidência:</b> ax + bx = x . (a + b)</p>.
        <p class="icon"> <b>Agrupamento:</b>ax + bx + ay + by = x . (a + b) + y . (a + b) = (x + y) . (a + b)</p>.
        <p class="icon"> <b>Trinômio Quadrado Perfeito (Adição):</b> a2 + 2ab + b2 = (a + b)2</p>.
        <p class="icon"> <b> Trinômio Quadrado Perfeito (Diferença):</b>a2 – 2ab + b2 = (a – b)2</p>.
        <p class="icon"> <b> Diferença de dois quadrados:</b> (a + b) . (a – b) = a2 – b2</p>.
        <p class="icon"> <b> Cubo Perfeito (Soma):</b> a3 + 3a2b + 3ab2 + b3 = (a + b)3</p>.
        <p class="icon"> <b> Cubo Perfeito (Diferença):</b> a3 - 3a2b + 3ab2 - b3 = (a - b)3 </p>.


        <h1 class="titulo">Monômios</h1>

        <p class="text">
        <p class="text">Uma expressão algébrica é considerada um monômio quando envolve apenas multiplicações entre um
            coeficiente e as letras (a parte literal). Por exemplo, o monômio 3ab, onde o coeficiente é 3 e a parte
            literal é "ab", ou 10xy²z³, onde o coeficiente é 10 e a parte literal é "xy²z³". No caso de monômios como
            bh, em que não há um número explícito no coeficiente, ele é entendido como 1, o que significa que o
            coeficiente é 1 e a parte literal é "bh".

            Monômios semelhantes são aqueles que possuem exatamente a mesma parte literal, ou seja, as mesmas letras com
            os mesmos expoentes. Por exemplo, 4xy e 30xy são monômios semelhantes, pois a parte literal é a mesma (ambos
            possuem "xy" como parte literal, com os mesmos expoentes). Por outro lado, 4xy e 30x²y³ não são monômios
            semelhantes, pois as letras correspondentes não possuem os mesmos expoentes: no primeiro, a letra "x" tem
            expoente 1, enquanto no segundo, tem expoente 2; e o "y" tem expoente 1 em um monômio e 3 no outro.




        <h1 class="titulo">Polinômios</h1>

        <p class="text">Quando uma expressão algébrica envolve somas e subtrações de monômios que não são semelhantes,
            ela é chamada de polinômio. Por exemplo, a expressão (2xy + 3x^2y - xy^3) é um polinômio, pois é composta
            por monômios que não têm a mesma parte literal e, portanto, não são semelhantes entre si. Outro exemplo é (a
            + b), que também é um polinômio, composto por dois monômios diferentes, "a" e "b". Já (3abc + ab + ac + 5bc)
            também é um polinômio, já que contém monômios distintos, como "abc", "ab", "ac" e "bc", que não são
            semelhantes entre si devido às diferenças na parte literal.


        </p>
        </p>
        <h1 class="titulo">Operações Algébricas, Soma e subtração</h1>

        <p class="icon">• <b> Soma e subtração: </b>A soma ou a subtração algébrica é feita somando-se ou subtraindo-se
            os coeficientes dos termos semelhantes e repetindo a parte literal.

            Exemplo

            a) Somar (2x2 + 3xy + y2) com (7x2 - 5xy - y2)

            (2x2 + 3xy + y2) + (7x2 - 5xy - y2) = (2 + 7) x2 + (3 - 5) xy + (1 - 1) y2 = 9x2 - 2xy

            b) Subtrair (5ab - 3bc + a2) de (ab + 9bc - a3)

            É importante observar que o sinal de menos na frente dos parênteses inverte todos os sinais de dentro dos
            parênteses. (5ab - 3bc + a2) - (ab + 9bc - a3) = 5ab - 3bc + a2 - ab - 9bc + a3 =
            (5 - 1) ab + (- 3 - 9)bc + a2 + a3 = 4ab -12bc + a2 + a3</p>
        <p class="icon">• <b> Histogramas Assimétricos:</b>apresenta somente um ponto mais alto, sendo que o resto dos
            retângulos são
            assimétricos</p>

        <p class="icon">• <b> Multiplicação:</b> A multiplicação algébrica é feita multiplicando-se termo a termo.

            Para multiplicar a parte literal, usamos a propriedade da potenciação para multiplicação de mesma base:
            "repete-se a base e soma-se os expoentes".

            Exemplo

            Multiplicar (3x2 + 4xy) com (2x + 3)

            (3x2 + 4xy) . (2x + 3) = 3x2 . 2x + 3x2 . 3 + 4xy . 2x + 4xy . 3 = 6x3 + 9x2 + 8x2y + 12xy.</p>

        <p class="icon">• <b> Divisão de um polinômio por um monômio :</b> Divisão de um polinômio por um monômio
            A divisão de um polinômio por um monômio é feita dividindo os coeficientes do polinômio pelo coeficiente do
            monômio. Na parte literal, usa-se a propriedade da divisão de potência de mesma base (repete-se a base e
            subtrai os expoentes).
        <!-- colocar um exemplo -->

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