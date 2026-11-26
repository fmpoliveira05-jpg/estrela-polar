// =====================================================================
// Área de administração (backoffice). TODAS as rotas precisam de um admin.
// CRUD = Create (criar), Read (ler), Update (alterar), Delete (apagar)
// =====================================================================
const express = require('express');
const fs = require('fs');
const path = require('path');
const Produto = require('../models/Produto');
const Categoria = require('../models/Categoria');
const Encomenda = require('../models/Encomenda');
const Mensagem = require('../models/Mensagem');
const Utilizador = require('../models/Utilizador');
const upload = require('../middleware/upload');
const { precisaAdmin } = require('../middleware/auth');

const router = express.Router();
router.use(precisaAdmin); // protege todas as rotas deste ficheiro

// Junta os dados do formulário de produto (a checkbox só é enviada quando está marcada)
function dadosProduto(body) {
  const dados = { ...body, destaque: body.destaque === 'on' };
  if (!dados.categoria) dados.categoria = undefined; // "Escolhe…" -> sem categoria (dá o erro "Escolhe uma categoria")
  return dados;
}

const listaErros = err => (err.errors ? Object.values(err.errors).map(e => e.message) : [err.message]);

// Apaga do disco uma imagem carregada (só as de /uploads)
function apagarImagem(caminho) {
  if (caminho && caminho.startsWith('/uploads/')) fs.unlink(path.join(__dirname, '..', 'public', caminho), () => {});
}

// ---------- Painel com números
router.get('/', async (req, res) => {
  const [nProdutos, nEncomendas, nClientes, nMensagens] = await Promise.all([
    Produto.countDocuments(), Encomenda.countDocuments(), Utilizador.countDocuments({ tipo: 'cliente' }), Mensagem.countDocuments({ lida: false }),
  ]);
  // total vendido (sem as canceladas), com uma agregação do MongoDB
  const vendas = await Encomenda.aggregate([{ $match: { estado: { $ne: 'Cancelada' } } }, { $group: { _id: null, total: { $sum: '$total' } } }]);
  const semStock = await Produto.find({ stock: { $lte: 2 } }).sort({ stock: 1 });
  const ultimas = await Encomenda.find().populate('cliente').sort({ createdAt: -1 }).limit(5);
  res.render('admin/painel', { titulo: 'Painel', nProdutos, nEncomendas, nClientes, nMensagens, totalVendas: vendas[0] ? vendas[0].total : 0, semStock, ultimas });
});

// ---------- PRODUTOS
router.get('/produtos', async (req, res) => {
  const produtos = await Produto.find().populate('categoria').sort({ nome: 1 });
  res.render('admin/produtos', { titulo: 'Produtos', produtos });
});

router.get('/produtos/novo', async (req, res) => {
  const categorias = await Categoria.find().sort({ nome: 1 });
  res.render('admin/produto-form', { titulo: 'Novo produto', produto: {}, categorias, erros: [] });
});

// upload.single('imagem'): o campo <input type="file" name="imagem"> passa para req.file
router.post('/produtos/novo', upload.single('imagem'), async (req, res) => {
  const dados = dadosProduto(req.body);
  if (req.file) dados.imagem = '/uploads/' + req.file.filename;
  else delete dados.imagem;
  try {
    await Produto.create(dados);
    req.session.flash = { tipo: 'sucesso', texto: `Produto "${dados.nome}" criado.` };
    res.redirect('/admin/produtos');
  } catch (err) {
    if (req.file) apagarImagem(dados.imagem);
    const categorias = await Categoria.find().sort({ nome: 1 });
    res.status(400).render('admin/produto-form', { titulo: 'Novo produto', produto: dados, categorias, erros: listaErros(err) });
  }
});

router.get('/produtos/:id/editar', async (req, res) => {
  const produto = await Produto.findById(req.params.id);
  if (!produto) return res.redirect('/admin/produtos');
  const categorias = await Categoria.find().sort({ nome: 1 });
  res.render('admin/produto-form', { titulo: 'Editar produto', produto, categorias, erros: [] });
});

router.post('/produtos/:id/editar', upload.single('imagem'), async (req, res) => {
  const produto = await Produto.findById(req.params.id);
  if (!produto) return res.redirect('/admin/produtos');
  const antiga = produto.imagem;
  produto.set(dadosProduto(req.body)); // copia os campos do formulário
  if (req.file) produto.imagem = '/uploads/' + req.file.filename;
  try {
    await produto.save(); // save() corre as validações do modelo
    if (req.file) apagarImagem(antiga); // a imagem antiga já não é precisa
    req.session.flash = { tipo: 'sucesso', texto: `Produto "${produto.nome}" atualizado.` };
    res.redirect('/admin/produtos');
  } catch (err) {
    if (req.file) apagarImagem(produto.imagem);
    const categorias = await Categoria.find().sort({ nome: 1 });
    res.status(400).render('admin/produto-form', { titulo: 'Editar produto', produto, categorias, erros: listaErros(err) });
  }
});

