// =====================================================================
// Estrela Polar - loja online de astronomia
// Projeto de demonstração da PAP (12.º TGPSI, ES Vilela)
//
// Arquitetura (MVC):
//   models/  -> os dados (Mongoose / MongoDB)
//   views/   -> as páginas (EJS: HTML com espaços para os dados)
//   routes/  -> os "controladores": recebem o pedido, falam com a BD e escolhem a página
// =====================================================================
require('dotenv').config({ quiet: true }); // lê o ficheiro .env para process.env
const path = require('path');
const express = require('express');
const session = require('express-session');
const { MongoStore } = require('connect-mongo');
const ligarBD = require('./config/db');

const app = express();
const PORT = process.env.PORT || 3000;

// ---------- Configuração
app.set('view engine', 'ejs'); // as páginas são ficheiros .ejs
app.set('views', path.join(__dirname, 'views'));
app.use(express.static(path.join(__dirname, 'public'))); // CSS, JS e imagens
app.use(express.urlencoded({ extended: true })); // lê os dados dos formulários (req.body)
app.use(express.json()); // lê dados em JSON (para a API)

// ---------- Sessões: o servidor "lembra-se" de quem fez login e do carrinho
// As sessões ficam guardadas no MongoDB (coleção "sessions"), por isso não se perdem ao reiniciar.
app.use(session({
  secret: process.env.SESSION_SECRET || 'segredo-de-desenvolvimento',
  resave: false,
  saveUninitialized: false,
  store: MongoStore.create({ mongoUrl: process.env.MONGODB_URI }),
  cookie: { httpOnly: true, maxAge: 1000 * 60 * 60 * 24 * 7 }, // 7 dias
}));

// ---------- Variáveis disponíveis em TODAS as páginas (res.locals)
app.use((req, res, next) => {
  res.locals.utilizador = req.session.utilizador || null; // quem tem sessão iniciada
  const carrinho = req.session.carrinho || [];
  res.locals.carrinhoQtd = carrinho.reduce((soma, item) => soma + item.quantidade, 0);
  res.locals.caminho = req.path; // para marcar o menu ativo
  res.locals.flash = req.session.flash || null; // mensagem de sucesso/erro (aparece uma vez)
  delete req.session.flash;
  res.locals.euros = valor => Number(valor).toLocaleString('pt-PT', { style: 'currency', currency: 'EUR' });
  next();
});

// ---------- Rotas
app.use('/', require('./routes/loja'));
app.use('/', require('./routes/conta'));
app.use('/carrinho', require('./routes/carrinho'));
app.use('/admin', require('./routes/admin'));
app.use('/api', require('./routes/api'));

// ---------- Página não encontrada (404)
app.use((req, res) => {
  res.status(404).render('erro', { titulo: 'Página não encontrada', mensagem: 'A página que procuras não existe.' });
});

// ---------- Erros (o Express 5 apanha também os erros das funções async)
app.use((err, req, res, next) => {
  console.error(err);
  res.status(500).render('erro', { titulo: 'Ocorreu um erro', mensagem: err.message });
});

// ---------- Arrancar: primeiro a base de dados, depois o servidor
ligarBD().then(() => {
  app.listen(PORT, () => console.log(`Servidor em http://localhost:${PORT}`));
});
