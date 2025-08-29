<?php
include 'config.php';

// ================== DISCIPLINAS ==================

// Atualizar disciplina
function updateDisciplina($id, $nome) {
    global $conn;
    $stmt = $conn->prepare("UPDATE disciplinas SET nome=? WHERE id=?");
    $stmt->bind_param("si", $nome, $id);
    $stmt->execute();
    $stmt->close();
}

// Excluir disciplina
function deleteDisciplina($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM disciplinas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ================== PERGUNTAS ==================

// Atualizar pergunta
function updatePergunta($id, $disciplina_id, $pergunta, $resumo) {
    global $conn;
    $stmt = $conn->prepare("UPDATE perguntas SET disciplina_id=?, pergunta=?, resumo=? WHERE id=?");
    $stmt->bind_param("issi", $disciplina_id, $pergunta, $resumo, $id);
    $stmt->execute();
    $stmt->close();
}

// Excluir pergunta
function deletePergunta($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM perguntas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// ================== ALTERNATIVAS ==================

// Atualizar alternativa
function updateAlternativa($id, $texto, $correta) {
    global $conn;
    $stmt = $conn->prepare("UPDATE alternativas SET texto=?, correta=? WHERE id=?");
    $stmt->bind_param("sii", $texto, $correta, $id);
    $stmt->execute();
    $stmt->close();
}

// Excluir alternativa
function deleteAlternativa($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM alternativas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
?>