router.post('/produtos/:id/apagar', async (req, res) => {
  const produto = await Produto.findByIdAndDelete(req.params.id);
  if (produto) {
    apagarImagem(produto.imagem);
    req.session.flash = { tipo: 'sucesso', texto: `Produto "${produto.nome}" apagado.` };
  }
  res.redirect('/admin/produtos');
});

// ---------- CATEGORIAS
router.get('/categorias', async (req, res) => {
  // agregação: conta quantos produtos tem cada categoria
  const contagem = await Produto.aggregate([{ $group: { _id: '$categoria', n: { $sum: 1 } } }]);
  const nPorCategoria = Object.fromEntries(contagem.map(c => [String(c._id), c.n]));
  const categorias = await Categoria.find().sort({ nome: 1 });
  res.render('admin/categorias', { titulo: 'Categorias', categorias, nPorCategoria, erros: [] });
});

router.post('/categorias', async (req, res) => {
  try {
    await Categoria.create(req.body);
    req.session.flash = { tipo: 'sucesso', texto: 'Categoria criada.' };
  } catch (err) {
    req.session.flash = { tipo: 'erro', texto: err.code === 11000 ? 'Já existe uma categoria com esse nome.' : listaErros(err).join(' ') };
  }
  res.redirect('/admin/categorias');
});

router.post('/categorias/:id/editar', async (req, res) => {
  try {
    await Categoria.findByIdAndUpdate(req.params.id, req.body, { runValidators: true });
    req.session.flash = { tipo: 'sucesso', texto: 'Categoria atualizada.' };
  } catch (err) {
    req.session.flash = { tipo: 'erro', texto: err.code === 11000 ? 'Já existe uma categoria com esse nome.' : listaErros(err).join(' ') };
  }
  res.redirect('/admin/categorias');
});

router.post('/categorias/:id/apagar', async (req, res) => {
  // não deixa apagar uma categoria com produtos (ficavam "órfãos")
  if (await Produto.exists({ categoria: req.params.id })) {
    req.session.flash = { tipo: 'erro', texto: 'Esta categoria tem produtos. Muda-os de categoria ou apaga-os primeiro.' };
  } else {
    await Categoria.findByIdAndDelete(req.params.id);
    req.session.flash = { tipo: 'sucesso', texto: 'Categoria apagada.' };
  }
  res.redirect('/admin/categorias');
});

// ---------- ENCOMENDAS
router.get('/encomendas', async (req, res) => {
  const filtro = req.query.estado ? { estado: req.query.estado } : {};
  const encomendas = await Encomenda.find(filtro).populate('cliente').sort({ createdAt: -1 });
  res.render('admin/encomendas', { titulo: 'Encomendas', encomendas, estados: Encomenda.ESTADOS, estado: req.query.estado || '' });
});

router.post('/encomendas/:id/estado', async (req, res) => {
  const encomenda = await Encomenda.findById(req.params.id);
  if (encomenda && Encomenda.ESTADOS.includes(req.body.estado)) {
    // ao cancelar, o stock volta para a loja
    if (req.body.estado === 'Cancelada' && encomenda.estado !== 'Cancelada') {
      for (const item of encomenda.itens) await Produto.updateOne({ _id: item.produto }, { $inc: { stock: item.quantidade } });
    }
    encomenda.estado = req.body.estado;
    await encomenda.save();
    req.session.flash = { tipo: 'sucesso', texto: `Encomenda passou a "${encomenda.estado}".` };
  }
  res.redirect(req.get('Referrer') || '/admin/encomendas');
});

// ---------- MENSAGENS
router.get('/mensagens', async (req, res) => {
  const mensagens = await Mensagem.find().sort({ lida: 1, createdAt: -1 });
  res.render('admin/mensagens', { titulo: 'Mensagens', mensagens });
});

router.post('/mensagens/:id/lida', async (req, res) => {
  const m = await Mensagem.findById(req.params.id);
  if (m) { m.lida = !m.lida; await m.save(); }
  res.redirect('/admin/mensagens');
});

router.post('/mensagens/:id/apagar', async (req, res) => {
  await Mensagem.findByIdAndDelete(req.params.id);
  req.session.flash = { tipo: 'sucesso', texto: 'Mensagem apagada.' };
  res.redirect('/admin/mensagens');
});

// ---------- UTILIZADORES
router.get('/utilizadores', async (req, res) => {
  const utilizadores = await Utilizador.find().sort({ tipo: 1, nome: 1 });
  res.render('admin/utilizadores', { titulo: 'Utilizadores', utilizadores });
});

router.post('/utilizadores/:id/tipo', async (req, res) => {
  // um admin não pode tirar a si próprio de admin (ficava sem acesso)
  if (req.params.id === req.session.utilizador.id) {
    req.session.flash = { tipo: 'erro', texto: 'Não podes mudar o teu próprio tipo.' };
  } else {
    const u = await Utilizador.findById(req.params.id);
    if (u) { u.tipo = u.tipo === 'admin' ? 'cliente' : 'admin'; await u.save(); req.session.flash = { tipo: 'sucesso', texto: `${u.nome} é agora ${u.tipo}.` }; }
  }
  res.redirect('/admin/utilizadores');
});

module.exports = router;
