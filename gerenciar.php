<?php
include 'config.php';
include 'functions.php';

$disciplina_selecionada = isset($_POST['disciplina_id']) ? (int)$_POST['disciplina_id'] : 0;
$disciplinas = $conn->query("SELECT * FROM disciplinas");

$where = $disciplina_selecionada ? "WHERE id = $disciplina_selecionada" : "";
?>

<link rel="stylesheet" href="style.css">
<header>
    <nav>
        <a href="adicionar.php">Adicionar Perguntas</a>
        <a href="questionario.php">Questionário</a>
        <a href="corrigir.php">Resultados</a>
        <a href="gerenciar.php">Gerenciar</a>
    </nav>
</header>
<div class="container">

<h2>Gerenciar Disciplinas e Perguntas</h2>

<form method="POST" action="">
    <label for="disciplina_id">Selecione a disciplina:</label>
    <select name="disciplina_id" id="disciplina_id">
        <option value="0">Todas as disciplinas</option>
        <?php while($d = $disciplinas->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= $d['id'] == $disciplina_selecionada ? "selected" : "" ?>>
                <?= htmlspecialchars($d['nome']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filtrar</button>
</form>

<?php
$disciplinas_query = $disciplina_selecionada 
    ? $conn->query("SELECT * FROM disciplinas WHERE id=$disciplina_selecionada") 
    : $conn->query("SELECT * FROM disciplinas");

while($d = $disciplinas_query->fetch_assoc()): ?>
    <h3>Disciplina: <?= htmlspecialchars($d['nome']) ?></h3>
    <a href="editar_disciplina.php?id=<?= $d['id'] ?>">Editar Disciplina</a> | 
    <a href="excluir_disciplina.php?id=<?= $d['id'] ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir Disciplina</a>

    <?php
    $perguntas = $conn->query("SELECT * FROM perguntas WHERE disciplina_id={$d['id']}");
    while($p = $perguntas->fetch_assoc()):
    ?>
        <!-- Container da pergunta -->
        <div class="pergunta-container">
            <p class="pergunta-titulo"><strong>Pergunta:</strong> <?= htmlspecialchars($p['pergunta']) ?></p>
            <a href="editar_pergunta.php?id=<?= $p['id'] ?>">Editar</a> | 
            <a href="excluir_pergunta.php?id=<?= $p['id'] ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>

            <?php
            $alternativas = $conn->query("SELECT * FROM alternativas WHERE pergunta_id={$p['id']}");
            while($a = $alternativas->fetch_assoc()):
            ?>
                <p class="alternativa">- <?= htmlspecialchars($a['texto']) ?> <?= $a['correta'] ? "(Correta)" : "" ?></p>
                <a href="editar_alternativa.php?id=<?= $a['id'] ?>">Editar</a> | 
                <a href="excluir_alternativa.php?id=<?= $a['id'] ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
            <?php endwhile; ?>
        </div>
    <?php endwhile; ?>
<?php endwhile; ?>

</div>

<!-- CSS básico -->
<style>
.pergunta-container {
    border: 1px solid #ccc;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    background-color: #f9f9f9;
}

.pergunta-titulo {
    font-weight: bold;
    margin-bottom: 10px;
}

.alternativa {
    margin-left: 20px;
}
</style>
