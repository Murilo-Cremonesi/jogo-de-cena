<?php
$titulo = "Saiba mais";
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

  <main class="conteudo">

    <!-- mesma estrutura da página inicial -->
    <section class="apresentacao compacta">

      <div class="texto">
        <h2>um curso feito para quem ama cinema</h2>

        <p>Texto sobre o curso: o que você vai aprender, como as aulas funcionam
           e para quem ele é indicado.</p>

        <p>Segundo parágrafo do texto.</p>

        <div class="botoes">
          <a href="trilha.php" class="botao">O QUE TEM NO CURSO ?</a>
          <a href="../Index.php" class="botao">VOLTAR PARA O INÍCIO</a>
        </div>
      </div>

      <div class="imagem">
        <img src="../images/kubrick.png" alt="Diretor ao lado da câmera">
      </div>

    </section>

  </main>

</body>
</html>
