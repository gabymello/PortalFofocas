<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$categorias = ['Copa do Mundo', 'Celebridades', 'Reality Show', 'Influenciadores', 'Música', 'TV e Streaming', 'Polêmicas', 'Bastidores'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $noticia = trim($_POST['noticia'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $imagemUrl = trim($_POST['imagem_url'] ?? '');
    $imagemUpload = processar_upload('imagem_upload');
    $imagem = $imagemUpload ?: ($imagemUrl ?: null);

    if ($titulo === '' || $noticia === '') {
        flash('erro', 'Título e texto da notícia são obrigatórios.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO noticias (titulo, noticia, autor, imagem, categoria) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$titulo, $noticia, $_SESSION['usuario_id'], $imagem, $categoria ?: null]);
        flash('sucesso', 'Notícia publicada com sucesso.');
        redirecionar('dashboard.php');
    }
}

layout_header('Nova Notícia');
?>

<section class="form-wrapper">
    <div class="form-info">
        <span class="tag">Nova manchete</span>
        <h1>Publicar notícia</h1>
        <p>Escreva com clareza, escolha uma categoria e use uma imagem chamativa para destacar sua pauta.</p>
    </div>
    <form class="form-card form-largo" method="post" enctype="multipart/form-data">
        <label>Título
            <input type="text" name="titulo" required maxlength="200" value="<?= e($_POST['titulo'] ?? '') ?>">
        </label>
        <label>Categoria
            <select name="categoria">
                <option value="">Selecione</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= e($cat) ?>" <?= (($_POST['categoria'] ?? '') === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Imagem por URL
            <input type="url" name="imagem_url" value="<?= e($_POST['imagem_url'] ?? '') ?>" placeholder="https://...">
        </label>
        <label>Ou envie uma imagem
            <input type="file" name="imagem_upload" accept="image/*">
        </label>
        <label>Texto completo
            <textarea name="noticia" rows="10" required><?= e($_POST['noticia'] ?? '') ?></textarea>
        </label>
        <button class="btn btn-principal" type="submit">Salvar notícia</button>
    </form>
</section>

<?php layout_footer(); ?>
