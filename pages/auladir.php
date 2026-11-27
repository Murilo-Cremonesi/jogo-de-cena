<?php
$titulo    = "Fundamentos da Direção Cinematográfica";
$subtitulo = "O olhar do diretor: como uma ideia vira cena e como uma equipe vira filme.";

$banner = [
    "imagem" => "../images/coppola.jpg",
    "alt"    => "Cena de O Poderoso Chefão (1972), em preto e branco, com dois homens conversando em close"
];

// Cada item é uma seção da aula (texto + foto). Para criar outra, copie um bloco.
// As seções pares ficam com a foto à esquerda automaticamente.
$secoes = [
    [
        "titulo" => "o que faz um diretor?",
        "paragrafos" => [
            "O diretor é o responsável criativo do filme. Ele transforma o roteiro em imagens e sons, coordena a equipe e garante que todas as decisões — atuação, luz, cenário, figurino e trilha — contem a mesma história.",
            "Na prática, dirigir é tomar centenas de decisões ao longo de três etapas: a pré-produção, quando tudo é planejado; a filmagem, quando as cenas são gravadas; e a finalização, que inclui a edição e a mixagem de som. Antes de filmar, ele ensaia com os atores para alinhar interpretação, ritmo e intenções."
        ],
        "imagem" => "../images/depalma.jpg",
        "alt"    => "Diretor sentado em um set de filmagem, cercado por câmeras e equipamentos, em preto e branco"
    ],
    [
        "titulo" => "o olhar e a decupagem",
        "paragrafos" => [
            "Antes de filmar, o diretor decide como cada cena será contada: onde fica a câmera, quais planos serão usados e em que ordem. Esse planejamento se chama decupagem e costuma ser registrado em um storyboard, uma sequência de desenhos plano a plano, ou em uma lista de planos.",
            "No set, o ritmo é marcado por palavras simples: “Ação!” inicia a gravação e “Corta!” a encerra. Cada vez que a cena é gravada do começo ao fim, temos uma tomada, e a claquete marca o início de cada uma delas e ajuda a sincronizar imagem e som."
        ],
        "imagem" => "../images/ingmar.png",
        "alt"    => "Diretor de boina olhando por um visor, sentado em uma cadeira de set, em preto e branco"
    ],
    [
        "titulo" => "estilo e visão autoral",
        "paragrafos" => [
            "Alguns diretores desenvolvem uma assinatura reconhecível. Alfred Hitchcock, o “mestre do suspense”, usava a câmera para dar ao público informações que os personagens não tinham, e era justamente esse desequilíbrio que criava a tensão.",
            "Tudo o que aparece dentro do quadro (cenário, figurino, luz e posição dos atores) forma a mise-en-scène, e organizá-la é uma das principais tarefas do diretor. O estilo autoral nasce de escolhas repetidas, como o tipo de plano, o ritmo da montagem e os temas favoritos. Assistir a filmes de diretores diferentes e perguntar “por que ele filmou assim?” é o melhor jeito de descobrir o seu próprio olhar."
        ],
        "imagem" => "../images/alfred.jpg",
        "alt"    => "Retrato de Alfred Hitchcock, em preto e branco, com um charuto e um pássaro pousado nele"
    ]
];

// Última seção: resumo, botões e foto
$resumo = [
    "titulo" => "para fixar",
    "pontos" => [
        "O diretor transforma o roteiro em filme e coordena a equipe.",
        "Decupagem e storyboard planejam a cena antes da gravação.",
        "Ação, corta, tomada e claquete: a linguagem do set.",
        "O assistente de direção cuida do cronograma do set; a continuidade mantém figurino, objetos e posições coerentes entre os planos.",
        "Estilo autoral é o conjunto de escolhas que torna o filme de um diretor reconhecível."
    ],
    "imagem" => "../images/george.jpg",
    "alt"    => "Homem ao lado de uma câmera de cinema sobre um tripé, em um terreno aberto, em preto e branco"
];

$quiz    = null;   // null quando a aula não tem quiz
$proxima = null;   // null quando não há próxima aula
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
