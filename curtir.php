<?php
require_once 'conexao.php';
require_once 'funcoes.php';

garantir_interacoes_visitante($pdo);

$noticiaId = (int) ($_GET['id'] ?? 0);

$noticia = $pdo->prepare('SELECT id FROM noticias WHERE id = ?');
$noticia->execute([$noticiaId]);
if (!$noticia->fetch()) {
    flash('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

if (usuario_logado()) {
    $stmt = $pdo->prepare('SELECT id FROM likes_noticia WHERE noticia_id = ? AND usuario_id = ?');
    $stmt->execute([$noticiaId, $_SESSION['usuario_id']]);
} else {
    $stmt = $pdo->prepare('SELECT id FROM likes_noticia WHERE noticia_id = ? AND visitante_key = ?');
    $stmt->execute([$noticiaId, visitante_key()]);
}

$like = $stmt->fetch();

if ($like) {
    $delete = $pdo->prepare('DELETE FROM likes_noticia WHERE id = ?');
    $delete->execute([$like['id']]);
} elseif (usuario_logado()) {
    $insert = $pdo->prepare('INSERT INTO likes_noticia (noticia_id, usuario_id, visitante_key) VALUES (?, ?, NULL)');
    $insert->execute([$noticiaId, $_SESSION['usuario_id']]);
} else {
    $insert = $pdo->prepare('INSERT INTO likes_noticia (noticia_id, usuario_id, visitante_key) VALUES (?, NULL, ?)');
    $insert->execute([$noticiaId, visitante_key()]);
}

redirecionar('noticia.php?id=' . $noticiaId);
