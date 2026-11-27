<!--
DECLARAÇÃO DE USO DE INTELIGÊNCIA ARTIFICIAL

Ferramenta: ClaudeIA
Etapa: Desenvolvimento
Finalidade: Auxílio na organização da estrutura PHP
Validação: Código analisado, ajustado e testado pelo aluno.
-->
<?php
$titulo    = "Saiba mais";
$subtitulo = "Conheça a proposta do curso e como aproveitar cada etapa.";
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

  <main class="conteudo">

    <section class="apresentacao compacta">

      <div class="texto">
        <h2>um curso feito para quem ama cinema</h2>

        <p>O Jogo de Cena é um curso introdutório que reúne três áreas essenciais da criação de um filme: roteiro, fotografia e direção. A ideia é mostrar, de forma simples e visual, como uma obra de cinema é pensada, filmada e contada.</p>

        <p>Não é preciso ter nenhuma experiência. As aulas partem do zero, usam exemplos de filmes clássicos e convidam você a olhar para o cinema com outros olhos.</p>
      </div>

      <div class="imagem">
        <img src="../images/kubrick.png"
             alt="Diretor operando uma câmera de cinema ao ar livre, em preto e branco">
      </div>

    </section>

    <section class="apresentacao compacta invertida">

      <div class="texto">
        <h2>como funciona</h2>

        <p>O caminho é a trilha do conhecimento: você começa pelo roteiro, passa pela fotografia e termina na direção. Cada aula traz um texto com exemplos de filmes e, nas áreas de roteiro e fotografia, um quiz para você testar o que aprendeu.</p>

        <p>Cada quiz tem 10 perguntas sorteadas, e você pode refazê-lo quantas vezes quiser. No final, você vê quantas questões acertou e pode voltar à aula antes de tentar de novo.</p>

        <div class="botoes">
          <a href="trilha.php" class="botao">IR PARA A TRILHA</a>
          <a href="../Index.php" class="botao">VOLTAR PARA O INÍCIO</a>
        </div>
      </div>

      <div class="imagem">
        <img src="../images/quiz.png"
             alt="Duas pessoas sentadas em cadeiras de diretor, vistas de costas, em um estúdio, em preto e branco">
      </div>

    </section>

  </main>

</body>
</html>
