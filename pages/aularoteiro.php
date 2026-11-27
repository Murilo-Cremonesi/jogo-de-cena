<?php
$titulo    = "Introdução ao Roteiro Cinematográfico";
$subtitulo = "Tudo começa na página: aprenda como uma história se transforma em filme.";

$banner = [
    "imagem" => "../images/lumet.jpg",
    "alt"    => "Cena clássica de Viagem à Lua (1902): a Lua com um rosto, atingida por uma cápsula espacial"
];

// Cada item é uma seção da aula (texto + foto). Para criar outra, copie um bloco.
// As seções pares ficam com a foto à esquerda automaticamente.
$secoes = [
    [
        "titulo" => "o que é um roteiro?",
        "paragrafos" => [
            "O roteiro é o documento que descreve um filme antes de ele existir. Nele estão as cenas, as ações dos personagens e os diálogos, escritos de modo que toda a equipe — direção, fotografia, arte e atores — consiga imaginar o que precisa ser filmado.",
            "Ao contrário de um romance, o roteiro só conta o que pode ser visto e ouvido: pensamentos e sentimentos precisam aparecer em gestos, imagens e falas. O formato também é padronizado. Cada cena começa com um cabeçalho que indica se ela é interna ou externa (INT. ou EXT.), o local e o momento do dia, e o texto é escrito sempre no presente."
        ],
        "imagem" => "../images/roteiro.png",
        "alt"    => "Mão escrevendo em uma folha de roteiro"
    ],
    [
        "titulo" => "a estrutura em três atos",
        "paragrafos" => [
            "A maioria dos filmes se organiza em três partes. No primeiro ato conhecemos o protagonista, o mundo em que ele vive e o conflito que muda tudo. No segundo ato ele enfrenta obstáculos cada vez maiores. No terceiro, a história chega ao clímax, o ponto de maior tensão, e o conflito se resolve.",
            "As reviravoltas ajudam a manter o público atento. Em Psicose (1960), de Alfred Hitchcock, a história muda de rumo de um jeito tão inesperado que a plateia passa a não saber mais o que esperar, e a cena do chuveiro virou símbolo desse tipo de surpresa."
        ],
        "imagem" => "../images/psycho.jpg",
        "alt"    => "Cena do chuveiro de Psicose (1960), em preto e branco, com o rosto de uma mulher gritando"
    ],
    [
        "titulo" => "personagens e diálogos",
        "paragrafos" => [
            "Bons personagens querem algo e enfrentam obstáculos para conseguir. É esse desejo que move a história. O diálogo, por sua vez, deve revelar quem a pessoa é e o que ela esconde, sem explicar tudo. É o princípio do “mostre, não conte”: no cinema, o que fica nas entrelinhas costuma valer mais do que o que é dito.",
            "Em Doze Homens e uma Sentença (1957), de Sidney Lumet, quase todo o filme se passa em uma única sala. São os personagens e as conversas, e não a ação, que prendem o espectador do começo ao fim."
        ],
        "imagem" => "../images/12angry.jpg",
        "alt"    => "Os jurados de Doze Homens e uma Sentença (1957) lado a lado, em preto e branco"
    ]
];

// Última seção: resumo, botões e foto
$resumo = [
    "titulo" => "para fixar",
    "pontos" => [
        "Roteiro é texto feito para ser visto e ouvido, não apenas lido.",
        "Os três atos: apresentação, confronto e resolução.",
        "O personagem quer algo, e o obstáculo é o que gera a história.",
        "No diálogo, mostre em vez de explicar."
    ],
    "imagem" => "../images/cinema.jpg",
    "alt"    => "Plateia de cinema usando óculos 3D, em preto e branco"
];

$quiz    = "../quiz_roteiro.php";   // null quando a aula não tem quiz
$proxima = "aulafoto.php";   // null quando não há próxima aula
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
    <img src="<?= htmlspecialchars($banner['imagem']) ?>"
         alt="<?= htmlspecialchars($banner['alt']) ?>">
  </div>

  <main class="conteudo">

    <?php foreach ($secoes as $i => $secao): ?>

      <section class="apresentacao compacta<?= $i % 2 ? ' invertida' : '' ?>">

        <div class="texto">
          <h2><?= htmlspecialchars($secao['titulo']) ?></h2>

          <?php foreach ($secao['paragrafos'] as $paragrafo): ?>
            <p><?= htmlspecialchars($paragrafo) ?></p>
          <?php endforeach; ?>
        </div>

        <div class="imagem">
          <img src="<?= htmlspecialchars($secao['imagem']) ?>"
               alt="<?= htmlspecialchars($secao['alt']) ?>">
        </div>

      </section>

    <?php endforeach; ?>

    <section class="apresentacao compacta<?= count($secoes) % 2 ? ' invertida' : '' ?>">

      <div class="texto">
        <h2><?= htmlspecialchars($resumo['titulo']) ?></h2>

        <ul>
          <?php foreach ($resumo['pontos'] as $ponto): ?>
            <li><?= htmlspecialchars($ponto) ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="botoes">
          <?php if ($quiz): ?>
            <a href="<?= htmlspecialchars($quiz) ?>" class="botao">FAZER O QUIZ</a>
          <?php endif; ?>

          <?php if ($proxima): ?>
            <a href="<?= htmlspecialchars($proxima) ?>" class="botao">PRÓXIMA AULA</a>
          <?php endif; ?>

          <a href="trilha.php" class="botao">VOLTAR PARA A TRILHA</a>
        </div>
      </div>

      <div class="imagem">
        <img src="<?= htmlspecialchars($resumo['imagem']) ?>"
             alt="<?= htmlspecialchars($resumo['alt']) ?>">
      </div>

    </section>

  </main>

</body>
</html>
