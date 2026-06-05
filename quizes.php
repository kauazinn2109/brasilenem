<?php
session_start();

$questoes = [

    [
        "pergunta" => "Qual foi a principal atividade econômica do Brasil Colonial?",
        "alternativas" => [
            "Mineração",
            "Produção de açúcar",
            "Café",
            "Industrialização"
        ],
        "correta" => 1,
        "explicacao" => "Durante grande parte do período colonial, a produção açucareira foi a principal atividade econômica brasileira."
    ],

    [
        "pergunta" => "Quem proclamou a Independência do Brasil?",
        "alternativas" => [
            "Tiradentes",
            "Dom João VI",
            "Dom Pedro I",
            "Getúlio Vargas"
        ],
        "correta" => 2,
        "explicacao" => "A Independência foi proclamada por Dom Pedro I em 7 de setembro de 1822."
    ],

    [
        "pergunta" => "A Lei Áurea aboliu:",
        "alternativas" => [
            "Os impostos",
            "A escravidão",
            "A monarquia",
            "As capitanias"
        ],
        "correta" => 1,
        "explicacao" => "A Lei Áurea, assinada em 1888, extinguiu oficialmente a escravidão."
    ],

    [
        "pergunta" => "A Política do Café com Leite ocorreu durante:",
        "alternativas" => [
            "Era Vargas",
            "Ditadura Militar",
            "República Velha",
            "Brasil Colonial"
        ],
        "correta" => 2,
        "explicacao" => "A Política do Café com Leite marcou a República Velha."
    ],

    [
        "pergunta" => "A CLT foi criada durante o governo:",
        "alternativas" => [
            "Getúlio Vargas",
            "Juscelino Kubitschek",
            "Dom Pedro II",
            "Floriano Peixoto"
        ],
        "correta" => 0,
        "explicacao" => "A Consolidação das Leis do Trabalho foi criada em 1943 por Getúlio Vargas."
    ]

];

$total = count($questoes);

if (!isset($_SESSION['indice'])) {
    $_SESSION['indice'] = 0;
    $_SESSION['acertos'] = 0;
}

$feedback = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $indice = $_SESSION['indice'];

    if (isset($_POST['resposta'])) {

        if ($_POST['resposta'] == $questoes[$indice]['correta']) {

            $_SESSION['acertos']++;
            $feedback = "<div class='certo'>✅ Resposta correta!</div>";
        } else {

            $feedback = "<div class='erro'>❌ Resposta incorreta!</div>";
        }

        $feedback .= "<p class='explicacao'>" . $questoes[$indice]['explicacao'] . "</p>";

        $_SESSION['indice']++;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Quizes | BrasilENEM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/quizes.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Erica+One&family=Limelight&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Ultra&display=swap" rel="stylesheet">

</head>

<body>

    <div class="container">

        <h1>Quiz BrasilENEM</h1>

        <?php

        if ($_SESSION['indice'] >= $total) {

            $porcentagem = ($_SESSION['acertos'] / $total) * 100;

            echo "<div class='resultado'>";

            echo "<h2>🏆 Resultado Final</h2>";

            echo "<p>Você acertou " . $_SESSION['acertos'] . " de " . $total . " questões.</p>";

            echo "<h3>" . round($porcentagem) . "%</h3>";

            if ($porcentagem >= 80) {

                echo "<p>Excelente domínio do conteúdo!</p>";
            } elseif ($porcentagem >= 60) {

                echo "<p>Bom desempenho. Continue revisando.</p>";
            } else {

                echo "<p>Revise os resumos e tente novamente.</p>";
            }

            echo "<div class='botoes-finais'>";

            echo "<a href='reiniciarquiz.php' class='btn'>
            Refazer Quiz
          </a>";

            echo "<a href='index.php' class='btn voltar'>
            Voltar ao Site
          </a>";

            echo "</div>";

            echo "</div>";
        } else {

            $indice = $_SESSION['indice'];

        ?>

            <div class="progresso">

                <div class="barra"
                    style="width: <?php echo ($indice / $total) * 100; ?>%">
                </div>

            </div>

            <p class="contador">
                Questão <?php echo $indice + 1; ?> de <?php echo $total; ?>
            </p>

            <?php echo $feedback; ?>

            <form method="POST">

                <h2>
                    <?php echo $questoes[$indice]['pergunta']; ?>
                </h2>

                <?php

                foreach ($questoes[$indice]['alternativas'] as $chave => $alt) {

                    echo "
<label class='alternativa'>
<input type='radio' name='resposta' value='$chave' required>
$alt
</label>
";
                }

                ?>

                <button type="submit">
                    Responder
                </button>

            </form>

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