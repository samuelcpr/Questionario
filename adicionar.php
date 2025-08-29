<?php
include 'config.php';
?>

<link rel="stylesheet" href="style.css">

<header>
    <nav>
        <a href="adicionar.php">Adicionar Perguntas</a>
        <a href="questionario.php">Questionário</a>
        <a href="corrigir.php">Resultados</a>
        <a href="questionario.php">Questionário</a>
        <a href="gerenciar.php">Gerenciar</a>
    </nav>
</header>
<div class="container">

<?php
// Adicionar disciplina
if(isset($_POST['add_disciplina'])) {
    $nome = $_POST['disciplina'];
    $stmt = $conn->prepare("INSERT INTO disciplinas(nome) VALUES(?)");
    $stmt->bind_param("s", $nome);
    $stmt->execute();
    $stmt->close();
    echo "<p>Disciplina '$nome' adicionada com sucesso!</p>";
}

// Adicionar pergunta
if(isset($_POST['add_pergunta'])) {
    $disciplina_id = $_POST['disciplina_id'];
    $pergunta = $_POST['pergunta'];
    $resumo = $_POST['resumo'];
    
    $stmt = $conn->prepare("INSERT INTO perguntas(disciplina_id, pergunta, resumo) VALUES(?,?,?)");
    $stmt->bind_param("iss", $disciplina_id, $pergunta, $resumo);
    $stmt->execute();
    $pergunta_id = $stmt->insert_id;
    $stmt->close();

    foreach($_POST['alternativas'] as $i => $texto) {
        $correta = ($_POST['correta'] == $i) ? 1 : 0;
        $stmt2 = $conn->prepare("INSERT INTO alternativas(pergunta_id, texto, correta) VALUES(?,?,?)");
        $stmt2->bind_param("ssi", $pergunta_id, $texto, $correta);
        $stmt2->execute();
        $stmt2->close();
    }

    echo "<p>Pergunta adicionada com sucesso!</p>";
}

$disciplinas = $conn->query("SELECT * FROM disciplinas");
?>

<h2>Adicionar Disciplina</h2>
<form method="POST">
    <input type="text" name="disciplina" required placeholder="Nome da disciplina">
    <input type="submit" name="add_disciplina" value="Adicionar">
</form>

<h2>Adicionar Pergunta</h2>
<form method="POST">
    <select name="disciplina_id" required>
        <option value="">Selecione a disciplina</option>
        <?php while($d = $disciplinas->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nome']) ?></option>
        <?php endwhile; ?>
    </select>

    <textarea name="pergunta" placeholder="Pergunta" required></textarea>
    <textarea name="resumo" placeholder="Resumo da resposta"></textarea>

    <?php for($i=0; $i<4; $i++): ?>
        <input type="text" name="alternativas[]" placeholder="Alternativa <?= $i+1 ?>" required>
    <?php endfor; ?>

    <label>Alternativa correta:</label>
    <select name="correta">
        <option value="0">1</option>
        <option value="1">2</option>
        <option value="2">3</option>
        <option value="3">4</option>
    </select>

    <input type="submit" name="add_pergunta" value="Adicionar Pergunta">
</form>

</div>
