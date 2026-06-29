<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM noticias WHERE id = ?');
$stmt->execute([$id]);
$noticiaAtual = $stmt->fetch();

if (!$noticiaAtual || (int) $noticiaAtual['autor'] !== (int) $_SESSION['usuario_id']) {
    flash('erro', 'Notícia não encontrada ou sem permissão para editar.');
    redirecionar('dashboard.php');
}

$categorias = ['Copa do Mundo', 'Celebridades', 'Reality Show', 'Influenciadores', 'Música', 'TV e Streaming', 'Polêmicas', 'Bastidores'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $texto = trim($_POST['noticia'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $imagemUrl = trim($_POST['imagem_url'] ?? '');
    $imagemUpload = processar_upload('imagem_upload');
    $imagem = $imagemUpload ?: ($imagemUrl !== '' ? $imagemUrl : $noticiaAtual['imagem']);

    if ($titulo === '' || $texto === '') {
        flash('erro', 'Título e texto são obrigatórios.');
    } else {
        $update = $pdo->prepare('UPDATE noticias SET titulo = ?, noticia = ?, categoria = ?, imagem = ? WHERE id = ? AND autor = ?');
        $update->execute([$titulo, $texto, $categoria ?: null, $imagem, $id, $_SESSION['usuario_id']]);
        flash('sucesso', 'Notícia atualizada.');
        redirecionar('dashboard.php');
    }
}

layout_header('Editar Notícia');
?>

<section class="form-wrapper">
    <div class="form-info">
        <span class="tag">Ajustar publicação</span>
        <h1>Editar notícia</h1>
        <p>Somente o autor pode alterar esta publicação.</p>
    </div>
    <form class="form-card form-largo" method="post" enctype="multipart/form-data">
        <label>Título
            <input type="text" name="titulo" required maxlength="200" value="<?= e($_POST['titulo'] ?? $noticiaAtual['titulo']) ?>">
        </label>
        <label>Categoria
            <select name="categoria">
                <option value="">Selecione</option>
                <?php foreach ($categorias as $cat): ?>
                    <?php $selecionada = $_POST['categoria'] ?? $noticiaAtual['categoria']; ?>
                    <option value="<?= e($cat) ?>" <?= $selecionada === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Imagem por URL
            <input type="url" name="imagem_url" value="<?= e($_POST['imagem_url'] ?? $noticiaAtual['imagem']) ?>">
        </label>
        <label>Trocar por upload
            <input type="file" name="imagem_upload" accept="image/*">
        </label>
        <label>Texto completo
            <textarea name="noticia" rows="10" required><?= e($_POST['noticia'] ?? $noticiaAtual['noticia']) ?></textarea>
        </label>
        <button class="btn btn-principal" type="submit">Atualizar notícia</button>
    </form>
</section>

<?php layout_footer(); ?>
