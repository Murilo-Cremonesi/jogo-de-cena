<?php
$titulo = "Introdução ao Roteiro Cinematográfico";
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
    <img src="../images/lumet.jpg" alt="Cena clássica do cinema em preto e branco">
  </div>

  <main class="conteudo">

    <section class="apresentacao compacta">

      <div class="texto">
        <h2>título da aula</h2>

        <p>Conteúdo da aula.</p>

        <div class="botoes">
          <a href="trilha.php" class="botao">VOLTAR PARA A TRILHA</a>
          <a href="../quiz_roteiro.php" class="botao">FAZER O QUIZ</a>
        </div>
      </div>

      <div class="imagem">
        <img src="../images/roteiro.png" alt="Mão escrevendo um roteiro">
      </div>

    </section>

  </main>

</body>
</html>
