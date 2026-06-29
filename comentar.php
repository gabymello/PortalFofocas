<?php
require_once 'conexao.php';
require_once 'funcoes.php';

garantir_interacoes_visitante($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$noticiaId = (int) ($_POST['noticia_id'] ?? 0);
$comentario = trim($_POST['comentario'] ?? '');
$nomeVisitante = trim($_POST['nome_visitante'] ?? '');

if ($comentario === '') {
    flash('erro', 'O comentario nao pode ficar vazio.');
    redirecionar('noticia.php?id=' . $noticiaId);
}

$noticia = $pdo->prepare('SELECT id FROM noticias WHERE id = ?');
$noticia->execute([$noticiaId]);
if (!$noticia->fetch()) {
    flash('erro', 'Noticia nao encontrada.');
    redirecionar('index.php');
}

if (usuario_logado()) {
    $stmt = $pdo->prepare('INSERT INTO comentarios (noticia_id, usuario_id, visitante_key, visitante_nome, comentario) VALUES (?, ?, NULL, NULL, ?)');
    $stmt->execute([$noticiaId, $_SESSION['usuario_id'], $comentario]);
} else {
    $nomeVisitante = $nomeVisitante !== '' ? mb_substr($nomeVisitante, 0, 120, 'UTF-8') : 'Visitante';
    $stmt = $pdo->prepare('INSERT INTO comentarios (noticia_id, usuario_id, visitante_key, visitante_nome, comentario) VALUES (?, NULL, ?, ?, ?)');
    $stmt->execute([$noticiaId, visitante_key(), $nomeVisitante, $comentario]);
}

flash('sucesso', 'Comentario publicado.');
redirecionar('noticia.php?id=' . $noticiaId);
