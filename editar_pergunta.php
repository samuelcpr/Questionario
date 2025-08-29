<?php
include 'config.php';
include 'functions.php';

$id = intval($_GET['id']);
$pergunta = $conn->query("SELECT * FROM perguntas WHERE id=$id")->fetch_assoc();
$disciplinas = $conn->query("SELECT * FROM disciplinas");

if(isset($_POST['update'])) {
    updatePergunta($id, $_POST['disciplina_id'], $_POST['pergunta'], $_POST['resumo']);
    header("Location: gerenciar.php");
}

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

<h2>Editar Pergunta</h2>
<form method="POST">
    <select name="disciplina_id" required>
        <?php while($d = $disciplinas->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= ($d['id']==$pergunta['disciplina_id'])?'selected':'' ?>>
                <?= htmlspecialchars($d['nome']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <textarea name="pergunta" required><?= htmlspecialchars($pergunta['pergunta']) ?></textarea>
    <textarea name="resumo"><?= htmlspecialchars($pergunta['resumo']) ?></textarea>

    <input type="submit" name="update" value="Atualizar">
</form>

</div>
