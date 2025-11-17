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
            <h1 class="titulo">Equação do Segundo Grau</h1>
            <p class="text">A equação do segundo grau recebe esse nome porque é uma equação polinomial em que o termo de
                maior grau está elevado ao quadrado. Também conhecida como equação quadrática, ela é representada por (
                ax^2 + bx + c = 0 ), onde ( x ) é a incógnita, representando um valor desconhecido, e as letras ( a ), (
                b ) e ( c ) são os coeficientes da equação.

                Os coeficientes ( a ), ( b ) e ( c ) são números reais, sendo que ( a ) não pode ser igual a zero, pois,
                caso contrário, a equação deixaria de ser do segundo grau e se tornaria uma equação do primeiro grau.

                Resolver uma equação do segundo grau significa encontrar os valores reais de ( x ) que tornam a equação
                verdadeira. Esses valores são chamados de raízes da equação. Vale destacar que uma equação do segundo
                grau pode ter no máximo duas raízes reais.




            </p>

            <h1 class="titulo">Equações do 2º Grau Completas e Incompletas</h1>

            <p class="text"> As equações do segundo grau completas são aquelas que apresentam todos os coeficientes, ou
                seja, os coeficientes ( a ), ( b ) e ( c ) são diferentes de zero (( a, b, c \neq 0 )). Um exemplo de
                equação completa seria ( 5x^2 + 2x + 2 = 0 ), onde todos os coeficientes são diferentes de zero (( a = 5
                ), ( b = 2 ), ( c = 2 )).

                Por outro lado, uma equação do segundo grau é considerada incompleta quando um ou mais coeficientes são
                iguais a zero. Isso acontece quando ( b = 0 ), ( c = 0 ), ou ambos. Por exemplo, a equação ( 2x^2 = 0 )
                é incompleta, pois ( b = 0 ) e ( c = 0 ). Da mesma forma, ( x + 2 = 0 ) é incompleta, pois ( b = 0 ), e
                ( -3x^2 - 2x = 0 ) também é incompleta, pois ( c = 0 ).

                Vamos agora a um exemplo de como resolver uma equação incompleta do segundo grau. Considere a equação (
                4x^2 - 16 = 0 ). Para resolvê-la, isolamos o termo ( x^2 ):

                [
                4x^2 = 16
                ]
                [
                x^2 = \frac{16}{4}
                ]
                [
                x^2 = 4
                ]
                [
                x = \pm \sqrt{4}
                ]
                [
                x = \pm 2
                ]

                Assim, as raízes da equação ( 4x^2 - 16 = 0 ) são ( x = -2 ) e ( x = 2 ).

                Agora, vamos a outro exemplo prático. Suponha que queremos encontrar o valor de ( x ) para que a área de
                um retângulo seja igual a 2. Sabemos que a área de um retângulo é dada pelo produto de sua base pela
                altura. A base é ( x - 2 ) e a altura é ( x - 1 ), então temos a equação:

                [
                (x - 2)(x - 1) = 2
                ]

                Multiplicando todos os termos, obtemos:

                [
                x^2 - x - 2x + 2 = 2
                ]
                [
                x^2 - 3x + 2 - 2 = 0
                ]
                [
                x^2 - 3x = 0
                ]

                Essa é uma equação incompleta do segundo grau, pois ( c = 0 ). Podemos resolvê-la por fatoração.
                Colocamos o ( x ) em evidência:

                [
                x(x - 3) = 0
                ]

                Para que o produto seja igual a zero, é necessário que ( x = 0 ) ou ( x - 3 = 0 ). No entanto,
                substituindo ( x = 0 ), as medidas dos lados do retângulo ficariam negativas, o que não é possível.
                Portanto, descartamos essa solução e ficamos com:

                [
                x - 3 = 0
                ]
                [
                x = 3
                ]

                Assim, o valor de ( x ) para que a área do retângulo seja igual a 2 é ( x = 3 ).

                <!-- colocar imagem -->


            </p>
        </div>

        <h1 class="titulo">Fórmula de Bhaskara</h1>


        <p class="text"> Quando uma equação do segundo grau é completa, a maneira de encontrar suas raízes é através da
            Fórmula de Bhaskara. A fórmula é a seguinte:

            [
            x = \frac{-b \pm \sqrt{\Delta}}{2a}
            ]

            Na fórmula de Bhaskara, encontramos o símbolo ( \Delta ) (delta), que é conhecido como discriminante. O
            valor de ( \Delta ) determina quantas raízes reais a equação terá. Para calcular ( \Delta ), usamos a
            seguinte fórmula:

            [
            \Delta = b^2 - 4ac
            ]

            Ao resolver uma equação do segundo grau com a Fórmula de Bhaskara, é necessário seguir alguns passos. O
            primeiro passo é identificar os coeficientes ( a ), ( b ) e ( c ) na equação. Nem sempre os termos aparecem
            na mesma ordem, então é importante saber identificar cada coeficiente corretamente: ( a ) é o número que
            acompanha ( x^2 ), ( b ) é o número que acompanha ( x ), e ( c ) é o termo constante, que não tem ( x ).

            O segundo passo é calcular o valor de ( \Delta ). Para isso, substituímos os valores de ( a ), ( b ) e ( c )
            na fórmula de ( \Delta ). O valor de ( \Delta ) nos dá uma ideia do número de raízes que a equação terá. Se
            ( \Delta ) for maior que zero (( \Delta > 0 )), a equação terá duas raízes reais e distintas. Se ( \Delta )
            for igual a zero (( \Delta = 0 )), a equação terá uma única raiz real. Caso ( \Delta ) seja negativo ((
            \Delta < 0 )), a equação não terá raízes reais. O terceiro passo é calcular as raízes. Se ( \Delta ) for
                negativo, a equação não possui raízes reais, e não é necessário continuar o cálculo. Se ( \Delta ) for
                maior ou igual a zero, substituímos os coeficientes na Fórmula de Bhaskara e calculamos as raízes. Por
                exemplo, para resolver a equação ( 2x^2 - 3x - 5=0 ), começamos identificando os coeficientes: ( a=2 ),
                ( b=-3 ), e ( c=-5 ). O próximo passo é calcular ( \Delta ): [ \Delta=(-3)^2 - 4 \times (-5) \times 2=9
                + 40=49 ] Como ( \Delta ) é positivo, podemos encontrar duas raízes distintas. Substituímos os valores
                de ( a ), ( b ) e ( \Delta ) na fórmula de Bhaskara e resolvemos: [ x_1=\frac{-(-3) + \sqrt{49}}{2
                \times 2}=\frac{3 + 7}{4}=\frac{10}{4}=\frac{5}{2} ] [ x_2=\frac{-(-3) - \sqrt{49}}{2 \times 2}=\frac{3
                - 7}{4}=\frac{-4}{4}=-1 ] Portanto, as raízes da equação ( 2x^2 - 3x - 5=0 ) são ( x=\frac{5}{2} ) e (
                x=-1 ). </p>

                <h1 class="titulo">Sistema de Equações do 2º Grau</h1>

                <p class="text">
                <p class="text">Quando procuramos encontrar os valores de duas incógnitas diferentes que satisfaçam
                    simultaneamente duas equações, estamos lidando com um sistema de equações. Esse sistema pode
                    envolver equações do primeiro grau ou do segundo grau. Para resolver esse tipo de sistema, podemos
                    utilizar métodos como a substituição ou a adição.

                    Por exemplo, considere o seguinte sistema de equações:

                    [
                    3x^2 - y = 5
                    ]
                    [
                    y - 6x = 4
                    ]

                    Para resolver esse sistema, podemos usar o método da adição. Nesse método, somamos os termos
                    semelhantes das duas equações, o que permite reduzir o sistema a uma única equação. Após simplificar
                    os termos, podemos obter uma equação quadrática.

                    Neste caso, a equação resultante da adição pode ser simplificada ainda mais por 3, o que nos dá a
                    equação ( x^2 - 2x - 3 = 0 ). Agora, resolvemos essa equação quadrática aplicando a Fórmula de
                    Bhaskara. Primeiro, calculamos o discriminante ( \Delta ):

                    [
                    \Delta = (-2)^2 - 4(1)(-3) = 4 + 12 = 16
                    ]

                    Com ( \Delta = 16 ), que é positivo, podemos encontrar duas raízes distintas para a equação. Usando
                    a Fórmula de Bhaskara, obtemos:

                    [
                    x_1 = \frac{-(-2) + \sqrt{16}}{2 \cdot 1} = \frac{2 + 4}{2} = 3
                    ]
                    [
                    x_2 = \frac{-(-2) - \sqrt{16}}{2 \cdot 1} = \frac{2 - 4}{2} = -1
                    ]

                    Agora que encontramos os valores de ( x ), devemos substituir esses valores em uma das equações
                    originais para encontrar os valores de ( y ).

                    Substituindo ( x = 3 ) na segunda equação:

                    [
                    y - 6(3) = 4 \quad \Rightarrow \quad y - 18 = 4 \quad \Rightarrow \quad y = 22
                    ]

                    Substituindo ( x = -1 ) na segunda equação:

                    [
                    y - 6(-1) = 4 \quad \Rightarrow \quad y + 6 = 4 \quad \Rightarrow \quad y = -2
                    ]

                    Portanto, os valores que satisfazem o sistema de equações são ( (3, 22) ) e ( (-1, -2) ).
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