<?php
require_once 'funcoes.php';

if (!usuario_logado()) {
    flash('erro', 'Faça login para acessar esta página.');
    redirecionar('login.php');
}
