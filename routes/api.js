// =====================================================================
// API (responde em JSON, não em HTML). Usada pelo JavaScript do browser (fetch).
// Experimenta no browser: http://localhost:3000/api/produtos?q=tele
// =====================================================================
const express = require('express');
const Produto = require('../models/Produto');
const { escaparRegex } = require('../utils/texto');

const router = express.Router();

// Sugestões da pesquisa: até 5 produtos cujo nome contém o texto
router.get('/produtos', async (req, res) => {
  const q = (req.query.q || '').trim();
  if (q.length < 2) return res.json([]);
  const produtos = await Produto.find({ nome: { $regex: escaparRegex(q), $options: 'i' } }).select('nome preco imagem').limit(5);
  res.json(produtos);
});

module.exports = router;
