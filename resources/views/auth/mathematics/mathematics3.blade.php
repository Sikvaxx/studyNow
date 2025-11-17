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
            <h1 class="titulo">Equação do Primeiro Grau</h1>
            <p class="text">As equações de primeiro grau são expressões matemáticas que representam relações de
                igualdade entre termos conhecidos e desconhecidos, sendo geralmente apresentadas na forma ( ax + b = 0
                ), onde ( a ) e ( b ) são números reais, com a condição de que ( a \neq 0 ), e ( x ) é a incógnita, ou
                seja, o valor que precisa ser determinado.

                A incógnita, que é o termo a ser encontrado, é frequentemente representada por uma letra, com as mais
                comuns sendo ( x ), ( y ) e ( z ). Em equações de primeiro grau, o expoente das incógnitas é sempre 1, o
                que significa que elas aparecem apenas de forma linear, sem potências ou raízes.

                Exemplos típicos de equações de primeiro grau incluem expressões como ( 2x = 4 ), ( 9x + 3y = 2 ) e ( 5
                = 20a + b ). Por outro lado, equações como ( 3x^2 + 5x - 3 = 0 ) ou ( x^3 + 5y = 9 ) não são do primeiro
                grau, pois envolvem expoentes maiores que 1.

                Em qualquer equação, o lado esquerdo da igualdade é conhecido como o primeiro membro, enquanto o lado
                direito é o segundo membro. Essas convenções ajudam na organização e solução das equações, facilitando a
                resolução de problemas matemáticos.



            </p>

            <h1 class="titulo">Como resolver uma equação de primeiro grau?</h1>

            <p class="text"> O objetivo ao resolver uma equação de primeiro grau é determinar o valor da incógnita, ou
                seja, encontrar o valor que torna a igualdade verdadeira. Para isso, é necessário isolar o termo
                desconhecido em um dos lados da equação, deixando os valores constantes no outro lado.

                É fundamental ter em mente

                que, ao mover um termo de um lado para o outro do sinal de igual, a operação
                realizada sobre ele precisa ser invertida para que a igualdade continue válida. Por exemplo, se um termo
                está sendo multiplicado, ele deve passar a ser dividido quando mudado de lado; se está somando, passará
                a subtrair, e vice-versa. Essa inversão de operações garante que a equação se mantenha equilibrada e que
                o valor da incógnita seja encontrado corretamente.


            </p>
        </div>

        <h1 class="titulo">Exemplo e Solução </h1>


        <p class="text"> Qual o valor da incógnita x que torna a igualdade 8x - 3 = 5 verdadeira?

            Para resolver a equação, o primeiro passo é isolar o ( x ). Começamos movendo o 3 para o outro lado do sinal
            de igual. Como ele está subtraindo, ao passar para o outro lado, ele se torna positivo. Assim, a equação
            fica:

            [
            8x = 5 + 3
            ]
            [
            8x = 8
            ]

            Agora, podemos mover o 8, que está multiplicando o ( x ), para o outro lado da equação, dividindo ambos os
            lados por 8. Isso resulta em:

            [
            x = \frac{8}{8}
            ]
            [
            x = 1
            ]

            Além disso, uma regra importante ao resolver equações de primeiro grau é que, se a variável ou a incógnita
            estiver com um coeficiente negativo, devemos multiplicar todos os termos da equação por ( -1 ) para eliminar
            o sinal negativo. Por exemplo:

            [
            -9x = -90
            ]

            Multiplicando ambos os lados por ( -1 ), obtemos:

            [
            9x = 90
            ]

            E, então, dividindo ambos os lados por 9:

            [
            x = \frac{90}{9}
            ]
            [
            x = 10
            ]


        </p>

        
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