// Modelo Categoria: grupos de produtos (por exemplo, Telescópios)
const mongoose = require('mongoose');

const categoriaSchema = new mongoose.Schema({
  nome: { type: String, required: [true, 'O nome é obrigatório'], trim: true, unique: true },
  descricao: { type: String, trim: true, default: '' },
});

// O Mongoose cria a coleção "categorias" (nome do modelo, em minúsculas e no plural)
module.exports = mongoose.model('Categoria', categoriaSchema);
