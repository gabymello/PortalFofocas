# Fofocalizando

Portal de notícias de fofoca, celebridades, influenciadores, reality shows, bastidores da internet e entretenimento, feito em PHP puro com MySQL.

## Objetivo

O projeto permite que usuários cadastrados publiquem notícias, editem o próprio perfil e gerenciem apenas as notícias que eles mesmos criaram. Visitantes também podem curtir e comentar nas notícias.

## Tecnologias usadas

- PHP puro
- MySQL
- PDO
- HTML5
- CSS3 sem Bootstrap
- JavaScript simples para menu responsivo e confirmação de exclusão
- Sessões PHP
- `password_hash` e `password_verify`

## Como importar o banco

1. Abra o XAMPP e inicie Apache e MySQL.
2. Acesse `http://localhost/phpmyadmin`.
3. Importe o arquivo `dump.sql`.
4. O script cria o banco `fofocanews`, as tabelas e alguns dados fictícios.

Usuários de exemplo:

- `lia@fofocanews.test`
- `caio@fofocanews.test`

Senha dos usuários de exemplo: `password`

## Como configurar a conexão

Edite `conexao.php` se o seu MySQL usar usuário ou senha diferentes:

```php
$host = 'localhost';
$banco = 'fofocanews';
$usuario = 'root';
$senha = '';
```

## Como rodar no XAMPP

1. Coloque a pasta do projeto dentro de `C:\xampp\htdocs`.
2. Importe o `dump.sql`.
3. Acesse no navegador:

```text
http://localhost/PortalFofocas/
```

Se você renomear a pasta, ajuste a URL conforme o novo nome.

## Funcionalidades

- Cadastro de usuários
- Login e logout
- Proteção de páginas privadas
- Dashboard do usuário
- Cadastro, edição e exclusão de notícias
- Controle para impedir edição ou exclusão de notícias de outro usuário
- Página inicial com notícias ordenadas por data
- Página individual da notícia
- Curtir e descurtir notícia
- Comentários em notícias
- Exclusão de comentários pelo próprio autor ou pelo autor da notícia
- Edição de perfil com nome, email, bio, foto e senha opcional
- Exclusão da própria conta
- Upload simples de imagens na pasta `imagens`

## Estrutura das pastas

```text
PortalFofocas/
├── index.php
├── noticia.php
├── login.php
├── cadastro.php
├── logout.php
├── dashboard.php
├── nova_noticia.php
├── editar_noticia.php
├── excluir_noticia.php
├── editar_perfil.php
├── excluir_usuario.php
├── comentar.php
├── excluir_comentario.php
├── curtir.php
├── conexao.php
├── funcoes.php
├── verifica_login.php
├── style.css
├── dump.sql
├── README.md
└── imagens/
```

## Observações

O sistema usa PDO com prepared statements, escape com `htmlspecialchars` na exibição dos dados e validações básicas nos formulários. Para publicar notícias é necessário estar logado; visitantes podem curtir e comentar.

com carinho, Gabriely e Camille.
