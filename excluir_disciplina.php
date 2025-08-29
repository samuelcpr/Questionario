<?php
include 'config.php';

// Verifica se o ID da disciplina foi passado
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Exclui todas as alternativas das perguntas dessa disciplina
    $conn->query("DELETE FROM alternativas WHERE pergunta_id IN (SELECT id FROM perguntas WHERE disciplina_id = $id)");

    // Exclui todas as perguntas da disciplina
    $conn->query("DELETE FROM perguntas WHERE disciplina_id = $id");

    // Exclui a própria disciplina
    $conn->query("DELETE FROM disciplinas WHERE id = $id");
}

// Redireciona de volta para a página de gerenciamento
header("Location: gerenciar.php");
exit;
?>
