<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

function usuario_logado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function visitante_key(): string
{
    if (empty($_SESSION['visitante_key'])) {
        $_SESSION['visitante_key'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['visitante_key'];
}

function garantir_interacoes_visitante(PDO $pdo): void
{
    static $preparado = false;

    if ($preparado) {
        return;
    }

    adicionar_coluna_se_nao_existe($pdo, 'likes_noticia', 'visitante_key', 'VARCHAR(64) NULL');
    permitir_usuario_nulo($pdo, 'likes_noticia');
    adicionar_coluna_se_nao_existe($pdo, 'comentarios', 'visitante_key', 'VARCHAR(64) NULL');
    adicionar_coluna_se_nao_existe($pdo, 'comentarios', 'visitante_nome', 'VARCHAR(120) NULL');
    permitir_usuario_nulo($pdo, 'comentarios');

    $preparado = true;
}

function adicionar_coluna_se_nao_existe(PDO $pdo, string $tabela, string $coluna, string $definicao): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $stmt->execute([$tabela, $coluna]);

    if ((int) $stmt->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE {$tabela} ADD COLUMN {$coluna} {$definicao}");
    }
}

function permitir_usuario_nulo(PDO $pdo, string $tabela): void
{
    $stmt = $pdo->query("SHOW COLUMNS FROM {$tabela} LIKE 'usuario_id'");
    $coluna = $stmt->fetch();

    if ($coluna && strtoupper((string) $coluna['Null']) !== 'YES') {
        $pdo->exec("ALTER TABLE {$tabela} MODIFY usuario_id {$coluna['Type']} NULL");
    }
}

function redirecionar(string $pagina): void
{
    header("Location: {$pagina}");
    exit;
}

function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function mostrar_flash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    foreach ($_SESSION['flash'] as $item) {
        echo '<div class="alert alert-' . e($item['tipo']) . '">' . e($item['mensagem']) . '</div>';
    }

    unset($_SESSION['flash']);
}

function data_br(?string $data): string
{
    if (!$data) {
        return '';
    }

    return date('d/m/Y H:i', strtotime($data));
}

function resumo(string $texto, int $limite = 170): string
{
    $limpo = trim(strip_tags($texto));
    if (mb_strlen($limpo, 'UTF-8') <= $limite) {
        return $limpo;
    }

    return mb_substr($limpo, 0, $limite, 'UTF-8') . '...';
}

function imagem_noticia(?string $imagem): string
{
    if (!$imagem) {
        return 'https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=1200&q=80';
    }

    return $imagem;
}

function foto_usuario(?string $foto): string
{
    if (!$foto) {
        return 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80';
    }

    return $foto;
}

function processar_upload(string $campo): ?string
{
    if (empty($_FILES[$campo]['name']) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        flash('erro', 'Não foi possível enviar a imagem.');
        return null;
    }

    $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extensao = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $permitidas, true)) {
        flash('erro', 'Use imagens JPG, PNG, GIF ou WEBP.');
        return null;
    }

    if ($_FILES[$campo]['size'] > 3 * 1024 * 1024) {
        flash('erro', 'A imagem deve ter no máximo 3MB.');
        return null;
    }

    if (!is_dir(__DIR__ . '/imagens')) {
        mkdir(__DIR__ . '/imagens', 0777, true);
    }

    $nome = uniqid('fofoca_', true) . '.' . $extensao;
    $destino = __DIR__ . '/imagens/' . $nome;

    if (!move_uploaded_file($_FILES[$campo]['tmp_name'], $destino)) {
        flash('erro', 'Falha ao salvar a imagem enviada.');
        return null;
    }

    return 'imagens/' . $nome;
}

function layout_header(string $titulo = 'Fofocalizando'): void
{
    $logado = usuario_logado();
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($titulo) ?> | Fofocalizando</title>
        <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    </head>
    <body>
        <header class="topo">
            <nav class="nav">
                <button class="menu-toggle" type="button" aria-label="Abrir menu">Menu</button>
                <div class="marca">
                    <a class="botao-voltar" href="index.php" aria-label="Voltar para a pagina inicial">&larr; Voltar</a>
                    <a class="logo" href="index.php">Fofocalizando</a>
                </div>
                <div class="menu">
                    <a href="index.php">Início</a>
                    <a href="index.php?categoria=Copa%20do%20Mundo">Copa do Mundo</a>
                    <a href="index.php?categoria=Celebridades">Celebridades</a>
                    <a href="index.php?categoria=Influenciadores">Influenciadores</a>
                    <?php if ($logado): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="nova_noticia.php">Nova Notícia</a>
                        <a href="editar_perfil.php">Perfil</a>
                        <a class="btn-menu" href="logout.php">Sair</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                        <a class="btn-menu" href="cadastro.php">Cadastro</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>
        <main class="conteudo">
            <?php mostrar_flash(); ?>
    <?php
}

function layout_footer(): void
{
    ?>
        </main>
        <footer class="rodape">
            <strong>Fofocalizando</strong>
            <span>&copy; 2026 Todos os direitos reservados.</span>
        </footer>
        <script>
            const toggle = document.querySelector('.menu-toggle');
            const menu = document.querySelector('.menu');
            if (toggle && menu) {
                toggle.addEventListener('click', () => menu.classList.toggle('aberto'));
            }

            document.querySelectorAll('[data-confirm]').forEach((item) => {
                item.addEventListener('click', (event) => {
                    if (!confirm(item.dataset.confirm)) {
                        event.preventDefault();
                    }
                });
            });
        </script>
    </body>
    </html>
    <?php
}
