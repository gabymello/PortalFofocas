<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = ?');
$stmt->execute([$_SESSION['usuario_id']]);

session_destroy();
session_start();
flash('sucesso', 'Sua conta foi excluída.');
redirecionar('index.php');
