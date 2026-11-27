<!--
DECLARAÇÃO DE USO DE INTELIGÊNCIA ARTIFICIAL

Ferramenta: ClaudeIA
Etapa: Desenvolvimento
Finalidade: Auxílio na organização da estrutura PHP e HTML
na identificação de erros de marcação.
Validação: Código analisado, ajustado e testado pelo aluno.
-->



<?php
$titulo = "Jogo de Cena";
$botoes = [
    [
        "texto" => "COMECE POR AQUI !",
        "link" => "pages/comecar.php"
    ],
    [
        "texto" => "SAIBA MAIS",
        "link" => "pages/sobre.php"
    ],
    [
        "texto" => "TRILHA DO CONHECIMENTO",
        "link" => "pages/trilha.php"
    ],

];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $titulo ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="topo">
      <div class="titulo-container">
          
          <h4>CURSO DE CINEMA</h4>

          <h1><?= $titulo ?></h1>
        </div>
  </header>

  <main class="conteudo">

        <section class="apresentacao">

            
            <div class="texto">

               <h2>Aprenda tudo sobre direção, fotografia e roteiro de cinema</h2>

                <div class="botoes">

                    <?php foreach ($botoes as $botao): ?>

                        <a href="<?php echo htmlspecialchars($botao['link']); ?>"
                           class="botao">

                            <?php echo htmlspecialchars($botao['texto']); ?>

                        </a>

                    <?php endforeach; ?>

                </div>

            </div>

            
            <div class="imagem">

                <img src="images/ingmar.png"
                     alt="Diretor trabalhando em uma produção cinematográfica">

            </div>

        </section>

    </main>
</body>
</html>