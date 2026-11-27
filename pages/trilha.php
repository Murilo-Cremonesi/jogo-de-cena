<?php
$titulo = "Trilha do conhecimento";

// Cada etapa da trilha. Para criar outra, copie um bloco.
$etapas = [
    [
        "titulo" => "Introdução ao Roteiro",
        "texto"  => "Descrição curta da etapa.",
        "link"   => "../aularoteiro.php",
        "botao"  => "VER AULA"
    ],
    [
        "titulo" => "Introdução à Fotografia",
        "texto"  => "Descrição curta da etapa.",
        "link"   => "../aulafoto.php",
        "botao"  => "VER AULA"
    ],
    [
        "titulo" => "Fundamentos da Direção",
        "texto"  => "Descrição curta da etapa.",
        "link"   => "auladir.php",
        "botao"  => "VER AULA"
    ],
    [
        "titulo" => "Quiz Roteiro",
        "texto"  => "Descrição curta da etapa.",
        "link"   => "quiz_roteiro.php",
        "botao"  => "RESPONDER QUIZ"
    ],

        [
        "titulo" => "Quiz Fotografia",
        "texto"  => "Descrição curta da etapa.",
        "link"   => "quiz_fotografia.php",
        "botao"  => "RESPONDER QUIZ"
    ]


];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $titulo ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <header class="faixa-vermelha">
    <h1><?= $titulo ?></h1>
    <hr>
    <p>textinho legal aqui</p>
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
  </main>

</body>
</html>
