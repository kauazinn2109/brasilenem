<?php

$acertos = 0;
$resultado = false;

$gabarito = [
    "q1" => "b",
    "q2" => "c",
    "q3" => "a",
    "q4" => "d",
    "q5" => "b",
    "q6" => "a",
    "q7" => "c",
    "q8" => "d",
    "q9" => "b",
    "q10" => "a"
];

if (isset($_POST["corrigir"])) {

    foreach ($gabarito as $questao => $resposta) {

        if (isset($_POST[$questao]) && $_POST[$questao] == $resposta) {
            $acertos++;
        }
    }

    $resultado = true;
    $nota = ($acertos / 10) * 100;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simulados | BrasilENEM</title>

    <link rel="stylesheet" href="css/simulados.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Erica+One&family=Limelight&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Ultra&display=swap" rel="stylesheet">

</head>

<body>

    <div class="container">

        <a href="index.php" class="voltar">
            ← Voltar ao BrasilENEM
        </a>

        <h1>Simulado BrasilENEM</h1>

        <form method="POST">

            <div class="questao">

                <h2>Questão 1</h2>

                <p class="texto-enem">
                    A economia colonial brasileira esteve baseada na grande propriedade rural, na monocultura e na utilização da mão de obra escravizada.
                </p>

                <p>
                    Esse modelo econômico contribuiu principalmente para:
                </p>

                <label><input type="radio" name="q1" value="a" required> A distribuição igualitária de terras.</label>

                <label><input type="radio" name="q1" value="b"> A concentração de riqueza e terras.</label>

                <label><input type="radio" name="q1" value="c"> O desenvolvimento industrial.</label>

                <label><input type="radio" name="q1" value="d"> A democratização da economia.</label>

            </div>

            <div class="questao">

                <h2>Questão 2</h2>

                <p class="texto-enem">
                    A Independência do Brasil ocorreu em 1822, mas não promoveu mudanças profundas na estrutura social brasileira.
                </p>

                <p>
                    Uma consequência desse processo foi:
                </p>

                <label><input type="radio" name="q2" value="a" required> O fim da escravidão.</label>

                <label><input type="radio" name="q2" value="b"> A implantação da República.</label>

                <label><input type="radio" name="q2" value="c"> A manutenção dos privilégios das elites.</label>

                <label><input type="radio" name="q2" value="d"> A reforma agrária.</label>

            </div>

            <div class="questao">

                <h2>Questão 3</h2>

                <p class="texto-enem">
                    Em 1943 foi criada a Consolidação das Leis do Trabalho (CLT), reunindo normas voltadas para a regulamentação das relações trabalhistas.
                </p>

                <p>
                    Essa medida demonstra a preocupação do governo Vargas em:
                </p>

                <label><input type="radio" name="q3" value="a" required> Fortalecer os direitos dos trabalhadores.</label>

                <label><input type="radio" name="q3" value="b"> Reduzir a presença do Estado.</label>

                <label><input type="radio" name="q3" value="c"> Acabar com os sindicatos.</label>

                <label><input type="radio" name="q3" value="d"> Incentivar a escravidão.</label>

            </div>

            <div class="questao">

                <h2>Questão 4</h2>

                <p class="texto-enem">
                    Durante a Ditadura Militar (1964-1985), diversos direitos civis foram restringidos e opositores sofreram perseguições políticas.
                </p>

                <p>
                    O contexto descrito evidencia:
                </p>

                <label><input type="radio" name="q4" value="a" required> A ampliação da democracia.</label>

                <label><input type="radio" name="q4" value="b"> O fortalecimento da participação popular.</label>

                <label><input type="radio" name="q4" value="c"> A valorização dos movimentos sociais.</label>

                <label><input type="radio" name="q4" value="d"> O caráter autoritário do regime.</label>

            </div>

            <!-- QUESTÃO 5 -->

            <div class="questao">

                <h2>Questão 5</h2>

                <p class="texto-enem">
                    Durante a República Velha (1889-1930), predominou a chamada Política do Café com Leite, caracterizada pela alternância do poder entre as oligarquias de São Paulo e Minas Gerais.
                </p>

                <p>
                    Esse sistema político demonstrava:
                </p>

                <label><input type="radio" name="q5" value="a" required> A ampla participação popular nas eleições.</label>

                <label><input type="radio" name="q5" value="b"> A concentração do poder nas elites agrárias.</label>

                <label><input type="radio" name="q5" value="c"> A ausência de fraudes eleitorais.</label>

                <label><input type="radio" name="q5" value="d"> O fortalecimento dos movimentos operários.</label>

            </div>

            <!-- QUESTÃO 6 -->

            <div class="questao">

                <h2>Questão 6</h2>

                <p class="texto-enem">
                    Inspirada pelos ideais iluministas e pela independência dos Estados Unidos, a Inconfidência Mineira foi um movimento que contestou a dominação portuguesa no final do século XVIII.
                </p>

                <p>
                    Entre os objetivos do movimento estava:
                </p>

                <label><input type="radio" name="q6" value="a" required> A busca por maior autonomia política.</label>

                <label><input type="radio" name="q6" value="b"> A defesa da escravidão indígena.</label>

                <label><input type="radio" name="q6" value="c"> O fortalecimento do absolutismo português.</label>

                <label><input type="radio" name="q6" value="d"> A manutenção dos impostos cobrados pela Coroa.</label>

            </div>

            <!-- QUESTÃO 7 -->

            <div class="questao">

                <h2>Questão 7</h2>

                <p class="texto-enem">
                    A Lei Áurea, assinada em 1888, representou o fim oficial da escravidão no Brasil.
                </p>

                <p>
                    Uma crítica frequentemente feita a essa medida é:
                </p>

                <label><input type="radio" name="q7" value="a" required> A manutenção do trabalho escravo.</label>

                <label><input type="radio" name="q7" value="b"> O fortalecimento da monarquia.</label>

                <label><input type="radio" name="q7" value="c"> A ausência de políticas de integração dos libertos.</label>

                <label><input type="radio" name="q7" value="d"> A redução dos direitos civis.</label>

            </div>

            <!-- QUESTÃO 8 -->

            <div class="questao">

                <h2>Questão 8</h2>

                <p class="texto-enem">
                    O Quilombo dos Palmares tornou-se um dos maiores símbolos da resistência negra durante o período colonial brasileiro.
                </p>

                <p>
                    A existência dos quilombos evidencia:
                </p>

                <label><input type="radio" name="q8" value="a" required> O apoio dos senhores de engenho à liberdade.</label>

                <label><input type="radio" name="q8" value="b"> A inexistência de conflitos sociais.</label>

                <label><input type="radio" name="q8" value="c"> A aceitação pacífica da escravidão.</label>

                <label><input type="radio" name="q8" value="d"> A resistência dos escravizados à opressão.</label>

            </div>

            <!-- QUESTÃO 9 -->

            <div class="questao">

                <h2>Questão 9</h2>

                <p class="texto-enem">
                    Promulgada em 1988, a atual Constituição brasileira ficou conhecida como Constituição Cidadã.
                </p>

                <p>
                    Esse apelido está relacionado:
                </p>

                <label><input type="radio" name="q9" value="a" required> À redução dos direitos sociais.</label>

                <label><input type="radio" name="q9" value="b"> À ampliação dos direitos e garantias fundamentais.</label>

                <label><input type="radio" name="q9" value="c"> Ao retorno da monarquia.</label>

                <label><input type="radio" name="q9" value="d"> À limitação da participação política.</label>

            </div>

            <!-- QUESTÃO 10 -->

            <div class="questao">

                <h2>Questão 10</h2>

                <p class="texto-enem">
                    Durante o governo de Getúlio Vargas (1930-1945), o Estado ampliou sua atuação na economia e promoveu medidas voltadas para a legislação trabalhista. Ao mesmo tempo, especialmente durante o Estado Novo, houve restrições às liberdades políticas.
                </p>

                <p>
                    Esse período da história brasileira pode ser caracterizado pela:
                </p>

                <label><input type="radio" name="q10" value="a" required> Combinação de avanços sociais com centralização do poder.</label>

                <label><input type="radio" name="q10" value="b"> Implantação imediata da democracia plena.</label>

                <label><input type="radio" name="q10" value="c"> Redução da participação do Estado na economia.</label>

                <label><input type="radio" name="q10" value="d"> Extinção das leis trabalhistas.</label>

            </div>

            <button type="submit" name="corrigir">
                Finalizar Simulado
            </button>

        </form>

        <?php

        if ($resultado) {

            echo "<div class='resultado' id='resultado'>";

            echo "<h2>Resultado Final</h2>";

            echo "<p>Você acertou $acertos de 10 questões.</p>";

            echo "<h3>$nota%</h3>";

            if ($nota >= 80) {

                echo "<p>Excelente desempenho!</p>";
            } elseif ($nota >= 60) {

                echo "<p>Bom desempenho!</p>";
            } else {

                echo "<p>Continue estudando os resumos do BrasilENEM.</p>";
            }

            echo "<h2 class='titulo-gabarito'>Gabarito</h2>";

            echo "<div class='gabarito'>";

            echo "<p><strong>1.</strong> B</p>";
            echo "<p><strong>2.</strong> C</p>";
            echo "<p><strong>3.</strong> A</p>";
            echo "<p><strong>4.</strong> D</p>";
            echo "<p><strong>5.</strong> B</p>";
            echo "<p><strong>6.</strong> A</p>";
            echo "<p><strong>7.</strong> C</p>";
            echo "<p><strong>8.</strong> D</p>";
            echo "<p><strong>9.</strong> B</p>";
            echo "<p><strong>10.</strong> A</p>";

            echo "</div>";

            echo "<div class='botoes-finais'>";

            echo "<a href='simulados.php' class='btn'>
            Refazer Simulado
          </a>";

            echo "<a href='index.php' class='btn voltar-btn'>
            Voltar ao Site
          </a>";

            echo "</div>";

            echo "</div>";
        }

        ?>

        <?php if ($resultado) { ?>

            <script>
                window.onload = function() {

                    document
                        .getElementById("resultado")
                        .scrollIntoView({
                            behavior: "smooth"
                        });

                }
            </script>

        <?php } ?>

    </div>

    <footer class="footer">
        <p>&copy; 2026 BrasilENEM — Todos os direitos reservados.</p>
        <div class="footer-links">
            <a href="index.php">Início</a>
            <a href="sobre.php">Sobre</a>
        </div>
    </footer>

</body>

</html>