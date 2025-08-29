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
include 'config.php';

$disciplinas = $conn->query("SELECT * FROM disciplinas");

if(isset($_GET['disciplina_id'])) {
    $disciplina_id = intval($_GET['disciplina_id']);
    $perguntas = $conn->query("SELECT * FROM perguntas WHERE disciplina_id = $disciplina_id");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Selecionar Disciplina</h2>
<form method="GET">
    <select name="disciplina_id" onchange="this.form.submit()">
        <option value="">-- Escolha a disciplina --</option>
        <?php while($d = $disciplinas->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= (isset($disciplina_id) && $disciplina_id==$d['id'])?'selected':'' ?>>
                <?= htmlspecialchars($d['nome']) ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>

<?php if(isset($perguntas)): ?>
    <form method="POST" action="corrigir.php">
        <?php while($p = $perguntas->fetch_assoc()): ?>
            <h3><?= htmlspecialchars($p['pergunta']) ?></h3>
            <?php
            $alt = $conn->query("SELECT * FROM alternativas WHERE pergunta_id={$p['id']}");
            while($a = $alt->fetch_assoc()):
            ?>
                <label>
                    <input type="radio" name="resposta[<?= $p['id'] ?>]" value="<?= $a['id'] ?>" required>
                    <?= htmlspecialchars($a['texto']) ?>
                </label>
            <?php endwhile; ?>
        <?php endwhile; ?>
        <input type="submit" value="Enviar Respostas">
    </form>
<?php endif; ?>

</div>
