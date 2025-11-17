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
            <h1 class="titulo">Foco Narrativo</h1>
            <p class="text">O foco narrativo é a perspectiva adotada para contar a história, o que define o tipo de
                narrador. O narrador, por sua vez, é a figura responsável por relatar os acontecimentos, sendo o
                principal elemento dentro da estrutura de uma narrativa. Ele representa a voz que transmite a história,
                orientando a maneira como o leitor a perceberá.</p>

            <p class="text">Os tipos de narrador são:</p>

            <div class="texticon">
                <p class="icon">• narrador personagem (narra em primeira pessoa).</p>
                <p class="icon">• narrador observador (narra em terceira pessoa).</p>
                <p class="icon">• narrador onisciente (narra em terceira pessoa e sabe tudo sobre a história).</p>
            </div>

            <h1 class="titulo">Narrador personagem</h1>


            <p class="text">O narrador personagem, ou narrador primeira pessoa, é um dos personagens da história,
                normalmente um dos protagonistas, ou um coadjuvante que, assim, participa nos acontecimentos relatados.
                Nesse caso, a história é narrada em 1ª pessoa do singular ou do plural (eu, nós).
                Há duas variantes de narrador personagem: narrador testemunha e narrador protagonista.</p>

            <p class="text">
            <p class="text">Exemplo de narrador personagem: “Uma noite destas, vindo da cidade para o Engenho Novo,
                encontrei num trem da Central um rapaz aqui do bairro, que eu conheço de vista e de chapéu.
                Cumprimentou-me, sentou-se ao pé de mim, falou da lua e dos ministros, e acabou recitando-me versos. A
                viagem era curta, e os versos pode ser que não fossem inteiramente maus. Sucedeu, porém, que, como eu
                estava cansado, fechei os olhos três ou quatro vezes; tanto bastou para que ele interrompesse a leitura
                e metesse os versos no bolso.” (Dom Casmurro, Machado de Assis)</p>
            </p>

            <h1 class="titulo" href="">Narrador observador</h1>

            <p class="text">O narrador observador, ou narrador terceira pessoa, observa tudo e faz o relato daquilo que
                observa, por isso, recebe o nome de observador.
                Nesse caso, o narrador não participa da história e está fora dos fatos, ou seja, ele não é um
                personagem. A história é narrada em 3ª pessoa do singular (ele/ela) ou do plural (eles/elas).

                Há duas variantes de narrador em terceira pessoa: narrador neutro (ou parcial) e narrador intruso..</p>

            <h1 class="titulo">Narrador onisciente</h1>
            <p class="text"> Aqui, devemos atentar ao conceito da palavra onisciente, a qual significa “aquele que sabe de tudo”.
                Dito isso, como foco narrativo, o narrador onisciente é aquele que conhece toda a história.

                Também possui conhecimentos sobre todos os personagens e seus pensamentos, sentimentos, passado,
                presente e futuro. A história é narrada em 3ª pessoa do singular (ele/ela) ou do plural (eles/elas).
            </p>

            <p class="text">
                Exemplo de narrador onisciente: “Um segundo depois, muito suave ainda, o pensamento ficou levemente mais
                intenso, quase tentador: não dê, elas são suas. Laura espantou-se um pouco: porque as coisas nunca eram
                dela.
                Mas estas rosas eram. Rosadas, pequenas, perfeitas: eram. Olhou-as com incredulidade: eram lindas e eram
                suas. Se conseguisse pensar mais adiante, pensaria: suas como nada até agora tinha sido.” (A Imitação da
                Rosa, Clarice Lispector).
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