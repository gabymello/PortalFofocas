<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$comentarioId = (int) ($_GET['id'] ?? 0);
$noticiaId = (int) ($_GET['noticia_id'] ?? 0);

$stmt = $pdo->prepare("SELECT c.*, n.autor
    FROM comentarios c
    INNER JOIN noticias n ON n.id = c.noticia_id
    WHERE c.id = ?");
$stmt->execute([$comentarioId]);
$comentario = $stmt->fetch();

if (!$comentario) {
    flash('erro', 'Comentário não encontrado.');
    redirecionar('noticia.php?id=' . $noticiaId);
}

$podeExcluir = (int) $comentario['usuario_id'] === (int) $_SESSION['usuario_id']
    || (int) $comentario['autor'] === (int) $_SESSION['usuario_id'];

if ($podeExcluir) {
    $delete = $pdo->prepare('DELETE FROM comentarios WHERE id = ?');
    $delete->execute([$comentarioId]);
    flash('sucesso', 'Comentário excluído.');
} else {
    flash('erro', 'Você não tem permissão para excluir este comentário.');
}

redirecionar('noticia.php?id=' . (int) $comentario['noticia_id']);
