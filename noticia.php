<?php
require_once 'conexao.php';
require_once 'funcoes.php';

garantir_interacoes_visitante($pdo);

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT n.*, u.nome AS autor_nome, u.foto AS autor_foto,
    (SELECT COUNT(*) FROM likes_noticia l WHERE l.noticia_id = n.id) AS total_likes,
    (SELECT COUNT(*) FROM comentarios c WHERE c.noticia_id = n.id) AS total_comentarios
    FROM noticias n
    INNER JOIN usuarios u ON u.id = n.autor
    WHERE n.id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    flash('erro', 'Noticia nao encontrada.');
    redirecionar('index.php');
}

$curtiu = false;
if (usuario_logado()) {
    $likeStmt = $pdo->prepare('SELECT id FROM likes_noticia WHERE noticia_id = ? AND usuario_id = ?');
    $likeStmt->execute([$id, $_SESSION['usuario_id']]);
    $curtiu = (bool) $likeStmt->fetch();
} else {
    $likeStmt = $pdo->prepare('SELECT id FROM likes_noticia WHERE noticia_id = ? AND visitante_key = ?');
    $likeStmt->execute([$id, visitante_key()]);
    $curtiu = (bool) $likeStmt->fetch();
}

$comentariosStmt = $pdo->prepare("SELECT c.*,
        COALESCE(u.nome, c.visitante_nome, 'Visitante') AS nome,
        u.foto
    FROM comentarios c
    LEFT JOIN usuarios u ON u.id = c.usuario_id
    WHERE c.noticia_id = ?
    ORDER BY c.data_comentario DESC");
$comentariosStmt->execute([$id]);
$comentarios = $comentariosStmt->fetchAll();

layout_header($noticia['titulo']);
?>

<article class="leitura">
    <div class="leitura-capa">
        <img src="<?= e(imagem_noticia($noticia['imagem'])) ?>" alt="<?= e($noticia['titulo']) ?>">
    </div>
    <div class="leitura-corpo">
        <?php if ($noticia['categoria']): ?>
            <span class="categoria solta"><?= e($noticia['categoria']) ?></span>
        <?php endif; ?>
        <h1><?= e($noticia['titulo']) ?></h1>
        <div class="autor-box">
            <img src="<?= e(foto_usuario($noticia['autor_foto'])) ?>" alt="<?= e($noticia['autor_nome']) ?>">
            <div>
                <strong><?= e($noticia['autor_nome']) ?></strong>
                <span><?= e(data_br($noticia['data'])) ?></span>
            </div>
        </div>
        <div class="texto-noticia"><?= nl2br(e($noticia['noticia'])) ?></div>
        <div class="interacoes">
            <span class="contador-coracao"><span class="icone-coracao" aria-hidden="true">&hearts;</span> <?= (int) $noticia['total_likes'] ?></span>
            <span>Comentarios: <?= (int) $noticia['total_comentarios'] ?></span>
            <a class="btn <?= $curtiu ? 'btn-secundario btn-coracao ativo' : 'btn-principal btn-coracao' ?>" href="curtir.php?id=<?= (int) $noticia['id'] ?>">
                <span class="icone-coracao" aria-hidden="true">&hearts;</span>
                <?= $curtiu ? 'Descurtir' : 'Curtir' ?>
            </a>
        </div>
    </div>
</article>

<section class="comentarios">
    <h2>Comentarios</h2>
    <form class="comentario-form" method="post" action="comentar.php">
        <input type="hidden" name="noticia_id" value="<?= (int) $noticia['id'] ?>">
        <?php if (!usuario_logado()): ?>
            <input type="text" name="nome_visitante" maxlength="120" placeholder="Seu nome (opcional)">
        <?php endif; ?>
        <textarea name="comentario" rows="4" required placeholder="Entre na conversa com respeito..."></textarea>
        <button class="btn btn-principal" type="submit">Comentar</button>
    </form>

    <?php foreach ($comentarios as $comentario): ?>
        <div class="comentario">
            <?php if (!empty($comentario['usuario_id'])): ?>
                <img class="comentario-foto" src="<?= e(foto_usuario($comentario['foto'])) ?>" alt="<?= e($comentario['nome']) ?>">
            <?php else: ?>
                <span class="comentario-icone" aria-hidden="true">&#128100;</span>
            <?php endif; ?>
            <div>
                <strong><?= e($comentario['nome']) ?></strong>
                <span><?= e(data_br($comentario['data_comentario'])) ?></span>
                <p><?= nl2br(e($comentario['comentario'])) ?></p>
                <?php if (usuario_logado() && ((int) $comentario['usuario_id'] === (int) $_SESSION['usuario_id'] || (int) $noticia['autor'] === (int) $_SESSION['usuario_id'])): ?>
                    <a class="link-perigo" href="excluir_comentario.php?id=<?= (int) $comentario['id'] ?>&noticia_id=<?= (int) $noticia['id'] ?>" data-confirm="Excluir este comentario?">Excluir comentario</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php layout_footer(); ?>
