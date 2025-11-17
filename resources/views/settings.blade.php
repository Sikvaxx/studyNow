<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="padrao.css" />
    <link rel="shortcut icon" href="" type="image/x-icon" />
    <title>Português - Login</title>
</head>

<body>
    <header id="header">
        <div class="container">
            <div class="logo">
                <a href="#"><img class="image" id="headerImage"
                        src="https://blog.geekhunter.com.br/wp-content/uploads/2021/07/framework-laravel.png"
                        alt="Logo Laravel"></a>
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

    <div class="imageLogo">
        <img class="imageLogo" src="https://wallpapers.com/images/hd/solid-grey-2560-x-1440-background-enzsh8o5afnwoy06.jpg"
            alt="Logo Nike">
    </div>

    <!-- <main>
        <div class="login-wrapper">
            <h2>Perfil</h2>
            <form class="labels" action="#" method="POST">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                <label for="password">Senha:</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" required>

                <button type="submit" class="login-btn">Editar</button>
            </form>
        </div>
    </main> -->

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
                        src="https://blog.geekhunter.com.br/wp-content/uploads/2021/07/framework-laravel.png"
                        alt="Logo Footer"></a>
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

    .botoesheader a:hover {
        color: rgb(50, 105, 140);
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
        width: 80vh;
    }

    .contents {
        font-size: 15px;
        margin-left: 30px;
        margin-top: 30px;
        text-decoration: none;

        :hover {
            color: rgb(0, 123, 255);
        }

        .content {
            padding-top: 10px;
            text-decoration: none;

            .icon {
                width: 30px;
                height: 30px;
                margin-right: 5px;
            }

            .matter {
                color: black;

                :hover {
                    color: rgb(0, 123, 255);
                }
            }

            :hover {
                color: rgb(0, 123, 255);
            }
        }

        :hover {
            color: rgb(0, 123, 255);
        }
    }

    .rodape {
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

    /* Responsividade simples 
    @media (max-width: 480px) {
        body {
            margin-left: 0;
            padding: 20px;
            height: auto;
        }

        #header {
            position: relative;
            width: 100%;
            height: auto;
            flex-direction: row;
            justify-content: space-between;
            padding: 10px 15px;
        }

        .botoesheader ul {
            flex-direction: row;
            gap: 15px;
        }

        .login-wrapper {
            margin: 20px auto;
            width: 100%;
            padding: 20px;
        }
    }*/
</style>

</html>