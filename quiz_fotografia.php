
<?php
session_start();
require_once "config/conexao.php";

if (isset($_GET['novo'])) {
    unset(
        $_SESSION['quiz_fotografia'],
        $_SESSION['respostas_fotografia'],
        $_SESSION['pergunta_atual_fotografia']
    );

    header("Location: quiz_fotografia.php");
    exit;
}

if (!isset($_SESSION['quiz_fotografia'])) {
    $sql = "SELECT idq, questao, `nível`
            FROM questoes
            WHERE tema = 'fotografia'
            ORDER BY RAND()
            LIMIT 10";

    $stmt = $pdo->query($sql);
    $_SESSION['quiz_fotografia'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION['respostas_fotografia'] = [];
    $_SESSION['pergunta_atual_fotografia'] = 0;
}

$questoes = $_SESSION['quiz_fotografia'];

if (empty($questoes)) {
    die("Não existem questões de fotografia cadastradas.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $indice = $_SESSION['pergunta_atual_fotografia'];
    $resposta = $_POST['resposta'] ?? null;

    if ($resposta !== null) {
        $_SESSION['respostas_fotografia'][$indice] = (int) $resposta;
    }

    $_SESSION['pergunta_atual_fotografia']++;

    if ($_SESSION['pergunta_atual_fotografia'] >= count($questoes)) {
        header("Location: quiz_fotografia.php?finalizado=1");
        exit;
    }
}

if (isset($_GET['finalizado'])) {
    $acertos = 0;

    echo "<h1>Quiz de Fotografia concluído!</h1>";

    foreach ($questoes as $i => $q) {
        $sql = "SELECT correta FROM alternativas WHERE ida = :ida AND idq = :idq";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'ida' => $_SESSION['respostas_fotografia'][$i] ?? 0,
            'idq' => $q['idq']
        ]);

        $correta = $stmt->fetchColumn();

        if ($correta) {
            $acertos++;
        }
    }

    echo "<h2>Resultado: $acertos / " . count($questoes) . "</h2>";
    echo "<p>Você acertou $acertos questões.</p>";

    echo '<a href="quiz_fotografia.php?novo=1">Refazer quiz</a>';
    exit;
}

$indice = $_SESSION['pergunta_atual_fotografia'];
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
    <title>Quiz de Fotografia</title>
</head>
<body>

    <h1>Quiz de Fotografia</h1>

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
