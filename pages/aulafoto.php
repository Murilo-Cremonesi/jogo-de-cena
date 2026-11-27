<!--
DECLARAÇÃO DE USO DE INTELIGÊNCIA ARTIFICIAL

Ferramenta: ClaudeIA
Etapa: Desenvolvimento
Finalidade: Auxílio na organização da estrutura PHP
Validação: Código analisado, ajustado e testado pelo aluno.
-->
<?php
$titulo    = "Introdução à Fotografia no Cinema";
$subtitulo = "Luz, enquadramento, planos e lentes: como o cinema constrói suas imagens.";

$banner = [
    "imagem" => "../images/foto.png",
    "alt"    => "Câmera de cinema antiga sendo operada, em preto e branco"
];

// Cada item é uma seção da aula (texto + foto). Para criar outra, copie um bloco.
// As seções pares ficam com a foto à esquerda automaticamente.
$secoes = [
    [
        "titulo" => "a luz conta a história",
        "paragrafos" => [
            "A direção de fotografia cuida de tudo o que aparece na tela: luz, cor, enquadramento e movimento de câmera. A luz é a ferramenta principal, porque define o clima de uma cena antes mesmo de alguém falar.",
            "Nos filmes de terror clássicos e no cinema expressionista, sombras fortes e alto contraste criavam medo e estranheza. Uma luz dura e lateral esconde parte do rosto e gera tensão; uma luz suave e frontal acolhe e transmite calma."
        ],
        "imagem" => "../images/frankstein.jpg",
        "alt"    => "Silhueta e sombra projetada do monstro de Frankenstein, em preto e branco"
    ],
    [
        "titulo" => "enquadramento e composição",
        "paragrafos" => [
            "Enquadrar é decidir o que entra no quadro e o que fica de fora. O diretor de fotografia organiza personagens e objetos usando linhas, simetria e a regra dos terços, que divide a imagem em três partes, na horizontal e na vertical, para guiar o olhar do espectador.",
            "Em Nosferatu (1922), de F. W. Murnau, o vulto emoldurado pela porta em arco é um exemplo clássico de “quadro dentro do quadro”: portas, janelas e arcos criam uma moldura natural e reforçam a sensação de ameaça."
        ],
        "imagem" => "../images/nosferatu.jpg",
        "alt"    => "Vulto emoldurado por uma porta em arco em Nosferatu (1922), em preto e branco"
    ],
    [
        "titulo" => "planos e ângulos",
        "paragrafos" => [
            "O plano define a distância entre a câmera e o que ela filma. O plano geral mostra o ambiente, o plano médio mostra a pessoa da cintura para cima e o close-up revela a emoção do rosto.",
            "O ângulo também comunica. A câmera baixa, olhando para cima (contra-plongée), engrandece o personagem; a câmera alta, olhando para baixo (plongée), o deixa pequeno e vulnerável."
        ],
        "imagem" => "../images/lahaine.jpg",
        "alt"    => "Homem de torso nu apontando para a câmera em uma cena de O Ódio (1995)"
    ],
    [
        "titulo" => "lentes e profundidade",
        "paragrafos" => [
            "A lente muda a imagem. As grande-angulares abrem o campo de visão e exageram a profundidade; as teleobjetivas aproximam o assunto e achatam a perspectiva. A profundidade de campo, a faixa da imagem que aparece nítida, também é uma escolha: o foco raso isola o personagem, e o foco profundo, usado de modo célebre em Cidadão Kane (1941), mostra vários planos nítidos ao mesmo tempo.",
            "Em Janela Indiscreta (1954), de Hitchcock, a teleobjetiva do protagonista está no centro da trama: observar de longe vira obsessão."
        ],
        "imagem" => "../images/rearwindow.jpg",
        "alt"    => "Homem fotografando com uma teleobjetiva em Janela Indiscreta (1954), em preto e branco"
    ]
];

// Última seção: resumo, botões e foto
$resumo = [
    "titulo" => "para fixar",
    "pontos" => [
        "A luz define o clima: dura gera tensão, suave transmite acolhimento.",
        "Enquadrar é escolher o que mostrar e o que esconder.",
        "Planos e ângulos mudam a emoção: geral, médio e close; plongée e contra-plongée.",
        "A lente controla o campo de visão e a profundidade de campo."
    ],
    "imagem" => "../images/filme.jpg",
    "alt"    => "Pessoas examinando tiras de película de cinema, em preto e branco"
];

$quiz    = "../quiz_fotografia.php";   // null quando a aula não tem quiz
$proxima = "auladir.php";   // null quando não há próxima aula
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
