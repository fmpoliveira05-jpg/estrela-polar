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
| Páginas | EJS | HTML com espaços para os dados (`<%= produto.nome %>`) |
| Servidor | Node.js + Express | Recebe os pedidos, aplica as regras e escolhe a página |
| Base de dados | MongoDB (Atlas) + Mongoose | Guarda produtos, utilizadores, encomendas… |
| Sessões | express-session + connect-mongo | Lembra-se de quem fez login e do carrinho |
| Segurança | bcryptjs | Guarda as palavras-passe cifradas (hash) |
| Imagens | multer | Recebe as imagens enviadas pelo administrador |

## Como pôr a funcionar

Precisas do Node.js, do VS Code e de uma base de dados no MongoDB Atlas (ver a aula "Preparar o PC para a PAP").

1. Abre a pasta do projeto no VS Code e abre o terminal (`Ctrl + ´`).
2. Instala os pacotes:
   ```
   npm install
   ```
3. Copia o ficheiro `.env.example` para um ficheiro novo chamado `.env` e põe lá o endereço da tua base de dados (`MONGODB_URI`).
4. Povoa a base de dados com os dados de exemplo (apaga o que lá estiver!):
   ```
   npm run seed
   ```
5. Arranca o servidor (reinicia sozinho quando guardas um ficheiro):
   ```
   npm run dev
   ```
6. Abre http://localhost:3000

**Contas de exemplo**

- Administrador: `admin@estrelapolar.pt` / `admin123`
- Cliente: `ana@exemplo.pt` / `cliente123`

## Estrutura das pastas (MVC)

```
estrela-polar/
├── server.js            ← o ponto de partida: configura o Express e liga tudo
├── seed.js              ← cria os dados de exemplo (npm run seed)
├── .env                 ← segredos (endereço da BD). NÃO vai para o GitHub
├── config/db.js         ← ligação ao MongoDB
├── models/              ← M: os dados (um ficheiro por coleção)
│   ├── Produto.js  Categoria.js  Utilizador.js  Encomenda.js  Mensagem.js
├── routes/              ← C: os controladores (o que acontece em cada endereço)
│   ├── loja.js          ← início, catálogo, produto, sobre, contactos
│   ├── carrinho.js      ← carrinho e checkout
│   ├── conta.js         ← registo, login, logout, área do cliente
│   ├── admin.js         ← backoffice (CRUD)
│   └── api.js           ← API em JSON (sugestões da pesquisa)
├── middleware/          ← funções que correm antes das rotas
│   ├── auth.js          ← precisaLogin e precisaAdmin
│   └── upload.js        ← upload das imagens (multer)
├── utils/texto.js       ← funções auxiliares
├── views/               ← V: as páginas (EJS)
│   ├── partials/        ← pedaços repetidos (cabeçalho, rodapé, cartão de produto)
│   ├── loja/  conta/  admin/
└── public/              ← ficheiros enviados tal e qual para o browser
    ├── css/style.css    ← o aspeto (muda as cores em :root)
    ├── js/main.js       ← o JavaScript do browser
    ├── img/             ← imagens do site
    └── uploads/         ← imagens carregadas no backoffice
```

## Todas as rotas

| Método | Endereço | Faz | Quem |
|---|---|---|---|
| GET | `/` | Página inicial | Todos |
| GET | `/produtos?q=&categoria=&ordem=&pagina=` | Catálogo com pesquisa, filtro, ordenação e páginas | Todos |
| GET | `/produtos/:id` | Detalhe de um produto | Todos |
| GET | `/sobre` · `/contactos` | Páginas informativas | Todos |
| POST | `/contactos` | Guarda uma mensagem | Todos |
| GET / POST | `/registo` · `/login` | Criar conta · entrar | Todos |
| POST | `/logout` | Sair | Com login |
| GET | `/carrinho` | Ver o carrinho | Todos |
| POST | `/carrinho/adicionar/:id` · `/atualizar/:id` · `/remover/:id` | Mexer no carrinho | Todos |
| GET / POST | `/carrinho/checkout` | Finalizar a compra | Com login |
| GET / POST | `/conta` | Dados e encomendas do cliente | Com login |
| GET | `/conta/encomendas/:id` | Detalhe de uma encomenda | Dono ou admin |
| GET | `/api/produtos?q=` | Sugestões da pesquisa (JSON) | Todos |
| GET / POST | `/admin/...` | Backoffice: produtos, categorias, encomendas, mensagens, utilizadores | Admin |

## Adaptar ao vosso tema

Lê o guia passo a passo: [docs/ADAPTAR.md](docs/ADAPTAR.md).

## Preparar a defesa

Perguntas que o júri costuma fazer, com respostas: [docs/DEFESA.md](docs/DEFESA.md).
