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

$stats = $pdo->prepare("SELECT
    COUNT(DISTINCT n.id) AS total_noticias,
    COUNT(DISTINCT l.id) AS total_likes,
    COUNT(DISTINCT c.id) AS total_comentarios
    FROM noticias n
    LEFT JOIN likes_noticia l ON l.noticia_id = n.id
    LEFT JOIN comentarios c ON c.noticia_id = n.id
    WHERE n.autor = ?");
$stats->execute([$usuarioId]);
$resumoPainel = $stats->fetch();

$noticiasStmt = $pdo->prepare("SELECT n.*,
    (SELECT COUNT(*) FROM likes_noticia l WHERE l.noticia_id = n.id) AS total_likes,
    (SELECT COUNT(*) FROM comentarios c WHERE c.noticia_id = n.id) AS total_comentarios
    FROM noticias n
    WHERE n.autor = ?
    ORDER BY n.data DESC");
$noticiasStmt->execute([$usuarioId]);
$noticias = $noticiasStmt->fetchAll();

layout_header('Dashboard');
?>

<section class="painel-topo">
    <img class="avatar-grande" src="<?= e(foto_usuario($usuario['foto'])) ?>" alt="Foto de <?= e($usuario['nome']) ?>">
    <div>
        <span class="tag">Painel do autor</span>
        <h1>Olá, <?= e($usuario['nome']) ?></h1>
        <p><?= e($usuario['bio'] ?: 'Seu perfil ainda não tem bio. Conte um pouco sobre seu olhar para o mundo do entretenimento.') ?></p>
        <div class="grupo-botoes">
            <a class="btn btn-principal" href="nova_noticia.php">Publicar nova notícia</a>
            <a class="btn btn-secundario" href="editar_perfil.php">Editar perfil</a>
        </div>
    </div>
</section>

<section class="stats">
    <div><strong><?= (int) $resumoPainel['total_noticias'] ?></strong><span>Notícias publicadas</span></div>
    <div><strong><?= (int) $resumoPainel['total_likes'] ?></strong><span>Curtidas recebidas</span></div>
    <div><strong><?= (int) $resumoPainel['total_comentarios'] ?></strong><span>Comentários recebidos</span></div>
</section>

<section class="lista-painel">
    <div class="secao-cabecalho">
        <div>
            <span class="tag">Suas manchetes</span>
            <h2>Notícias cadastradas</h2>
        </div>
    </div>

    <?php if (!$noticias): ?>
        <div class="vazio">Você ainda não publicou notícias.</div>
    <?php else: ?>
        <?php foreach ($noticias as $noticia): ?>
            <article class="linha-noticia">
                <img src="<?= e(imagem_noticia($noticia['imagem'])) ?>" alt="<?= e($noticia['titulo']) ?>">
                <div>
                    <h3><?= e($noticia['titulo']) ?></h3>
                    <p><?= e(resumo($noticia['noticia'], 120)) ?></p>
                    <span><?= e(data_br($noticia['data'])) ?> · <span class="icone-coracao" aria-hidden="true">&hearts;</span> <?= (int) $noticia['total_likes'] ?> · Comentários: <?= (int) $noticia['total_comentarios'] ?></span>
                </div>
                <div class="linha-acoes">
                    <a class="btn btn-pequeno" href="noticia.php?id=<?= (int) $noticia['id'] ?>">Ver</a>
                    <a class="btn btn-pequeno btn-secundario" href="editar_noticia.php?id=<?= (int) $noticia['id'] ?>">Editar</a>
                    <a class="btn btn-pequeno btn-perigo" href="excluir_noticia.php?id=<?= (int) $noticia['id'] ?>" data-confirm="Excluir esta notícia?">Excluir</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php layout_footer(); ?>
