<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrasilENEM</title>


    <!-- links css e favicon -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">

    <!-- links googlefonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Erica+One&family=Limelight&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Ultra&display=swap" rel="stylesheet">


</head>

<body>

    <!-- mavbar -->
    <header>
        <nav>
            <a class="logo" href=""><img src="img/logobrenem.png" width=130></a>
            <div class="mobile-menu">
                <div class="line1"></div>
                <div class="line2"></div>
                <div class="line3"></div>
            </div>

            <ul class="nav-list">
                <li><a href="#resumos">Resumos</a></li>
                <li><a href="#repertorios">Repertórios</a></li>
                <li><a href="quizes.php">Quizes</a></li>
                <li><a href="simulados.php">Simulados</a></li>
                <li><a href="sobre.php">Sobre</a></li>
            </ul>
        </nav>
    </header>

    <!-- tela incial -->

    <div class="tela-inicial" id="tela-inicial">

        <h4>Entenda o Brasil, domine o ENEM</h4>
        <div class="h1">
            <h1 id=h1p1>Brasil</h1>
            <h1 id=h1p2>ENEM</h1>
        </div>
        <p>Revise os principais tópicos de História do Brasil com resumos completos, cards interativos e quiz para testar seus conhecimentos.</p>

        <a href="#resumos"><button type="button">Estudar</button></a>
    </div>


    <!-- resumos-->
    <section id="resumos">
        <div class="cards">
            <div class="card">
                <div class="card-imagem">
                    <img src="img/brasilcolonia.jpg">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>

                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Período em que o Brasil esteve sob domínio de Portugal, entre 1500 e 1822.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        Durante a colonização, a economia brasileira foi baseada principalmente na produção de açúcar e no trabalho escravo. A sociedade era organizada de forma desigual, concentrando riquezas nas mãos dos grandes proprietários rurais.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Economia açucareira, escravidão, sociedade colonial e relação entre colônia e metrópole.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        O açúcar foi o principal produto de exportação do Brasil por mais de um século.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Açúcar • Latifúndio • Escravidão • Portugal • Colônia
                    </p>
                </div>
            </div>

            <p>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/inconfidenciamineira.jpg" alt="Imagem do módulo">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>



                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Período marcado pela exploração do ouro e pelo surgimento de movimentos contrários ao domínio português.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        A descoberta de ouro em Minas Gerais trouxe riqueza para Portugal e transformou a economia colonial. O aumento dos impostos gerou insatisfação, contribuindo para o surgimento da Inconfidência Mineira.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Ciclo do Ouro, Derrama, Tiradentes e influência do Iluminismo.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        Tiradentes foi o único participante da Inconfidência executado pela Coroa Portuguesa.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Ouro • Tiradentes • Derrama • Iluminismo • Minas Gerais
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/independenciadobrasil.jpg" alt="Imagem do módulo">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Processo que resultou na separação política entre Brasil e Portugal em 1822.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        Liderado por Dom Pedro I, o processo garantiu a autonomia política do Brasil, mas manteve diversas estruturas sociais e econômicas do período colonial.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Processo de independência, formação do Estado Nacional e permanências coloniais.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        Mesmo após a independência, o Brasil continuou sendo uma monarquia.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        1822 • Dom Pedro I • Independência • Monarquia • Portugal
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/republicavelha.jpg">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Primeira fase da República brasileira, entre 1889 e 1930.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        Foi marcada pelo domínio político das oligarquias rurais. O coronelismo e o voto de cabresto garantiam o controle das eleições.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Coronelismo, oligarquias, Política do Café com Leite e exclusão política.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        O voto secreto só foi implantado em 1932.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Coronelismo • Oligarquias • Café com Leite • Voto de Cabresto
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/escravidaoeabolicao.jpg">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Período marcado pela utilização da mão de obra escravizada e pelo processo que levou ao fim da escravidão.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        Milhões de africanos foram trazidos ao Brasil para trabalhar em diversas atividades econômicas. A resistência dos escravizados e a luta abolicionista contribuíram para a Lei Áurea.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Racismo estrutural, resistência negra, quilombos e consequências da abolição.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        O Brasil foi o último país das Américas a abolir oficialmente a escravidão.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Lei Áurea • Quilombos • Palmares • Abolição • Resistência
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/eravargas.jpg">
                </div>

                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Período em que Getúlio Vargas governou o Brasil entre 1930 e 1945.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        O governo Vargas promoveu a industrialização do país e criou importantes leis trabalhistas. O Estado Novo concentrou poderes e limitou a democracia.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        CLT, direitos trabalhistas, Estado Novo e industrialização.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        A CLT foi criada em 1943.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Getúlio Vargas • CLT • Estado Novo • Industrialização
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-imagem">
                    <img src="img/ditaduramilitar.jpg">
                </div>
                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Regime autoritário que governou o Brasil entre 1964 e 1985.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        O período foi marcado pela censura, repressão política e perseguição a opositores. Apesar disso, houve crescimento econômico em determinados momentos.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Direitos humanos, censura, democracia e resistência política.
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        Muitas músicas e obras artísticas foram censuradas durante o regime.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        AI-5 • Censura • Golpe de 1964 • Redemocratização
                    </p>
                </div>
            </div>


            <div class="card">
                <div class="card-imagem">
                    <img src="img/movimentoserevoltas.jpg">
                </div>
                <div class="card-divider"></div>

                <button class="card-toggle" onclick="toggleCard(this)"> Expandir ▼</button>


                <div class="card-conteudo">
                    <p>
                        <strong>📌 O que foi?</strong><br>
                        Conjunto de movimentos populares que contestaram decisões políticas e sociais em diferentes momentos da história brasileira.
                    </p>

                    <p>
                        <strong>📝 Resumo</strong><br>
                        Movimentos como Canudos, Contestado, Revolta da Vacina e Revolta da Chibata surgiram em resposta a problemas sociais, desigualdades e ações do governo, demonstrando a insatisfação de diferentes grupos da população.
                    </p>

                    <p>
                        <strong>⚠️ Como cai no ENEM</strong><br>
                        Conflitos sociais, Resistência popular, Exclusão social, Cidadania
                    </p>

                    <p>
                        <strong>💡 Curiosidade</strong><br>
                        A Revolta da Chibata foi liderada pelo marinheiro João Cândido.
                    </p>

                    <p>
                        <strong>🧠 Palavras-chave</strong><br>
                        Canudos • Contestado • Vacina • Chibata • João Cândido
                    </p>
                </div>
    </section>


    <!-- repertorios-->
    <section id="repertorios">

        <h2>Repertórios para Redação</h2>

        <p class="subtitulo">
            Repertórios relacionados aos conteúdos de História do Brasil mais cobrados no ENEM.
        </p>

        <div class="filtro-repertorio">
            <button data-tipo="todos" class="ativo">Todos</button>
            <button data-tipo="filme">🎬 Filmes</button>
            <button data-tipo="livro">📖 Livros</button>
            <button data-tipo="fato">🏛️ Fatos Históricos</button>
        </div>

        <div class="lista-repertorios">

            <!-- QUILOMBO -->
            <div class="repertorio-card filme">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">🎬 Filme</p>

                    <h3>Quilombo</h3>

                    <p class="autor">Cacá Diegues (1984)</p>

                    <p>
                        Filme que retrata a história do Quilombo dos Palmares e a resistência negra durante o período colonial brasileiro.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Pode ser utilizado em temas sobre racismo estrutural, resistência cultural, cidadania e desigualdade social.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            O filme "Quilombo", dirigido por Cacá Diegues, evidencia a resistência da população negra diante da opressão, realidade que dialoga com os desafios atuais relacionados à igualdade racial.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

            <!-- LEI ÁUREA -->
            <div class="repertorio-card fato">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">🏛️ Fato Histórico</p>

                    <h3>Lei Áurea</h3>

                    <p class="autor">1888</p>

                    <p>
                        Lei que aboliu oficialmente a escravidão no Brasil.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Temas sobre racismo estrutural, desigualdade social e inclusão.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            Embora a Lei Áurea tenha abolido oficialmente a escravidão em 1888, a ausência de políticas de inclusão contribuiu para a permanência das desigualdades raciais na sociedade brasileira.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

            <!-- CRIAÇÃO DA CLT -->
            <div class="repertorio-card fato">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">🏛️ Fato Histórico</p>

                    <h3>Criação da CLT</h3>

                    <p class="autor">1943</p>

                    <p>
                        Consolidação das Leis do Trabalho criada durante o governo Vargas.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Direitos trabalhistas, proteção social e valorização do trabalhador.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            A criação da CLT durante o governo Vargas representou um importante avanço na garantia dos direitos dos trabalhadores brasileiros.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

            <!-- LIVRO 1822 -->
            <div class="repertorio-card livro">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">📖 Livro</p>

                    <h3>1822</h3>

                    <p class="autor">Laurentino Gomes</p>

                    <p>
                        Obra que aborda os acontecimentos que levaram à Independência do Brasil.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Formação da cidadania brasileira e construção do Estado Nacional.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            Conforme relata Laurentino Gomes na obra "1822", a independência brasileira foi marcada por acordos políticos que preservaram privilégios de grupos dominantes.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

            <!-- OLGA -->
            <div class="repertorio-card filme">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">🎬 Filme</p>

                    <h3>Olga</h3>

                    <p class="autor">Jayme Monjardim (2004)</p>

                    <p>
                        Filme baseado na história de Olga Benário, militante perseguida durante o governo Vargas.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Democracia, perseguição política, direitos humanos, autoritarismo e cidadania.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            O filme "Olga" retrata as consequências da perseguição política durante o governo Vargas, evidenciando os riscos da limitação das liberdades individuais em regimes autoritários.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

            <!-- CASA-GRANDE & SENZALA -->
            <div class="repertorio-card livro">
                <div class="repertorio-linha"></div>

                <div class="repertorio-info">
                    <p class="categoria">📖 Livro</p>

                    <h3>Casa-Grande & Senzala</h3>

                    <p class="autor">Gilberto Freyre</p>

                    <p>
                        Obra clássica que analisa a formação da sociedade brasileira durante o período colonial.
                    </p>

                    <div class="repertorio-extra">
                        <strong>Como usar:</strong>

                        <p>
                            Racismo estrutural, desigualdade social, formação cultural brasileira e heranças da escravidão.
                        </p>

                        <strong>Exemplo:</strong>

                        <p class="texto-copiar">
                            Em "Casa-Grande & Senzala", Gilberto Freyre demonstra como as relações estabelecidas durante o período colonial influenciaram a formação da sociedade brasileira, cujos reflexos ainda podem ser observados atualmente.
                        </p>

                        <button class="copiar" onclick="copiarTexto(this)">
                            Copiar repertório
                        </button>
                    </div>
                </div>

                <button class="expandir">›</button>
            </div>

        </div>

    </section>


    <!-- quiz e simulado-->
    <section id="avaliacoes">

        <h2>Teste seus conhecimentos</h2>

        <p class="subtitulo">
            Depois de estudar os resumos, pratique com quizzes rápidos ou faça simulados completos inspirados no ENEM.
        </p>

        <div class="cards-avaliacoes">

            <!-- QUIZ -->

            <div class="avaliacao-card">

                <div class="avaliacao-icone">
                    🧠
                </div>

                <h3>Quizzes</h3>

                <p>
                    Questões rápidas separadas por assunto para revisar conteúdos específicos de História do Brasil.
                </p>

                <ul>
                    <li> Correção instantânea</li>
                    <li> Feedback da resposta</li>
                    <li> Foco em um tema específico</li>
                </ul>

                <a href="quizes.php">
                    <button>Acessar Quizzes</button>
                </a>

            </div>

            <!-- SIMULADO -->

            <div class="avaliacao-card">

                <div class="avaliacao-icone">
                    📋
                </div>

                <h3>Simulados</h3>

                <p>
                    Simulados completos com vários assuntos misturados para treinar como no ENEM.
                </p>

                <ul>
                    <li> Questões de diferentes períodos</li>
                    <li> Resultado final</li>
                    <li> Preparação para a prova real</li>
                </ul>

                <a href="simulados.php">
                    <button>Acessar Simulados</button>
                </a>

            </div>

        </div>

    </section>

    <!-- rodapé-->
    <footer class="footer">
        <p>&copy; 2026 BrasilENEM — Todos os direitos reservados.</p>
        <div class="footer-links">
            <a href="">Início</a>
            <a href="sobre.php">Sobre</a>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>

</html>