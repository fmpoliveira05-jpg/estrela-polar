// =====================================================================
// Conta do cliente: registo, login, logout, perfil e encomendas
// =====================================================================
const express = require('express');
const Utilizador = require('../models/Utilizador');
const Encomenda = require('../models/Encomenda');
const { precisaLogin } = require('../middleware/auth');

const router = express.Router();

// Guarda na sessão só o necessário (nunca a palavra-passe!)
function iniciarSessao(req, u) {
  req.session.utilizador = { id: u.id, nome: u.nome, email: u.email, tipo: u.tipo };
}

// ---------- Registo
router.get('/registo', (req, res) => res.render('conta/registo', { titulo: 'Criar conta', dados: {}, erros: [] }));

router.post('/registo', async (req, res) => {
  const { nome, email, password, confirmar } = req.body;
  const erros = [];
  if (!nome || !email || !password) erros.push('Preenche todos os campos.');
  if (password && password.length < 6) erros.push('A palavra-passe tem de ter pelo menos 6 caracteres.');
  if (password !== confirmar) erros.push('As palavras-passe não são iguais.');
  if (email && await Utilizador.findOne({ email: email.toLowerCase() })) erros.push('Já existe uma conta com este email.');
  if (erros.length) return res.status(400).render('conta/registo', { titulo: 'Criar conta', dados: req.body, erros });

  // tipo: 'cliente' por omissão. Nunca se aceita o tipo vindo do formulário (senão alguém criava um admin)
  const u = await Utilizador.create({ nome, email, password });
  iniciarSessao(req, u);
  req.session.flash = { tipo: 'sucesso', texto: `Bem-vindo(a), ${u.nome}!` };
  res.redirect('/');
});

// ---------- Login
router.get('/login', (req, res) => res.render('conta/login', { titulo: 'Entrar', email: '', erro: null }));

router.post('/login', async (req, res) => {
  const { email = '', password = '' } = req.body;
  const u = await Utilizador.findOne({ email: email.toLowerCase().trim() });
  // Mensagem igual para email ou palavra-passe errados (não se diz qual falhou)
  if (!u || !(await u.verificarPassword(password))) {
    return res.status(401).render('conta/login', { titulo: 'Entrar', email, erro: 'Email ou palavra-passe errados.' });
  }
  iniciarSessao(req, u);
  const destino = req.session.voltarPara || (u.tipo === 'admin' ? '/admin' : '/');
  delete req.session.voltarPara;
  req.session.flash = { tipo: 'sucesso', texto: `Olá, ${u.nome}!` };
  res.redirect(destino);
});

// ---------- Logout (apaga a sessão)
router.post('/logout', (req, res) => {
  req.session.destroy(() => res.redirect('/'));
});

// ---------- Área do cliente: dados e encomendas
router.get('/conta', precisaLogin, async (req, res) => {
  const cliente = await Utilizador.findById(req.session.utilizador.id);
  const encomendas = await Encomenda.find({ cliente: cliente._id }).sort({ createdAt: -1 });
  res.render('conta/conta', { titulo: 'A minha conta', cliente, encomendas });
});

router.post('/conta', precisaLogin, async (req, res) => {
  const { nome, morada, telefone } = req.body;
  await Utilizador.updateOne({ _id: req.session.utilizador.id }, { nome, morada, telefone }, { runValidators: true });
  req.session.utilizador.nome = nome;
  req.session.flash = { tipo: 'sucesso', texto: 'Dados atualizados.' };
  res.redirect('/conta');
});

// Detalhe de uma encomenda (só do próprio cliente, ou do admin)
router.get('/conta/encomendas/:id', precisaLogin, async (req, res) => {
  const encomenda = await Encomenda.findById(req.params.id).populate('cliente').catch(() => null);
  const dono = encomenda && (encomenda.cliente.id === req.session.utilizador.id || req.session.utilizador.tipo === 'admin');
  if (!dono) return res.status(404).render('erro', { titulo: 'Encomenda não encontrada', mensagem: 'Esta encomenda não existe.' });
  res.render('conta/encomenda', { titulo: 'Encomenda', encomenda });
});

module.exports = router;
