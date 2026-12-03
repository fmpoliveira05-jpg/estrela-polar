# Preparar a defesa da PAP

Perguntas que o júri costuma fazer sobre um site como este, com respostas curtas. **Não decorem**: abram o código e confirmem cada resposta. Adaptem os exemplos ao vosso site.

## Arquitetura

**1. Explica a arquitetura do vosso site.**
É uma aplicação cliente-servidor em três camadas: o **browser** mostra as páginas (HTML, CSS e JavaScript); o **servidor** (Apache com PHP, do XAMPP) recebe os pedidos, aplica as regras e gera as páginas; a **base de dados** (MySQL) guarda os dados. O código PHP repetido está em `includes/` (funções) e o HTML repetido em `templates/` (cabeçalho, rodapé, cartão de produto).

**2. O que acontece quando clico em "Produtos"?**
O browser pede `products.php`. O Apache entrega o ficheiro ao PHP, que liga à base de dados (`db()`), faz um `SELECT` com os filtros escolhidos e escreve o HTML com os produtos. O browser recebe só o HTML: não vê o código PHP.

**3. Qual é a diferença entre GET e POST?**
GET pede uma página ou dados (os parâmetros vão no endereço, ex.: `products.php?q=tele`, lidos com `$_GET`). POST envia dados para o servidor alterar alguma coisa (criar conta, adicionar ao carrinho, guardar um produto); os dados vão no corpo do pedido (`$_POST`).

**4. O que faz o `bootstrap.php`?**
É incluído no início de todas as páginas: carrega a configuração (`config.php`), inicia a sessão e carrega as funções da base de dados, do login e do carrinho. Assim, não se repete este código em cada página.

**5. Porque é que, depois de gravar, fazem `redirect()`?**
Para o browser pedir a página de novo com GET. Se o utilizador atualizar a página (F5), não volta a enviar o formulário (não cria duas encomendas iguais).

**6. O que é uma API? Têm alguma?**
Sim: `api/search.php?q=` responde em JSON (dados, não HTML). O JavaScript do browser (`assets/js/main.js`) usa `fetch` para lhe pedir sugestões enquanto o utilizador escreve na pesquisa, sem recarregar a página.

## Base de dados

**7. Que tabelas têm e como se relacionam?**
`categories`, `products`, `users`, `orders`, `order_items` e `messages`.
- Uma categoria tem muitos produtos (`products.category_id` → `categories.id`).
- Um utilizador tem muitas encomendas (`orders.user_id` → `users.id`).
- Uma encomenda tem muitas linhas (`order_items.order_id` → `orders.id`) e cada linha refere um produto (`order_items.product_id` → `products.id`).

**8. Porque é que as linhas da encomenda guardam o nome e o preço, se já têm o id do produto?**
Porque o preço pode mudar ou o produto pode ser apagado. A encomenda tem de mostrar sempre o preço a que foi vendido.

**9. O que acontece se tentarem apagar uma categoria que tem produtos?**
A chave estrangeira tem `ON DELETE RESTRICT`: o MySQL não deixa. O código confirma antes (`SELECT COUNT(*)`) e mostra uma mensagem.

**10. O que é o PDO?**
A forma de o PHP falar com a base de dados (`includes/db.php`). Usamos sempre **prepared statements**: o SQL tem `?` no lugar dos valores e os valores vão à parte, no `execute([...])`.

**11. Onde usam JOIN e GROUP BY?**
- `JOIN`: os cartões de produto mostram o nome da categoria (`products JOIN categories`).
- `GROUP BY` com `SUM`: os produtos mais vendidos no painel (`admin/index.php`).
- `LEFT JOIN` com `COUNT`: o número de produtos de cada categoria (`admin/categories.php`).

**12. O que é uma transação? Onde a usam?**
Um conjunto de operações que se fazem todas ou nenhuma. No checkout, baixa-se o stock, grava-se a encomenda e as linhas: se faltar stock a meio, o `rollBack()` desfaz tudo. Também ao cancelar uma encomenda (muda o estado e devolve o stock).

## Segurança

**13. Como guardam as palavras-passe?**
Nunca em texto simples. No registo, `password_hash()` calcula o **hash**; no login, `password_verify()` compara a palavra-passe escrita com o hash. Se a base de dados for roubada, as palavras-passe não ficam à vista.

