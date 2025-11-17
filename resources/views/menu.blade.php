<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/padrao.css') }}"> -->
    <link rel="stylesheet" href="padrao.css">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Home</title>
</head>

<body>
    <header id="header">
        <div class="container">
            <div class="logo">
                <a href="index.html"><img class="image" id="headerImage" src="https://wallpapers.com/images/hd/solid-grey-2560-x-1440-background-enzsh8o5afnwoy06.jpg"></a>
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

    <!-- <h1 class="titulo1">Study Now</h1> -->
    <!-- <img src="{{ asset('storage/app/public/imagens/slog1.png') }}" alt="Imagem" /> -->
    <img class="slog" src="https://drive.google.com/file/d/1qQcPJltVXJZiQvRtbjvt8_3HDxVv14tc/view?usp=sharing" alt="">
    <img class="slog" src="https://wallpapers.com/images/hd/solid-grey-2560-x-1440-background-enzsh8o5afnwoy06.jpg" alt="">
    <!-- <img src="{{ asset('../../storage/app/public/slog1.png') }}" alt="Imagem" /> -->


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

            <!-- FOOTER DESKTOP -->

            <div class="logofooter">
                <a href="index.html"><img class="image_footer" id="headerImage" src="https://blog.geekhunter.com.br/wp-content/uploads/2021/07/framework-laravel.png"></a>
            </div>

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
        color: rgb(50, 100, 156);
        background: rgb(173, 215, 230);
    }

    /* Espaço para o conteúdo ao lado da sidebar */
    body {
        margin-left: 220px;
        font-family: Arial, sans-serif;
        height: 150vh;
    }

    .imageLogo {
        display: block;
        margin: 0 auto;
        flex-direction: row;
        justify-content: center;
    }

    .contents {
        font-size: 15px;
        margin-left: 30px;
        margin-top: 30px;
        text-decoration: none;

        .content {
            color: black;
            text-decoration: none;

            .matter {
                color: black;
                text-decoration: none;
            }

            :hover {
                color: rgb(0, 123, 255);
            }

            .icon {
                width: 30px;
                height: 30px;
                margin-right: 5px;
            }
        }

        :hover {
            color: rgb(0, 123, 255);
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

    .slog {
        width: 80vh;
        display: block;
        margin: 0 auto;
        flex-direction: row;
        justify-content: center;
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