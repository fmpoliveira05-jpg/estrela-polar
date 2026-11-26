// =====================================================================
// Carrinho de compras e finalização da encomenda (checkout).
// O carrinho fica na sessão: req.session.carrinho = [{ produto, nome, preco, imagem, quantidade }]
// =====================================================================
const express = require('express');
const Produto = require('../models/Produto');
const Encomenda = require('../models/Encomenda');
const Utilizador = require('../models/Utilizador');
const { precisaLogin } = require('../middleware/auth');

const router = express.Router();

const totalDe = carrinho => carrinho.reduce((soma, item) => soma + item.preco * item.quantidade, 0);

// Ver o carrinho
router.get('/', (req, res) => {
  const carrinho = req.session.carrinho || [];
  res.render('loja/carrinho', { titulo: 'Carrinho', carrinho, total: totalDe(carrinho) });
});

// Adicionar um produto (o formulário envia a quantidade)
router.post('/adicionar/:id', async (req, res) => {
  const produto = await Produto.findById(req.params.id).catch(() => null);
  if (!produto) return res.redirect('/produtos');
  const quantidade = Math.max(parseInt(req.body.quantidade) || 1, 1);

  const carrinho = req.session.carrinho || [];
  const item = carrinho.find(i => i.produto === produto.id);
  const novaQtd = (item ? item.quantidade : 0) + quantidade;

  if (novaQtd > produto.stock) {
    req.session.flash = { tipo: 'erro', texto: `Só temos ${produto.stock} unidade(s) de ${produto.nome}.` };
    return res.redirect(req.get('Referrer') || '/produtos/' + produto.id);
  }
  if (item) item.quantidade = novaQtd;
  else carrinho.push({ produto: produto.id, nome: produto.nome, preco: produto.preco, imagem: produto.imagem, quantidade });

  req.session.carrinho = carrinho;
  req.session.flash = { tipo: 'sucesso', texto: `${produto.nome} foi adicionado ao carrinho.` };
  res.redirect(req.get('Referrer') || '/carrinho');
});

// Mudar a quantidade de um item
router.post('/atualizar/:id', async (req, res) => {
  const carrinho = req.session.carrinho || [];
  const item = carrinho.find(i => i.produto === req.params.id);
  if (item) {
    const produto = await Produto.findById(item.produto);
    const qtd = parseInt(req.body.quantidade) || 1;
    item.quantidade = Math.min(Math.max(qtd, 1), produto ? produto.stock : 1);
  }
  req.session.carrinho = carrinho;
  res.redirect('/carrinho');
});

// Tirar um item do carrinho
router.post('/remover/:id', (req, res) => {
  req.session.carrinho = (req.session.carrinho || []).filter(i => i.produto !== req.params.id);
  res.redirect('/carrinho');
});

// Página para finalizar a compra (só com login)
router.get('/checkout', precisaLogin, async (req, res) => {
  const carrinho = req.session.carrinho || [];
  if (!carrinho.length) return res.redirect('/carrinho');
  const cliente = await Utilizador.findById(req.session.utilizador.id);
  res.render('loja/checkout', { titulo: 'Finalizar compra', carrinho, total: totalDe(carrinho), morada: cliente.morada, erros: [] });
});

// Criar a encomenda: confirma o stock, grava a encomenda e baixa o stock
router.post('/checkout', precisaLogin, async (req, res) => {
  const carrinho = req.session.carrinho || [];
  if (!carrinho.length) return res.redirect('/carrinho');
  const erros = [];

  // 1. confirmar o stock de cada produto (pode ter mudado entretanto) e usar o preço atual
  const itens = [];
  for (const item of carrinho) {
    const produto = await Produto.findById(item.produto);
    if (!produto) erros.push(`O produto ${item.nome} já não existe.`);
    else if (produto.stock < item.quantidade) erros.push(`Só temos ${produto.stock} unidade(s) de ${produto.nome}.`);
    else itens.push({ produto: produto._id, nome: produto.nome, preco: produto.preco, quantidade: item.quantidade });
  }
  if (!req.body.morada || !req.body.morada.trim()) erros.push('Escreve a morada de entrega.');
  if (erros.length) {
    return res.status(400).render('loja/checkout', { titulo: 'Finalizar compra', carrinho, total: totalDe(carrinho), morada: req.body.morada, erros });
  }

  // 2. gravar a encomenda
  const encomenda = await Encomenda.create({
    cliente: req.session.utilizador.id, itens, total: totalDe(itens), morada: req.body.morada, pagamento: req.body.pagamento,
  });

  // 3. baixar o stock ($inc soma um valor; aqui soma um valor negativo)
  for (const item of itens) await Produto.updateOne({ _id: item.produto }, { $inc: { stock: -item.quantidade } });

  // 4. guardar a morada no perfil (para a próxima vez) e esvaziar o carrinho
  await Utilizador.updateOne({ _id: req.session.utilizador.id }, { morada: req.body.morada });
  req.session.carrinho = [];
  req.session.flash = { tipo: 'sucesso', texto: `Obrigado! A encomenda n.º ${encomenda.id.slice(-6).toUpperCase()} foi registada.` };
  res.redirect('/conta/encomendas/' + encomenda.id);
});

module.exports = router;