**14. Como funciona o login?**
Em `login.php`, procura-se o utilizador pelo email e verifica-se a palavra-passe. Se estiver certa, guarda-se na **sessão** (`$_SESSION['user']`) o id, o nome e o tipo. O browser recebe um cookie com o identificador da sessão e envia-o em cada pedido; assim, o servidor sabe quem é.

**15. Como impedem um cliente de entrar no backoffice?**
Todas as páginas de `admin/` chamam `require_admin()` logo no início, que só deixa continuar se `$_SESSION['user']['role'] === 'admin'`. Esconder o botão não chega: a proteção tem de estar no servidor.

**16. O que é SQL injection? Como se protegem?**
É escrever SQL num campo para alterar a consulta (ex.: `' OR 1=1 --` no login). Com prepared statements, o que o utilizador escreve é sempre tratado como um valor, nunca como SQL.

**17. O que é XSS? Como se protegem?**
É injetar HTML ou JavaScript num campo (ex.: uma mensagem com `<script>`). Tudo o que se mostra passa pela função `e()` (`htmlspecialchars`), que transforma `<` em `&lt;`.

**18. O que é CSRF? Como se protegem?**
É outro site enviar um formulário para o nosso em nome do utilizador com sessão iniciada. Cada formulário POST leva um código secreto da sessão (`csrf_field()`) e `is_post()` confirma-o antes de fazer alguma coisa.

**19. Que outras proteções têm?**
- Mensagem de login igual para email ou palavra-passe errados (não se diz qual falhou).
- Novo id de sessão ao fazer login (`session_regenerate_id`).
- O upload só aceita imagens até 2 MB, confirmadas pelo conteúdo, e com um nome novo.
- O checkout lê os preços e o stock da base de dados (não confia no carrinho) e só baixa o stock se houver (`AND stock >= ?`).
- Os dados de acesso à base de dados estão no `config.php`, que não vai para o GitHub (`.gitignore`).

## Funcionalidades

**20. Onde fica o carrinho?**
Na sessão (`$_SESSION['cart']`), como pares id do produto => quantidade. Os nomes, os preços e o stock vêm sempre da base de dados (`cart_details()`). Funciona sem login; só o checkout precisa de login.

**21. O que é um CRUD? Onde está?**
Create, Read, Update, Delete: criar, ler, alterar e apagar. Os produtos têm um CRUD completo no backoffice (`admin/products.php` e `admin/product-form.php`); as categorias também (`admin/categories.php`).

**22. Como funciona a pesquisa e os filtros?**
O formulário usa GET, por isso os filtros ficam no endereço. `products.php` monta o `WHERE` só com o que foi escolhido (`LIKE` para o texto, `=` para a categoria) e usa `ORDER BY`, `LIMIT` e `OFFSET` para ordenar e dividir em páginas.

**23. O site funciona no telemóvel?**
Sim. O CSS usa grelhas flexíveis (`grid` com `auto-fill`) e uma media query (`@media (max-width: 800px)`) que muda o menu para um botão e põe as colunas umas por baixo das outras.

## Trabalho em equipa

**24. Como dividiram o trabalho? Como juntaram o código?**
Com Git, GitHub e GitHub Desktop. Cada um fazia commits pequenos e push no fim de cada aula; antes de começar, fazia pull. O histórico de commits mostra quem fez o quê (no GitHub: Insights › Contributors).

**25. O que é um commit? E um conflito?**
Um commit é uma versão gravada do projeto, com uma mensagem. Um conflito acontece quando os dois alteram a mesma linha do mesmo ficheiro: o Git pede para escolhermos qual fica.

## Demonstração (sugestão de guião, 5 minutos)

1. Página inicial › pesquisa com sugestões › filtro por categoria e ordenação.
2. Produto › adicionar ao carrinho › mudar a quantidade.
3. Criar conta › finalizar a compra › ver a encomenda na área do cliente.
4. Entrar como admin › painel › mudar o estado da encomenda.
5. Criar um produto com imagem › mostrar que aparece na loja.
6. Mostrar o mesmo produto no phpMyAdmin.
7. Mostrar o código de uma página (ex.: o checkout) e explicar.
