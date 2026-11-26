# Preparar a defesa da PAP

Perguntas que o júri costuma fazer sobre um site como este, com respostas curtas. **Não decorem**: abram o código e confirmem cada resposta. Adaptem os exemplos ao vosso site.

## Arquitetura

**1. Explica a arquitetura do vosso site.**
É uma aplicação cliente-servidor em três camadas: o **browser** mostra as páginas (HTML, CSS e JavaScript); o **servidor** (Node.js com Express) recebe os pedidos, aplica as regras e gera as páginas; a **base de dados** (MongoDB) guarda os dados. O código segue o padrão **MVC**: `models` (dados), `views` (páginas EJS) e `routes` (controladores).

**2. O que acontece quando clico em "Produtos"?**
O browser faz um pedido `GET /produtos`. O Express encontra a rota em `routes/loja.js`, que pede os produtos ao MongoDB com o Mongoose (`Produto.find(...)`). Depois faz `res.render('loja/produtos', { produtos })`: o EJS junta os dados ao HTML e o servidor devolve a página pronta ao browser.

**3. Qual é a diferença entre GET e POST?**
GET pede uma página ou dados (os parâmetros vão no endereço, ex.: `/produtos?q=tele`). POST envia dados para o servidor alterar alguma coisa (criar conta, adicionar ao carrinho, guardar um produto); os dados vão no corpo do pedido (`req.body`).

**4. O que é o Node.js? E o Express?**
O Node.js permite correr JavaScript fora do browser, no servidor. O Express é uma biblioteca para Node.js que facilita criar um servidor web: definir rotas (`app.get`, `router.post`), ler formulários e enviar respostas.

**5. O que é o EJS?**
Um motor de templates: são ficheiros HTML com espaços para os dados. `<%= ... %>` escreve um valor (e protege contra HTML malicioso); `<% ... %>` executa JavaScript (ifs e ciclos); `<%- include(...) %>` inclui outro ficheiro (cabeçalho, rodapé).

**6. O que é um middleware?**
Uma função que corre antes da rota e decide se o pedido continua (`next()`). Exemplos no projeto: `precisaLogin` e `precisaAdmin` (em `middleware/auth.js`), o `express.urlencoded` (lê os formulários) e o `multer` (recebe as imagens).

**7. O que é uma API? Têm alguma?**
Sim: `GET /api/produtos?q=` responde em JSON (dados, não HTML). O JavaScript do browser (`public/js/main.js`) usa `fetch` para lhe pedir sugestões enquanto o utilizador escreve na pesquisa, sem recarregar a página.

## Base de dados

**8. Porque escolheram o MongoDB e não o SQL Server?**
O MongoDB guarda documentos parecidos com objetos JavaScript (JSON), por isso encaixa bem com o Node.js. Não é preciso criar tabelas antes: o esquema está no código (Mongoose). O Atlas é gratuito, está na cloud e o par usa a mesma base de dados em casa e na escola.

**9. Diferenças entre MongoDB e uma base de dados relacional?**

| Relacional (SQL) | MongoDB |
|---|---|
| Base de dados › tabelas › linhas | Base de dados › coleções › documentos |
| Esquema fixo (CREATE TABLE) | Esquema flexível (definido no Mongoose) |
| Chaves estrangeiras e JOIN | Referências (`ref`) e `populate()`, ou documentos dentro de documentos |
| SQL | Métodos: `find`, `create`, `updateOne`, `deleteOne`, `aggregate` |

**10. Que coleções têm e como se relacionam?**
`categorias`, `produtos`, `utilizadores`, `encomendas` e `mensagens`. Cada produto tem uma referência à sua categoria (`categoria: ObjectId`) e cada encomenda tem uma referência ao cliente. Os itens da encomenda estão **dentro** da encomenda (documentos embebidos).

**11. Porque é que os itens da encomenda guardam o nome e o preço, se já têm a referência ao produto?**
Porque o preço pode mudar ou o produto pode ser apagado. A encomenda tem de mostrar sempre o preço a que foi vendido.

**12. O que faz o `populate()`?**
Troca o id guardado numa referência pelo documento completo. Ex.: `Produto.find().populate('categoria')` faz com que `produto.categoria.nome` funcione. É parecido com um JOIN.

**13. O que é o Mongoose?**
Uma biblioteca que liga o Node.js ao MongoDB. Permite definir esquemas (campos, tipos, validações como `required` e `min`) e dá métodos simples para criar, ler, alterar e apagar.

## Segurança

