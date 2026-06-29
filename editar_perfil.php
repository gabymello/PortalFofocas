<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$usuarioId = (int) $_SESSION['usuario_id'];
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$usuarioId]);
$usuario = $stmt->fetch();

if (!$usuario) {
    session_destroy();
    redirecionar('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $senhaNova = $_POST['senha'] ?? '';
    $temFotoNova = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($nome === '' && $email === '' && $bio === '' && $senhaNova === '' && !$temFotoNova) {
        flash('erro', 'Preencha pelo menos uma informacao antes de salvar o perfil.');
    } elseif ($nome === '' || $email === '') {
        flash('erro', 'Nome e email são obrigatórios.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('erro', 'Informe um email válido.');
    } else {
        $fotoUpload = processar_upload('foto');
        $foto = $fotoUpload ?: $usuario['foto'];
        $dup = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
        $dup->execute([$email, $usuarioId]);

        if ($dup->fetch()) {
            flash('erro', 'Este email já está sendo usado por outra conta.');
        } else {
            $senhaFinal = $senhaNova !== '' ? password_hash($senhaNova, PASSWORD_DEFAULT) : $usuario['senha'];
            $update = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, bio = ?, foto = ?, senha = ? WHERE id = ?');
            $update->execute([$nome, $email, $bio ?: null, $foto, $senhaFinal, $usuarioId]);

            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_foto'] = $foto;
            flash('sucesso', 'Perfil atualizado com sucesso.');
            redirecionar('editar_perfil.php');
        }
    }
}

layout_header('Editar Perfil');
?>

<section class="form-wrapper">
    <div class="form-info">
        <span class="tag">Sua assinatura</span>
        <h1>Editar perfil</h1>
        <p>Atualize seus dados de autor. Se não preencher a senha, a senha atual continua valendo.</p>
        <a class="link-perigo" href="excluir_usuario.php" data-confirm="Excluir sua conta definitivamente? Suas notícias também serão removidas.">Excluir minha conta</a>
    </div>
    <form class="form-card" method="post" enctype="multipart/form-data">
        <label>Nome
            <input type="text" name="nome" required value="<?= e($_POST['nome'] ?? $usuario['nome']) ?>">
        </label>
        <label>Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? $usuario['email']) ?>">
        </label>
        <label>Bio
            <textarea name="bio" rows="5"><?= e($_POST['bio'] ?? $usuario['bio']) ?></textarea>
        </label>
        <label>Nova foto
            <input type="file" name="foto" accept="image/*">
        </label>
        <label>Nova senha
            <input type="password" name="senha" minlength="6" placeholder="Deixe vazio para manter">
        </label>
        <button class="btn btn-principal" type="submit">Salvar perfil</button>
    </form>
</section>

<?php layout_footer(); ?>
