# Estrela Polar: loja online de astronomia

Projeto de demonstração da **PAP do 12.º TGPSI** (ES Vilela). É uma loja online completa, feita com as mesmas tecnologias que vão usar no vosso site. **Podem copiar e adaptar o código à vontade**, mas têm de o perceber para a defesa (ver [docs/DEFESA.md](docs/DEFESA.md)).

## O que o site faz

| Visitante | Cliente (com conta) | Administrador |
|---|---|---|
| Ver produtos, pesquisar, filtrar e ordenar | Tudo o que o visitante faz | Painel com números (vendas, stock baixo…) |
| Ver o detalhe de um produto | Finalizar a compra (checkout) | Criar, editar e apagar produtos (com imagem) |
| Adicionar ao carrinho | Ver as suas encomendas | Criar, editar e apagar categorias |
| Criar conta e entrar | Alterar os seus dados | Mudar o estado das encomendas |
| Enviar uma mensagem (contactos) | | Ler e apagar mensagens; gerir utilizadores |

## Tecnologias

| Camada | Tecnologia | Para quê |
|---|---|---|
| Browser | HTML, CSS e JavaScript | O que o visitante vê e usa |
| Servidor | PHP (Apache do XAMPP) | Recebe os pedidos, aplica as regras e gera as páginas |
| Base de dados | MySQL (MariaDB do XAMPP) + PDO | Guarda produtos, utilizadores, encomendas… |
| Sessões | `$_SESSION` do PHP | Lembra-se de quem fez login e do carrinho |
| Segurança | `password_hash`, prepared statements, `htmlspecialchars`, token CSRF | Palavras-passe cifradas, proteção contra SQL injection, XSS e CSRF |

## Como pôr a funcionar

Precisas do XAMPP e do VS Code (ver o Cheat Sheet da PAP).

1. Copia a pasta `estrela-polar` para `C:\xampp\htdocs\`.
2. Abre o **XAMPP Control Panel** e carrega em **Start** no **Apache** e no **MySQL**.
3. Cria a base de dados: abre http://localhost/phpmyadmin › **Importar** › escolhe `database/estrela_polar.sql` › **Importar**.
   (Apaga e volta a criar a base de dados `estrela_polar`, com os dados de exemplo.)
4. Na pasta `config`, copia o ficheiro `config.example.php` para um ficheiro novo chamado `config.php`.
   No XAMPP não é preciso mudar nada (utilizador `root`, sem palavra-passe).
5. Abre http://localhost/estrela-polar

**Contas de exemplo**

- Administrador: `admin@estrelapolar.pt` / `admin123`
- Cliente: `ana@exemplo.pt` / `cliente123`

## Estrutura das pastas

```
estrela-polar/
├── index.php, products.php, product.php, about.php, contact.php   ← páginas da loja
├── cart.php, checkout.php                                         ← carrinho e finalizar compra
├── login.php, register.php, logout.php, account.php, order.php    ← conta do cliente
├── admin/               ← backoffice (só administradores)
│   ├── index.php        ← painel
│   ├── products.php  product-form.php  categories.php
│   └── orders.php  messages.php  users.php
├── api/search.php       ← API em JSON (sugestões da pesquisa)
├── config/
│   ├── config.example.php  ← modelo (vai para o GitHub)
│   └── config.php          ← dados da base de dados (NÃO vai para o GitHub)
├── database/estrela_polar.sql  ← cria as tabelas e os dados de exemplo
├── includes/            ← código PHP partilhado por todas as páginas
│   ├── bootstrap.php    ← incluído no início de cada página: liga tudo
│   ├── db.php           ← ligação à base de dados (PDO)
│   ├── functions.php    ← e(), url(), redirect(), money(), flash(), CSRF, upload
│   ├── auth.php         ← login, logout, require_login(), require_admin()
│   └── cart.php         ← funções do carrinho
├── templates/           ← pedaços de HTML repetidos
│   ├── header.php  footer.php  alerts.php  product-card.php  admin-menu.php
├── assets/              ← ficheiros enviados tal e qual para o browser
│   ├── css/style.css    ← o aspeto (muda as cores em :root)
│   ├── js/main.js       ← o JavaScript do browser
│   └── img/             ← logótipo e imagens dos produtos
└── uploads/             ← imagens carregadas no backoffice
```

## Como está organizada cada página

Todas as páginas seguem a mesma ordem:

```php
<?php
require __DIR__ . '/includes/bootstrap.php';   // 1. configuração, base de dados e sessão

if (is_post()) {                                // 2. se o formulário foi enviado: validar e gravar
    ...
    redirect('pagina.php');
}

$products = db()->query('SELECT ...')->fetchAll();   // 3. ler os dados a mostrar

$pageTitle = 'Título';
require __DIR__ . '/templates/header.php';      // 4. mostrar o HTML
?>
<h1>...</h1>
<?php require __DIR__ . '/templates/footer.php'; ?>
```

## Regras de ouro (usadas em todo o código)

| Regra | Como | Porquê |
|---|---|---|
| Nunca juntar o que o utilizador escreve ao SQL | `db()->prepare('... WHERE id = ?')->execute([$id])` | SQL injection |
| Escapar sempre o que se mostra | `<?= e($product['name']) ?>` | XSS |
| Formulários POST levam o token | `<?= csrf_field() ?>` e `is_post()` | CSRF |
| Palavras-passe só como hash | `password_hash()` e `password_verify()` | Se a base de dados for roubada |
| Depois de gravar, redirecionar | `redirect('...')` | Atualizar a página não volta a enviar o formulário |
| Proteger as páginas no servidor | `require_login()` e `require_admin()` | Esconder um botão não chega |

## Adaptar ao vosso tema

Lê o guia passo a passo: [docs/ADAPTAR.md](docs/ADAPTAR.md).

## Preparar a defesa

Perguntas que o júri costuma fazer, com respostas: [docs/DEFESA.md](docs/DEFESA.md).
