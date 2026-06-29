<?php
require_once 'conexao.php';
require_once 'funcoes.php';

$categoriasPermitidas = [
    'Copa do Mundo',
    'Celebridades',
    'Influenciadores',
    'Reality Show',
    'Musica',
    'TV e Streaming',
    'Polemicas',
    'Bastidores',
];

$categoriaAtual = trim($_GET['categoria'] ?? '');
$filtrando = in_array($categoriaAtual, $categoriasPermitidas, true);
$tituloPagina = $filtrando ? ($categoriaAtual === 'Copa do Mundo' ? 'Futebol' : $categoriaAtual) : 'Inicio';
$descricaoCapa = 'Atualizacoes dos famosos e noticias diarias.';

if ($filtrando) {
    if ($tituloPagina === 'Futebol') {
        $descricaoCapa = 'Resultados, bastidores e lances que movimentam o futebol todos os dias.';
    } elseif ($tituloPagina === 'Celebridades') {
        $descricaoCapa = 'Fique por dentro das novidades, bastidores e momentos marcantes dos famosos.';
    } elseif ($tituloPagina === 'Influenciadores') {
        $descricaoCapa = 'Acompanhe tendencias, postagens e novidades dos criadores que estao em alta.';
    } else {
        $descricaoCapa = 'Os principais destaques desta editoria reunidos em uma capa limpa e centralizada.';
    }
}

$sqlBase = "SELECT n.*, u.nome AS autor_nome,
        (SELECT COUNT(*) FROM likes_noticia l WHERE l.noticia_id = n.id) AS total_likes,
        (SELECT COUNT(*) FROM comentarios c WHERE c.noticia_id = n.id) AS total_comentarios
        FROM noticias n
        INNER JOIN usuarios u ON u.id = n.autor";

if ($filtrando) {
    $stmt = $pdo->prepare($sqlBase . " WHERE n.categoria = ? ORDER BY n.data DESC");
    $stmt->execute([$categoriaAtual]);
    $noticias = $stmt->fetchAll();
} else {
    $noticias = $pdo->query($sqlBase . " ORDER BY n.data DESC")->fetchAll();
}

$principal = $noticias[0] ?? null;
$secundarias = array_slice($noticias, 1, 2);
$restantes = array_slice($noticias, 3);

layout_header($tituloPagina);
?>

<section class="capa-jornal">
    <span class="tag"><?= $filtrando ? e($tituloPagina) : 'Fofocalizando' ?></span>
    <h1><?= $filtrando ? e($tituloPagina) : 'Noticias que estao dando o que falar' ?></h1>
    <p><?= e($descricaoCapa) ?></p>
</section>

<?php if (!$noticias): ?>
    <section class="capa-vazia">
        <span class="tag"><?= $filtrando ? e($tituloPagina) : 'Fofocalizando' ?></span>
        <h1><?= $filtrando ? 'Ainda nao temos noticias nessa editoria.' : 'As noticias mais comentadas do momento em um so lugar.' ?></h1>
        <p><?= $filtrando ? 'Publique uma nova materia para movimentar esta aba.' : 'Ainda nao ha noticias publicadas. Seja o primeiro a movimentar o portal.' ?></p>
        <a class="btn btn-principal" href="<?= usuario_logado() ? 'nova_noticia.php' : 'cadastro.php' ?>"><?= usuario_logado() ? 'Publicar noticia' : 'Criar conta' ?></a>
    </section>
<?php else: ?>
    <section class="manchetes <?= !$secundarias ? 'manchetes-solo' : '' ?>">
        <article class="manchete-principal">
            <a href="noticia.php?id=<?= (int) $principal['id'] ?>" class="manchete-foto">
                <img src="<?= e(imagem_noticia($principal['imagem'])) ?>" alt="<?= e($principal['titulo']) ?>">
            </a>
            <div class="manchete-texto">
                <?php if ($principal['categoria']): ?>
                    <span class="tag"><?= e($principal['categoria']) ?></span>
                <?php endif; ?>
                <h1><a href="noticia.php?id=<?= (int) $principal['id'] ?>"><?= e($principal['titulo']) ?></a></h1>
                <p><?= e(resumo($principal['noticia'], 210)) ?></p>
                <div class="meta">
                    <span>Por <?= e($principal['autor_nome']) ?></span>
                    <span><?= e(data_br($principal['data'])) ?></span>
                </div>
            </div>
        </article>

        <?php if ($secundarias): ?>
            <aside class="chamadas-laterais">
                <?php foreach ($secundarias as $noticia): ?>
                    <article class="chamada">
                        <a href="noticia.php?id=<?= (int) $noticia['id'] ?>">
                            <img src="<?= e(imagem_noticia($noticia['imagem'])) ?>" alt="<?= e($noticia['titulo']) ?>">
                            <span><?= e($noticia['categoria'] ?: 'Entretenimento') ?></span>
                            <h2><?= e($noticia['titulo']) ?></h2>
                        </a>
                    </article>
                <?php endforeach; ?>
            </aside>
        <?php endif; ?>
    </section>

    <section class="secao-cabecalho">
        <div>
            <span class="tag"><?= $filtrando ? 'Mais da editoria' : 'Ultimas publicacoes' ?></span>
            <h2><?= $filtrando ? 'So ' . e($tituloPagina) : 'Na boca do povo' ?></h2>
        </div>
    </section>

    <section class="grid-noticias">
        <?php foreach (($restantes ?: $noticias) as $noticia): ?>
            <article class="card-noticia">
                <a href="noticia.php?id=<?= (int) $noticia['id'] ?>" class="card-imagem">
                    <img src="<?= e(imagem_noticia($noticia['imagem'])) ?>" alt="<?= e($noticia['titulo']) ?>">
                    <?php if ($noticia['categoria']): ?>
                        <span class="categoria"><?= e($noticia['categoria']) ?></span>
                    <?php endif; ?>
                </a>
                <div class="card-corpo">
                    <h3><a href="noticia.php?id=<?= (int) $noticia['id'] ?>"><?= e($noticia['titulo']) ?></a></h3>
                    <p><?= e(resumo($noticia['noticia'], 145)) ?></p>
                    <div class="meta">
                        <span>Por <?= e($noticia['autor_nome']) ?></span>
                        <span><?= e(data_br($noticia['data'])) ?></span>
                    </div>
                    <div class="card-acoes">
                        <span class="contador-coracao"><span class="icone-coracao" aria-hidden="true">&hearts;</span> <?= (int) $noticia['total_likes'] ?></span>
                        <span>Comentarios: <?= (int) $noticia['total_comentarios'] ?></span>
                        <a href="noticia.php?id=<?= (int) $noticia['id'] ?>">Ler completa</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php layout_footer(); ?>