**14. Como guardam as palavras-passe?**
Nunca em texto simples. Antes de guardar o utilizador, o `pre('save')` em `models/Utilizador.js` calcula o **hash** com o bcrypt. No login, o `bcrypt.compare` compara a palavra-passe escrita com o hash. Se a base de dados for roubada, as palavras-passe não ficam à vista.

**15. Como funciona o login?**
Na rota `POST /login`, procura-se o utilizador pelo email e verifica-se a palavra-passe. Se estiver certa, guarda-se na **sessão** (`req.session.utilizador`) o id, o nome e o tipo. O browser recebe um cookie com o identificador da sessão e envia-o em cada pedido; assim, o servidor sabe quem é.

**16. Como impedem um cliente de entrar no backoffice?**
Todas as rotas de `routes/admin.js` passam pelo middleware `precisaAdmin`, que só deixa continuar se `req.session.utilizador.tipo === 'admin'`. Esconder o botão não chega: a proteção tem de estar no servidor.

**17. Um utilizador pode registar-se como administrador?**
Não. A rota de registo só usa o nome, o email e a palavra-passe do formulário; o tipo é sempre `cliente` (valor por omissão do modelo). Só um admin pode mudar o tipo de outro utilizador.

**18. Onde está o endereço da base de dados? Porque não está no código?**
No ficheiro `.env`, que está no `.gitignore`. Tem a palavra-passe da base de dados: se fosse para o GitHub, qualquer pessoa a via.

**19. Que outras proteções têm?**
- Mensagem de login igual para email ou palavra-passe errados (não se diz qual falhou).
- `<%= %>` no EJS escapa o HTML (evita que alguém injete código numa mensagem ou num nome).
- A pesquisa escapa os caracteres especiais (`utils/texto.js`).
- O upload só aceita imagens até 2 MB.
- O checkout volta a confirmar o stock e os preços na base de dados (não confia no carrinho).
- Melhorias possíveis: proteção CSRF, limitar tentativas de login, HTTPS ao publicar.

## Funcionalidades

**20. Onde fica o carrinho?**
Na sessão do servidor (`req.session.carrinho`), uma lista com o id, o nome, o preço, a imagem e a quantidade de cada produto. Funciona mesmo sem login; só o checkout precisa de login.

**21. O que acontece quando o cliente confirma a encomenda?**
Em `routes/carrinho.js` (`POST /checkout`): (1) confirma o stock e o preço de cada produto na base de dados; (2) cria a encomenda; (3) baixa o stock com `$inc`; (4) guarda a morada no perfil e esvazia o carrinho.

**22. E se o administrador cancelar uma encomenda?**
O estado passa a "Cancelada" e o stock de cada produto volta a subir (rota `POST /admin/encomendas/:id/estado`).

**23. O que é um CRUD? Onde está?**
Create, Read, Update, Delete: criar, ler, alterar e apagar. Os produtos têm um CRUD completo no backoffice (`routes/admin.js` e `views/admin/produto-form.ejs`).

**24. Como funciona a pesquisa e os filtros?**
O formulário usa GET, por isso os filtros ficam no endereço. A rota monta um objeto `filtro` só com o que foi escolhido (texto com `$regex`, categoria) e usa `sort`, `skip` e `limit` para ordenar e dividir em páginas.

**25. O site funciona no telemóvel?**
Sim. O CSS usa grelhas flexíveis (`grid` com `auto-fill`) e uma media query (`@media (max-width: 800px)`) que muda o menu para um botão e põe as colunas umas por baixo das outras.

## Trabalho em equipa

**26. Como dividiram o trabalho? Como juntaram o código?**
Com Git e GitHub. Cada funcionalidade foi feita num branch (ex.: `feature/carrinho`); quando ficava pronta, abríamos um pull request, o colega revia e fazíamos o merge no `main`. O histórico de commits mostra quem fez o quê. (Mostrem o GitHub: Insights › Contributors.)

**27. O que é um commit? E um conflito?**
Um commit é uma versão gravada do projeto, com uma mensagem. Um conflito acontece quando os dois alteram a mesma linha do mesmo ficheiro: o Git pede para escolhermos qual fica.

## Demonstração (sugestão de guião, 5 minutos)

1. Página inicial › pesquisa com sugestões › filtro por categoria e ordenação.
2. Produto › adicionar ao carrinho › mudar a quantidade.
3. Criar conta › finalizar a compra › ver a encomenda na área do cliente.
4. Entrar como admin › painel › mudar o estado da encomenda.
5. Criar um produto com imagem › mostrar que aparece na loja.
6. Mostrar o mesmo produto na base de dados (MongoDB for VS Code ou Atlas).
7. Mostrar o código de uma rota (ex.: o checkout) e explicar.
