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

    <h1 class="newName">Química</h1>

    <div class="contents">
        <div class="modelosatomicos">
            <h1 class="titulo" href="">Evolução dos modelos atômicos</h1>

            <p class="text">A evolução dos modelos atômicos é uma história de tentativas de entender a estrutura da
                matéria, baseada em descobertas e avanços científicos ao longo dos séculos. O conceito de átomo tem suas
                origens na Grécia antiga, com os filósofos Demócrito e Leucipo, no século V a.C., que definiram o átomo
                (do grego "atomos", que significa "indivisível") como a partícula fundamental e indivisível que
                constituía toda a matéria. No entanto, o desenvolvimento dos modelos atômicos, como os conhecemos hoje,
                aconteceu apenas entre os séculos XIX e XX, quando novas evidências experimentais começaram a surgir.

                O primeiro modelo atômico cientificamente proposto foi o de John Dalton, em 1803. Dalton imaginava os
                átomos como pequenas esferas sólidas, indivisíveis e de massa constante, que se combinavam para formar
                compostos. Esse modelo ficou conhecido como o "modelo bola de bilhar", pois a ideia central era que os
                átomos eram partículas compactas e indestrutíveis, sem estrutura interna.

                Com o avanço da ciência, em 1898, J.J. Thomson propôs um novo modelo, com base nos experimentos com
                raios catódicos. Ele sugeriu que os átomos eram compostos por uma esfera de carga positiva, na qual
                estavam incrustados elétrons, como passas em um pudim. Esse modelo ficou conhecido como o "modelo pudim
                de passas". A principal inovação de Thomson foi a introdução da ideia de que os átomos possuíam uma
                estrutura interna com partículas carregadas negativamente, os elétrons.

                Em 1911, Ernest Rutherford, após seus experimentos com partículas alfa, revelou que o átomo tinha um
                núcleo denso e pequeno, carregado positivamente, onde se concentrava quase toda a massa do átomo. Ao
                redor do núcleo, os elétrons estavam distribuídos em órbitas. Esse modelo ficou conhecido como "modelo
                nuclear", e a grande inovação foi a ideia de que a maior parte do volume do átomo era espaço vazio, com
                a massa concentrada no núcleo.

                No início do século XX, em 1913, Niels Bohr fez novas contribuições, explicando os resultados da
                espectroscopia atômica. Ele propôs que os elétrons não se moviam de forma aleatória ao redor do núcleo,
                mas sim em órbitas fixas e quantizadas, com energias específicas. Esse modelo ficou conhecido como
                "modelo planetário", pois os elétrons se moviam em órbitas como os planetas ao redor do sol. Bohr também
                introduziu a ideia de que os elétrons podiam saltar de uma órbita para outra, emitindo ou absorvendo
                quantidades discretas de energia.

                Com o desenvolvimento da mecânica quântica, em 1926, o modelo atômico foi ainda mais refinado por
                científicos como Werner Heisenberg e Erwin Schrödinger. O modelo quântico, também conhecido como "modelo
                da nuvem eletrônica", sugere que os elétrons não seguem órbitas bem definidas, mas sim que estão
                distribuídos em regiões de alta probabilidade chamadas orbitais. Essas orbitais representam zonas onde é
                mais provável encontrar os elétrons, mas sem um caminho fixo, desafiando a visão clássica de órbitas
                determinadas. Esse modelo forneceu uma descrição mais precisa e abrangente da realidade subatômica,
                incorporando os princípios da mecânica quântica.

                A história dos modelos atômicos reflete como o conhecimento científico evolui ao longo do tempo, com
                cada modelo sendo uma tentativa de explicar as descobertas e de acomodar as novas evidências
                experimentais, até chegarmos à compreensão mais precisa que temos atualmente da estrutura atômica.
            </p>


            <h1 class="titulo" href="">Modelo atômico de Dalton</h1>

            <p class="text">A primeira tentativa reconhecida de descrever a estrutura dos átomos foi realizada pelo
                cientista inglês John Dalton (1766-1844), que, em 1803, propôs um modelo conhecido popularmente como
                “bola de bilhar”. Nesse modelo, Dalton concebia o átomo como uma esfera maciça, indivisível e
                indestrutível, representando a menor unidade da matéria, que não podia ser dividida ou transformada em
                outra substância. Essa visão estabeleceu as bases para a química moderna ao sugerir que diferentes
                elementos são formados por átomos distintos, cada um com suas próprias características específicas.
                Segundo Dalton, todas as substâncias são formadas por átomos, que são as unidades fundamentais da
                matéria. Ele acreditava que os átomos de um mesmo elemento químico são idênticos em tamanho e
                propriedades, enquanto os átomos de elementos diferentes apresentam características distintas. Além
                disso, Dalton explicou que as substâncias resultam de reações químicas, que ocorrem pela recombinação
                desses átomos em proporções específicas. No entanto, sua teoria possuía limitações, pois na época ainda
                não se conheciam os elétrons. Assim, Dalton não considerou a existência dessas partículas subatômicas,
                que hoje sabemos serem componentes essenciais da estrutura atômica.
            </p>



            <h1 class="titulo">Modelo atômico de Thomson<h1>

                    <p class="text">Joseph John Thomson (1856‑1940) foi o cientista responsável pela descoberta dos
                        elétrons, partículas com carga negativa presentes nos átomos. Essa descoberta revolucionou o
                        entendimento da estrutura atômica, derrubando a teoria de Dalton que considerava o átomo
                        indivisível, ao demonstrar que ele é composto por partículas menores. Com base nessa ideia,
                        Thomson propôs um modelo conhecido como “pudim de passas”, no qual o átomo é representado como
                        uma esfera carregada positivamente, na qual os elétrons estão distribuídos e fixados. Segundo
                        Thomson, o átomo é eletricamente neutro, pois as cargas negativas dos elétrons compensam a carga
                        positiva da esfera, e há uma repulsão entre os elétrons que estão distribuídos de forma
                        equilibrada ao longo da estrutura. Apesar da importância dessa contribuição, o modelo de Thomson
                        apresentava limitações, pois não considerava que a carga positiva não está distribuída
                        uniformemente por toda a esfera, mas sim concentrada em partículas chamadas prótons, cuja
                        existência foi identificada em 1886 por Eugene Goldstein e confirmada posteriormente por Ernest
                        Rutherford.
                    </p>

                    <h1 class="titulo">Modelo atômico de Rutherford</h1>

                    <p class="text">Através de seus experimentos, Ernest Rutherford (1871‑1937) demonstrou que o átomo
                        não é uma partícula indivisível, como se acreditava anteriormente, mas sim uma estrutura
                        composta por partículas menores. Em 1911, Rutherford propôs um modelo no qual o átomo possui um
                        núcleo central, carregado positivamente, onde está concentrada a maior parte da sua massa,
                        enquanto os elétrons, muito mais leves, giram ao redor desse núcleo em uma região chamada
                        eletrosfera, que é composta predominantemente por espaços vazios. Esse modelo representou um
                        avanço significativo, pois introduziu a ideia de um núcleo denso e compacto e explicou a
                        predominância do vazio dentro do átomo. No entanto, o modelo de Rutherford apresentava
                        limitações, pois o núcleo não é formado apenas por partículas de carga positiva; ele também
                        contém nêutrons, descobertos posteriormente por James Chadwick em 1932. Além disso, o modelo não
                        conseguia explicar adequadamente a emissão de luz pelos átomos, um fenômeno que seria
                        esclarecido apenas com o desenvolvimento de teorias posteriores.
                    </p>


                    <h1 class="titulo">Modelo atômico de Bohr</h1>

                    <p class="text">Buscando explicar por que os elementos emitem cores características quando
                        submetidos a determinadas condições, e baseado no modelo atômico de Rutherford, Niels Bohr
                        (1885-1962) propôs em 1913 uma teoria que explicava a emissão de luz em frequências específicas.
                        Segundo seu modelo, os elétrons se movimentam ao redor do núcleo em camadas circulares fixas,
                        chamadas níveis de energia, cada uma com um valor energético definido. Para que um elétron passe
                        para uma camada mais externa, é necessário que ele absorva energia; ao retornar para uma camada
                        mais próxima do núcleo, ele libera essa energia na forma de luz. Embora o modelo de Bohr tenha
                        sido fundamental para compreender os espectros atômicos, ele apresenta limitações, pois não é
                        correto afirmar que os elétrons seguem trajetórias fixas e bem definidas ao redor do núcleo,
                        como planetas orbitando o Sol, como sugerido inicialmente por Bohr.
                    </p>


                    <h1 class="titulo">Modelo atômico quântico</h1>

                    <p class="text">O modelo atômico quântico, desenvolvido a partir de contribuições de diversos
                        cientistas, busca descrever a estrutura do átomo de forma mais precisa e complexa, combinando
                        diferentes estudos da mecânica quântica. Nesse modelo, o núcleo é composto por prótons, que
                        possuem carga positiva, e nêutrons, partículas neutras, enquanto os elétrons, com carga
                        negativa, formam uma nuvem eletrônica ao redor do núcleo. Ao contrário dos modelos anteriores,
                        os elétrons não se movimentam em órbitas fixas, mas sim em orbitais, que são regiões
                        tridimensionais no espaço onde há maior probabilidade de encontrá-los em um dado momento. A
                        posição exata dos elétrons não pode ser determinada com precisão, sendo possível apenas calcular
                        a probabilidade de sua localização em determinadas regiões ao redor do núcleo. Para descrever
                        essas características, são utilizados os números quânticos: o número quântico principal (n) que
                        indica os níveis de energia ou camadas eletrônicas; o número quântico secundário (l), que
                        especifica os subníveis de energia dentro dessas camadas; e o número quântico magnético (m), que
                        determina a orientação dos orbitais onde os elétrons podem ser encontrados. Dessa forma, o
                        modelo quântico oferece uma visão mais realista e detalhada da estrutura atômica, fundamentada
                        nos princípios da mecânica quântica.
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