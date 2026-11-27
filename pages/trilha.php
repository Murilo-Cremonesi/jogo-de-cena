<?php
$titulo    = "Trilha do conhecimento";
$subtitulo = "Siga as etapas na ordem: primeiro a aula e, quando houver, o quiz em seguida.";

// Cada etapa da trilha. Para criar outra, copie um bloco.
$etapas = [
    [
        "titulo" => "Aula: Introdução ao Roteiro",
        "texto"  => "Estrutura em três atos, personagens e diálogos: como uma história vira texto.",
        "link"   => "aularoteiro.php",
        "botao"  => "VER AULA"
    ],
    [
        "titulo" => "Quiz de Roteiro",
        "texto"  => "Dez perguntas para testar o que você aprendeu sobre roteiro.",
        "link"   => "../quiz_roteiro.php",
        "botao"  => "RESPONDER QUIZ"
    ],
    [
        "titulo" => "Aula: Introdução à Fotografia",
        "texto"  => "Luz, enquadramento, planos, ângulos e lentes: como o cinema constrói suas imagens.",
        "link"   => "aulafoto.php",
        "botao"  => "VER AULA"
    ],
    [
        "titulo" => "Quiz de Fotografia",
        "texto"  => "Dez perguntas para testar o que você aprendeu sobre fotografia.",
        "link"   => "../quiz_fotografia.php",
        "botao"  => "RESPONDER QUIZ"
    ],
    [
        "titulo" => "Aula: Fundamentos da Direção",
        "texto"  => "O olhar do diretor, a decupagem e a linguagem do set de filmagem.",
        "link"   => "auladir.php",
        "botao"  => "VER AULA"
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo) ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <header class="faixa-vermelha">
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <hr>
    <p><?= htmlspecialchars($subtitulo) ?></p>
  </header>

  <main class="aulas">
    <h2>siga a trilha</h2>

    <ol class="trilha">
      <?php foreach ($etapas as $i => $etapa): ?>

        <li class="etapa">
          <span class="etapa-numero"><?= str_pad($i + 1, 2, "0", STR_PAD_LEFT) ?></span>

          <div class="etapa-texto">
            <h3><?= htmlspecialchars($etapa['titulo']) ?></h3>
            <p><?= htmlspecialchars($etapa['texto']) ?></p>
          </div>

          <a href="<?= htmlspecialchars($etapa['link']) ?>" class="botao">
            <?= htmlspecialchars($etapa['botao']) ?>
          </a>
        </li>

      <?php endforeach; ?>
    </ol>

    <a href="../Index.php" class="botao voltar">VOLTAR PARA O INÍCIO</a>
  </main>

</body>
</html>
