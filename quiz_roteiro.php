<?php
session_start();
require_once __DIR__ . "/config/conexao.php";

// Começa uma nova tentativa e limpa os dados antigos da sessão.
if (isset($_GET['novo'])) {
    unset($_SESSION['quiz_roteiro'], $_SESSION['respostas_roteiro'], $_SESSION['pergunta_atual_roteiro']);
    header("Location: quiz_roteiro.php");
    exit;
}

// Busca as perguntas quando ainda não existe uma tentativa válida na sessão.
if (!isset($_SESSION['quiz_roteiro']) || !is_array($_SESSION['quiz_roteiro']) || count($_SESSION['quiz_roteiro']) === 0) {
    $sql = "SELECT idq, questao, `nível`
            FROM questoes
            WHERE tema = :tema
            ORDER BY RAND()
            LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['tema' => 'roteiro']);
    $_SESSION['quiz_roteiro'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $_SESSION['respostas_roteiro'] = [];
    $_SESSION['pergunta_atual_roteiro'] = 0;
}

$questoes = $_SESSION['quiz_roteiro'];
$total = count($questoes);

// Se não houver questões, mostra uma mensagem amigável em vez de interromper com die().
if ($total === 0) {
    $semQuestoes = true;
} else {
    $semQuestoes = false;
}

// Processa a resposta enviada pelo formulário.
if (!$semQuestoes && $_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['finalizado'])) {
    $indiceAtual = (int) ($_SESSION['pergunta_atual_roteiro'] ?? 0);
    $resposta = filter_input(INPUT_POST, 'resposta', FILTER_VALIDATE_INT);

    if ($indiceAtual < 0 || $indiceAtual >= $total) {
        $_SESSION['pergunta_atual_roteiro'] = 0;
        header("Location: quiz_roteiro.php");
        exit;
    }

    // Confere se a alternativa realmente pertence à pergunta atual.
    if ($resposta !== false && $resposta !== null) {
        $validar = $pdo->prepare("SELECT COUNT(*) FROM alternativas WHERE ida = :ida AND idq = :idq");
        $validar->execute(['ida' => $resposta, 'idq' => $questoes[$indiceAtual]['idq']]);
        if ((int) $validar->fetchColumn() === 1) {
            $_SESSION['respostas_roteiro'][$indiceAtual] = $resposta;
        }
    }

    // Só avança se uma alternativa válida foi enviada.
    if (!isset($_SESSION['respostas_roteiro'][$indiceAtual])) {
        $_SESSION['quiz_erro_roteiro'] = 'Selecione uma alternativa válida para continuar.';
        header("Location: quiz_roteiro.php");
        exit;
    }

    $_SESSION['pergunta_atual_roteiro'] = $indiceAtual + 1;
    if ($_SESSION['pergunta_atual_roteiro'] >= $total) {
        header("Location: quiz_roteiro.php?finalizado=1");
        exit;
    }

    header("Location: quiz_roteiro.php");
    exit;
}

$finalizado = isset($_GET['finalizado']) && $_GET['finalizado'] == '1';
$acertos = 0;
if (!$semQuestoes && $finalizado) {
    foreach ($questoes as $i => $q) {
        $sql = "SELECT correta FROM alternativas WHERE ida = :ida AND idq = :idq";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'ida' => $_SESSION['respostas_roteiro'][$i] ?? 0,
            'idq' => $q['idq']
        ]);
        if ((int) $stmt->fetchColumn() === 1) {
            $acertos++;
        }
    }
}

$indice = (int) ($_SESSION['pergunta_atual_roteiro'] ?? 0);
if (!$semQuestoes && !$finalizado) {
    // Proteção para não tentar acessar uma pergunta fora do intervalo.
    if ($indice >= $total) {
        header("Location: quiz_roteiro.php?finalizado=1");
        exit;
    }
    $pergunta = $questoes[$indice];
    $sql = "SELECT ida, alternativa
            FROM alternativas
            WHERE idq = :idq
            ORDER BY RAND()";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['idq' => $pergunta['idq']]);
    $alternativas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz de Roteiro | Jogo de Cena</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-quiz">
    <main class="quiz-container">
        <a class="quiz-voltar" href="Index.php">← Voltar ao início</a>

        <?php if ($semQuestoes): ?>
            <section class="quiz-card quiz-estado">
                <span class="quiz-etiqueta">Jogo de Cena</span>
                <h1>Nenhuma questão encontrada</h1>
                <p>Não há questões de roteiro cadastradas no banco de dados <strong>cinema</strong>. Confira se o arquivo <code>database/questoes.sql</code> foi importado no phpMyAdmin.</p>
                <a class="quiz-botao" href="Index.php">Voltar ao início</a>
            </section>
        <?php elseif ($finalizado): ?>
            <section class="quiz-card quiz-resultado">
                <span class="quiz-etiqueta">Quiz concluído</span>
                <h1>Quiz de Roteiro concluído!</h1>
                <p class="quiz-pontuacao"><?= $acertos ?> <span>/ <?= $total ?></span></p>
                <p>Você acertou <?= $acertos ?> de <?= $total ?> questões.</p>
                <div class="quiz-acoes">
                    <a class="quiz-botao" href="quiz_roteiro.php?novo=1">Refazer quiz</a>
                    <a class="quiz-botao quiz-botao-secundario" href="Index.php">Voltar ao início</a>
                </div>
            </section>
        <?php else: ?>
            <section class="quiz-card">
                <div class="quiz-cabecalho">
                    <span class="quiz-etiqueta">Jogo de Cena · roteiro</span>
                    <span class="quiz-contador">Questão <?= $indice + 1 ?> de <?= $total ?></span>
                </div>
                <div class="quiz-progresso" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $total ?>" aria-valuenow="<?= $indice + 1 ?>">
                    <span style="width: <?= (($indice + 1) / $total) * 100 ?>%"></span>
                </div>
                <p class="quiz-nivel">Nível <?= htmlspecialchars((string) $pergunta['nível'], ENT_QUOTES, 'UTF-8') ?></p>
                <h1><?= htmlspecialchars($pergunta['questao'], ENT_QUOTES, 'UTF-8') ?></h1>

                <?php if (!empty($_SESSION['quiz_erro_roteiro'])): ?>
                    <p class="quiz-aviso"><?= htmlspecialchars($_SESSION['quiz_erro_roteiro'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php unset($_SESSION['quiz_erro_roteiro']); ?>
                <?php endif; ?>

                <?php if (empty($alternativas)): ?>
                    <p class="quiz-aviso">Esta questão ainda não possui alternativas cadastradas. Verifique a tabela <code>alternativas</code>.</p>
                <?php else: ?>
                    <form method="POST" class="quiz-form">
                        <fieldset class="quiz-opcoes">
                            <legend>Escolha uma alternativa:</legend>
                            <?php foreach ($alternativas as $a): ?>
                                <label class="quiz-opcao">
                                    <input type="radio" name="resposta" value="<?= (int) $a['ida'] ?>" required>
                                    <span><?= htmlspecialchars($a['alternativa'], ENT_QUOTES, 'UTF-8') ?></span>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>
                        <button class="quiz-botao" type="submit">
                            <?= ($indice + 1 === $total) ? 'Finalizar quiz' : 'Próxima pergunta' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
