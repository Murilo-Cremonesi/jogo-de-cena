<!--
DECLARAÇÃO DE USO DE INTELIGÊNCIA ARTIFICIAL

Ferramenta: ClaudeIA
Etapa: Desenvolvimento
Finalidade: Auxílio na organização da estrutura PHP
Validação: Código analisado, ajustado e testado pelo aluno.
-->
<?php
$titulo    = "Comece por aqui!";
$subtitulo = "Escolha uma área para começar ou siga a trilha completa na ordem sugerida.";


$caminhos = [
    [
        "titulo" => "Comece pelo Roteiro",
        "imagem" => "../images/roteiro.png",
        "link"   => "aularoteiro.php",
        "alt"    => "Mão escrevendo em uma folha de roteiro"
    ],
    [
        "titulo" => "Comece pela Fotografia",
        "imagem" => "../images/foto.png",
        "link"   => "aulafoto.php",
        "alt"    => "Câmera de cinema antiga, em preto e branco"
    ],
    [
        "titulo" => "Comece pela Direção",
        "imagem" => "../images/kubrick.png",
        "link"   => "auladir.php",
        "alt"    => "Diretor operando uma câmera de cinema ao ar livre, em preto e branco"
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

  <div class="banner">
    <img src="../images/makeoff.png" alt="Equipe gravando uma cena com claquete, em preto e branco">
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

    <div class="acoes">
      <a href="trilha.php" class="botao">VER A TRILHA COMPLETA</a>
      <a href="../Index.php" class="botao botao-claro">VOLTAR PARA O INÍCIO</a>
    </div>
  </main>

</body>
</html>
