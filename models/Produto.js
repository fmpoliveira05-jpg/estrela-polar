// =====================================================================
// Modelo Produto: o "molde" de cada produto guardado na coleção "produtos".
// Para adaptar ao teu tema, muda ou acrescenta campos aqui
// (ex.: perfumes -> volumeMl, familiaOlfativa; informática -> processador, ram).
// =====================================================================
const mongoose = require('mongoose');

const produtoSchema = new mongoose.Schema(
  {
    nome: { type: String, required: [true, 'O nome é obrigatório'], trim: true },
    descricao: { type: String, trim: true, default: '' },
    preco: { type: Number, required: [true, 'O preço é obrigatório'], min: [0, 'O preço não pode ser negativo'] },
    stock: { type: Number, default: 0, min: [0, 'O stock não pode ser negativo'] },
    marca: { type: String, trim: true, default: '' },
    imagem: { type: String, default: '/img/sem-imagem.svg' }, // caminho da imagem (em /public)
    destaque: { type: Boolean, default: false }, // aparece na página inicial?
    // referência a uma categoria (é como uma chave estrangeira no SQL)
    categoria: { type: mongoose.Schema.Types.ObjectId, ref: 'Categoria', required: [true, 'Escolhe uma categoria'] },
  },
  { timestamps: true } // cria sozinho os campos createdAt e updatedAt
);

module.exports = mongoose.model('Produto', produtoSchema);
