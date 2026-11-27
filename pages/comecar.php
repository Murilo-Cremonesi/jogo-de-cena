<?php
$titulo = "Comece por aqui!";

$caminhos = [
    [
        "titulo" => "Comece pela Fotografia",
        "imagem" => "../img/foto.png",
        "link"   => "../quiz_fotografia.php",
        "alt"    => "Câmera de cinema antiga"
    ],
    [
        "titulo" => "Comece pelo Roteiro",
        "imagem" => "../img/roteiro.png",
        "link"   => "../quiz_roteiro.php",
        "alt"    => "Mão escrevendo um roteiro"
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

  <div class="banner">
    <img src="../img/makeoff.png" alt="Equipe gravando uma cena com claquete">
  </div>

  <main class="aulas">
    <h2>por onde quer começar?</h2>

    <div class="grade-aulas poucos">
      <?php foreach ($caminhos as $caminho): ?>

        <a href="<?= htmlspecialchars($caminho['link']) ?>" class="card-aula">
          <span><?= htmlspecialchars($caminho['titulo']) ?></span>
          <img src="<?= htmlspecialchars($caminho['imagem']) ?>"
               alt="<?= htmlspecialchars($caminho['alt']) ?>">
        </a>

      <?php endforeach; ?>
    </div>

    <a href="../Index.php" class="botao voltar">VOLTAR PARA O INÍCIO</a>
  </main>

</body>
</html>
