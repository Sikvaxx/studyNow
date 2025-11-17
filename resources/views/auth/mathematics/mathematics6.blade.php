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
            <h1 class="titulo">Inequação</h1>
            <p class="text">Uma inequação é uma sentença matemática que contém pelo menos um valor desconhecido, chamado
                de incógnita, e expressa uma relação de desigualdade entre duas expressões. Para representar essa
                desigualdade, utilizamos símbolos específicos, como o de maior que, menor que, maior ou igual a, e menor
                ou igual a. Esses símbolos indicam que os dois lados da inequação não são iguais, e o objetivo é
                encontrar os valores da incógnita que tornam essa relação verdadeira.



            <p class="icon"> • > maior que</p>
            <p class="icon"> • < menor que</p>
                    <p class="icon"> • ≥ maior que ou igual</p>
                    <p class="icon"> • ≤ menor que ou igual</p>

                    Exemplos

                    a) 3x - 5 > 62
                    b) 10 + 2x ≤ 20

            </p>

            <h1 class="titulo">Inequação do Primeiro Grau</h1>

            <p class="text"> </p> Uma inequação é considerada do primeiro grau quando o maior expoente da incógnita é
            igual a 1. Ela pode ser expressa de diferentes maneiras, como por exemplo: ax + b > 0, ax + b < 0, ax + b ≥
                0 ou ax + b ≤ 0, sendo que os valores de a e b são números reais e a deve ser diferente de zero. A
                resolução de uma inequação desse tipo segue um processo semelhante ao utilizado na resolução de equações
                do primeiro grau. No entanto, é importante ter atenção especial quando a incógnita estiver com sinal
                negativo, pois nesse caso será necessário multiplicar ambos os lados da inequação por -1 e, ao fazer
                isso, o símbolo da desigualdade deve ser invertido. Para ilustrar, considere a inequação 3x + 19 < 40. A
                resolução começa isolando a incógnita, o que exige passar os termos 19 e 3 para o outro lado da
                desigualdade, invertendo suas operações: o 19, que está somando, passa a subtrair, e o 3, que está
                multiplicando o x, passa a dividir. Assim, temos 3x < 40 - 19, o que resulta em 3x < 21. Dividindo os
                dois lados por 3, obtemos x < 7. Portanto, a solução da inequação é todo valor de x menor que 7.
                Conclusão: Os valores que tornam a inequação verdadeira são todos números reais menores que 7. <h1
                class="titulo">Resolução usando o gráfico da inequação</h1>

                <p class="text"> POutra maneira de resolver uma inequação é por meio da representação gráfica no plano
                    cartesiano. Nesse método, faz-se uma análise do sinal da inequação, observando quais valores de x
                    tornam a desigualdade verdadeira. Para isso, é necessário seguir alguns passos. Primeiro, todos os
                    termos da inequação devem ser colocados em um único lado da desigualdade, de modo que o outro lado
                    fique igual a zero. Em seguida, o sinal da desigualdade é temporariamente substituído por um sinal
                    de igualdade, transformando a inequação em uma equação, cuja raiz deve ser determinada. Após
                    encontrar essa raiz, analisa-se o comportamento da função ao longo do eixo x, verificando em quais
                    intervalos a expressão assume valores positivos ou negativos, conforme o tipo de desigualdade
                    apresentada originalmente.

                    Tomando como exemplo a inequação 3x + 19 < 40, o primeiro passo é reorganizar os termos para um só
                        lado: 3x + 19 - 40 < 0, o que resulta em 3x - 21 < 0. Isso significa que estamos procurando os
                        valores de x que tornam a expressão 3x - 21 negativa. Para descobrir o ponto em que essa
                        expressão se anula, substituímos o sinal de desigualdade por igualdade: 3x - 21=0. Resolvendo
                        essa equação, encontramos x=21/3, ou seja, x=7. Essa é a raiz da equação, e indica o ponto em
                        que o gráfico da função corta o eixo x. Como a inequação exige que o valor da expressão seja
                        menor que zero, procuramos os valores de x que, ao serem substituídos na equação, resultam em um
                        valor negativo para a expressão. Representando essa função no plano cartesiano, temos uma reta
                        com coeficiente angular positivo, que cruza o eixo x no ponto x=7. A região do gráfico abaixo do
                        eixo x (onde a função é negativa) corresponde aos valores de x menores que 7, que são justamente
                        a solução da inequação. </p>

                        <!-- colocar imagem ou exemplo -->
        </div>

        <h1 class="titulo">Inequação do Segundo Grau</h1>


        <p class="text">Uma inequação é classificada como do segundo grau quando o maior expoente da incógnita é igual a
                2. Esse tipo de inequação pode ser representado por expressões como ax² + bx + c > 0, ax² + bx + c < 0, ax²
                + bx + c ≥ 0 ou ax² + bx + c ≤ 0, onde os coeficientes a, b e c são números reais, e a deve ser
                diferente de zero. A resolução desse tipo de inequação pode ser feita por meio da análise do gráfico da
                função do segundo grau correspondente, assim como foi feito no caso da inequação do primeiro grau. A
                diferença é que, nesse caso, o gráfico será uma parábola. Para resolver a inequação x² - x - 6 < 0, o
                objetivo é encontrar os valores de x que tornam a expressão do lado esquerdo menor que zero, ou seja,
                negativa. O primeiro passo é identificar os coeficientes da equação: a=1, b=-1 e c=-6. Em seguida,
                utiliza-se a fórmula de Bhaskara para encontrar as raízes da equação associada, substituindo os valores
                dos coeficientes na expressão Δ=b² - 4ac. Substituindo, temos Δ=(-1)² - 4·1·(-6), o que resulta em Δ=1 +
                24, portanto Δ=25. Com o valor de Δ encontrado, seguimos com a fórmula de Bhaskara para determinar as
                raízes da equação: x=(1 ± √25) / 2. Isso nos dá dois resultados: x₁=(1 + 5)/2=6/2=3, e x₂=(1 -
                5)/2=-4/2=-2. Assim, as raízes da equação são -2 e 3. Como o coeficiente a é positivo, a parábola
                resultante tem concavidade voltada para cima, o que significa que ela é negativa entre as raízes e
                positiva fora desse intervalo. Portanto, os valores de x que satisfazem a inequação x² - x - 6 < 0 são
                aqueles que estão entre -2 e 3, ou seja, a solução da inequação é o intervalo (-2, 3). :</p>

                <!-- colocar imagem ou exemplo -->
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