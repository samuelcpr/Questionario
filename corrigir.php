<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['resposta'])) {
    $respostas = $_POST['resposta'];

    $total = count($respostas);
    $acertos = 0;
    $erros = 0;
    $feedback = [];

    foreach ($respostas as $pergunta_id => $alternativa_id) {
        // Pega os dados da pergunta
        $pergunta = $conn->query("SELECT pergunta FROM perguntas WHERE id = $pergunta_id")->fetch_assoc();

        // Pega as alternativas (correta e escolhida)
        $altCorreta = $conn->query("SELECT texto FROM alternativas WHERE pergunta_id = $pergunta_id AND correta = 1")->fetch_assoc();
        $altEscolhida = $conn->query("SELECT texto, correta FROM alternativas WHERE id = $alternativa_id")->fetch_assoc();

        if ($altEscolhida['correta']) {
            $acertos++;
            $status = "✅ Correto";
        } else {
            $erros++;
            $status = "❌ Incorreto";
        }

        $feedback[] = [
            "pergunta" => $pergunta['pergunta'],
            "escolhida" => $altEscolhida['texto'],
            "correta" => $altCorreta['texto'],
            "status" => $status
        ];
    }

    $percentual = ($acertos / $total) * 100;
} else {
    header("Location: questionario.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Questionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a href="adicionar.php">Adicionar Perguntas</a>
        <a href="questionario.php">Questionário</a>
        <a href="corrigir.php">Resultados</a>
        <a href="gerenciar.php">Gerenciar</a>
    </nav>
</header>
<div class="container">
    <h2>Resultado do Questionário</h2>
    <p><strong>Total de questões:</strong> <?= $total ?></p>
    <p><strong>Acertos:</strong> <?= $acertos ?></p>
    <p><strong>Erros:</strong> <?= $erros ?></p>
    <p><strong>Aproveitamento:</strong> <?= round($percentual, 2) ?>%</p>

    <h3>Feedback Detalhado:</h3>
    <ul>
        <?php foreach ($feedback as $f): ?>
            <li>
                <p><strong><?= htmlspecialchars($f['pergunta']) ?></strong></p>
                <p>Sua resposta: <?= htmlspecialchars($f['escolhida']) ?> (<?= $f['status'] ?>)</p>
                <?php if ($f['status'] == "❌ Incorreto"): ?>
                    <p>Resposta correta: <strong><?= htmlspecialchars($f['correta']) ?></strong></p>
                <?php endif; ?>
                <hr>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="questionario.php">📌 Refazer Questionário</a>
</div>
</body>
</html>
