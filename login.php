<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if (usuario_logado()) {
    redirecionar('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        flash('erro', 'Informe email e senha.');
    } else {
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_foto'] = $usuario['foto'];
            flash('sucesso', 'Login realizado com sucesso.');
            redirecionar('dashboard.php');
        } else {
            flash('erro', 'Email ou senha inválidos.');
        }
    }
}

layout_header('Login');
?>

<section class="form-wrapper compacto">
    <div class="form-info">
        <span class="tag">Sua área</span>
        <h1>Login</h1>
        <p>Acesse seu painel para publicar, editar perfil e participar das conversas.</p>
    </div>
    <form class="form-card" method="post">
        <label>Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </label>
        <label>Senha
            <input type="password" name="senha" required>
        </label>
        <button class="btn btn-principal" type="submit">Entrar</button>
        <p class="form-link">Novo por aqui? <a href="cadastro.php">Criar conta</a></p>
    </form>
</section>

<?php layout_footer(); ?>
