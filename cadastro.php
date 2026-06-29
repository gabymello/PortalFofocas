<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if (usuario_logado()) {
    redirecionar('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $bio = trim($_POST['bio'] ?? '');

    if ($nome === '' || $email === '' || $senha === '') {
        flash('erro', 'Preencha nome, email e senha.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('erro', 'Informe um email válido.');
    } elseif (strlen($senha) < 6) {
        flash('erro', 'A senha precisa ter pelo menos 6 caracteres.');
    } else {
        $verifica = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $verifica->execute([$email]);

        if ($verifica->fetch()) {
            flash('erro', 'Este email já está cadastrado.');
        } else {
            $foto = processar_upload('foto');
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, foto, bio) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $email, $hash, $foto, $bio ?: null]);
            flash('sucesso', 'Cadastro realizado. Agora faça login.');
            redirecionar('login.php');
        }
    }
}

layout_header('Cadastro');
?>

<section class="form-wrapper">
    <div class="form-info">
        <span class="tag">Entrar no portal</span>
        <h1>Crie sua conta</h1>
        <p>Publique notícias, comente nos bastidores e acompanhe as histórias mais comentadas.</p>
    </div>
    <form class="form-card" method="post" enctype="multipart/form-data">
        <label>Nome
            <input type="text" name="nome" required value="<?= e($_POST['nome'] ?? '') ?>">
        </label>
        <label>Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </label>
        <label>Senha
            <input type="password" name="senha" required minlength="6">
        </label>
        <label>Foto de perfil
            <input type="file" name="foto" accept="image/*">
        </label>
        <label>Bio
            <textarea name="bio" rows="4"><?= e($_POST['bio'] ?? '') ?></textarea>
        </label>
        <button class="btn btn-principal" type="submit">Cadastrar</button>
        <p class="form-link">Já tem conta? <a href="login.php">Entrar agora</a></p>
    </form>
</section>

<?php layout_footer(); ?>
