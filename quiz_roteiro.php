
<?php
session_start();
require_once "config/conexao.php";

if (isset($_GET['novo'])) {
    unset(
        $_SESSION['quiz_roteiro'],
        $_SESSION['respostas_roteiro'],
        $_SESSION['pergunta_atual_roteiro']
    );

    header("Location: quiz_roteiro.php");
    exit;
}

if (!isset($_SESSION['quiz_roteiro'])) {
    $sql = "SELECT idq, questao, `nível`
            FROM questoes
            WHERE tema = 'roteiro'
            ORDER BY RAND()
            LIMIT 10";

    $stmt = $pdo->query($sql);
    $_SESSION['quiz_roteiro'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION['respostas_roteiro'] = [];
    $_SESSION['pergunta_atual_roteiro'] = 0;
}

$questoes = $_SESSION['quiz_roteiro'];

if (empty($questoes)) {
    die("Não existem questões de roteiro cadastradas.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $indice = $_SESSION['pergunta_atual_roteiro'];
    $resposta = $_POST['resposta'] ?? null;

    if ($resposta !== null) {
        $_SESSION['respostas_roteiro'][$indice] = (int) $resposta;
    }

    $_SESSION['pergunta_atual_roteiro']++;

    if ($_SESSION['pergunta_atual_roteiro'] >= count($questoes)) {
        header("Location: quiz_roteiro.php?finalizado=1");
        exit;
    }
}

if (isset($_GET['finalizado'])) {
    $acertos = 0;

    echo "<h1>Quiz de Roteirização concluído!</h1>";

    foreach ($questoes as $i => $q) {
        $sql = "SELECT correta FROM alternativas WHERE ida = :ida AND idq = :idq";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'ida' => $_SESSION['respostas_roteiro'][$i] ?? 0,
            'idq' => $q['idq']
        ]);

        $correta = $stmt->fetchColumn();

        if ($correta) {
            $acertos++;
        }
    }

    echo "<h2>Resultado: $acertos / " . count($questoes) . "</h2>";
    echo "<p>Você acertou $acertos questões.</p>";

    echo '<a href="quiz_roteiro.php?novo=1">Refazer quiz</a>';
    exit;
}

$indice = $_SESSION['pergunta_atual_roteiro'];
$pergunta = $questoes[$indice];

$sql = "SELECT ida, alternativa
        FROM alternativas
        WHERE idq = :idq
        ORDER BY RAND()";

$stmt = $pdo->prepare($sql);
$stmt->execute(['idq' => $pergunta['idq']]);
$alternativas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz de Roteirização</title>
</head>
<body>

    <h1>Quiz de Roteirização</h1>

    <p>Questão <?= $indice + 1 ?> de <?= count($questoes) ?></p>

    <p>Nível: <?= htmlspecialchars($pergunta['nível']) ?></p>

    <h2><?= htmlspecialchars($pergunta['questao']) ?></h2>

    <form method="POST">

        <?php foreach ($alternativas as $a): ?>

            <label>
                <input type="radio" name="resposta"
                        value="<?= $a['ida'] ?>" required>

                <?= htmlspecialchars($a['alternativa']) ?>
            </label>

            <br>

        <?php endforeach; ?>

        <br>

        <button type="submit">
            <?= ($indice + 1 == count($questoes)) ? 'Finalizar quiz' : 'Próxima pergunta' ?>
        </button>

    </form>

</body>
</html>
