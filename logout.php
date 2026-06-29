<?php
require_once 'funcoes.php';

session_destroy();
session_start();
flash('sucesso', 'Você saiu da sua conta.');
redirecionar('index.php');
