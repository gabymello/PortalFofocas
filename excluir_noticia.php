<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM noticias WHERE id = ? AND autor = ?');
$stmt->execute([$id, $_SESSION['usuario_id']]);

if ($stmt->rowCount() > 0) {
    flash('sucesso', 'Notícia excluída.');
} else {
    flash('erro', 'Não foi possível excluir esta notícia.');
}

redirecionar('dashboard.php');
