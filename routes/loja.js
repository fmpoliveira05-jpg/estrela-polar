// =====================================================================
// Rotas públicas da loja: página inicial, catálogo, produto, sobre e contactos
// =====================================================================
const express = require('express');
const Produto = require('../models/Produto');
const Categoria = require('../models/Categoria');
const Mensagem = require('../models/Mensagem');
const { escaparRegex } = require('../utils/texto');

const router = express.Router();
const POR_PAGINA = 8;

// Página inicial: produtos em destaque e categorias
router.get('/', async (req, res) => {
  const destaques = await Produto.find({ destaque: true }).populate('categoria').limit(4);
  const novidades = await Produto.find().sort({ createdAt: -1 }).limit(4);
  const categorias = await Categoria.find().sort({ nome: 1 });
  res.render('loja/index', { titulo: 'Início', destaques, novidades, categorias });
});

// Catálogo com pesquisa, filtro por categoria, ordenação e páginas
// Exemplo: /produtos?q=celestron&categoria=...&ordem=preco-asc&pagina=2
router.get('/produtos', async (req, res) => {
  const { q = '', categoria = '', ordem = 'recentes' } = req.query;
  const pagina = Math.max(parseInt(req.query.pagina) || 1, 1);

  // Monta o filtro aos poucos (só com o que o utilizador escolheu)
  const filtro = {};
  if (q) filtro.nome = { $regex: escaparRegex(q), $options: 'i' }; // contém o texto, sem distinguir maiúsculas
  if (categoria) filtro.categoria = categoria;

  const ordens = { 'recentes': { createdAt: -1 }, 'preco-asc': { preco: 1 }, 'preco-desc': { preco: -1 }, 'nome': { nome: 1 } };

  const total = await Produto.countDocuments(filtro);
  const produtos = await Produto.find(filtro)
    .populate('categoria') // troca o id da categoria pelo documento da categoria
    .sort(ordens[ordem] || ordens.recentes)
    .skip((pagina - 1) * POR_PAGINA)
    .limit(POR_PAGINA);
  const categorias = await Categoria.find().sort({ nome: 1 });

  res.render('loja/produtos', {
    titulo: 'Produtos', produtos, categorias, q, categoria, ordem, pagina,
    paginas: Math.ceil(total / POR_PAGINA), total,
  });
});

// Página de um produto
router.get('/produtos/:id', async (req, res) => {
  const produto = await Produto.findById(req.params.id).populate('categoria').catch(() => null); // id inválido -> null
  if (!produto) return res.status(404).render('erro', { titulo: 'Produto não encontrado', mensagem: 'Este produto não existe.' });
  // produtos da mesma categoria (sem o próprio)
  const relacionados = await Produto.find({ categoria: produto.categoria._id, _id: { $ne: produto._id } }).limit(4);
  res.render('loja/produto', { titulo: produto.nome, produto, relacionados });
});

router.get('/sobre', (req, res) => res.render('loja/sobre', { titulo: 'Sobre nós' }));

router.get('/contactos', (req, res) => res.render('loja/contactos', { titulo: 'Contactos', dados: {}, erros: [] }));

// Guarda a mensagem do formulário de contactos
router.post('/contactos', async (req, res) => {
  try {
    const { nome, email, assunto, texto } = req.body; // só os campos que interessam
    await Mensagem.create({ nome, email, assunto, texto });
    req.session.flash = { tipo: 'sucesso', texto: 'Mensagem enviada. Respondemos em breve!' };
    res.redirect('/contactos');
  } catch (err) {
    // erros de validação do Mongoose: mostra-os no formulário, sem perder o que foi escrito
    const erros = err.errors ? Object.values(err.errors).map(e => e.message) : [err.message];
    res.status(400).render('loja/contactos', { titulo: 'Contactos', dados: req.body, erros });
  }
});

module.exports = router;
