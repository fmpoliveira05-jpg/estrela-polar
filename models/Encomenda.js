// =====================================================================
// Modelo Encomenda. Os itens guardam uma cópia do nome e do preço:
// se o preço do produto mudar amanhã, a encomenda de hoje não muda.
// =====================================================================
const mongoose = require('mongoose');

const ESTADOS = ['Pendente', 'Paga', 'Enviada', 'Entregue', 'Cancelada'];

const itemSchema = new mongoose.Schema(
  {
    produto: { type: mongoose.Schema.Types.ObjectId, ref: 'Produto' },
    nome: String,
    preco: Number,
    quantidade: { type: Number, min: 1 },
  },
  { _id: false }
);

const encomendaSchema = new mongoose.Schema(
  {
    cliente: { type: mongoose.Schema.Types.ObjectId, ref: 'Utilizador', required: true },
    itens: { type: [itemSchema], validate: [v => v.length > 0, 'A encomenda não tem produtos'] },
    total: { type: Number, required: true },
    morada: { type: String, required: [true, 'A morada é obrigatória'], trim: true },
    pagamento: { type: String, enum: ['MB WAY', 'Multibanco', 'Cobrança'], default: 'MB WAY' },
    estado: { type: String, enum: ESTADOS, default: 'Pendente' },
  },
  { timestamps: true }
);

const Encomenda = mongoose.model('Encomenda', encomendaSchema);
Encomenda.ESTADOS = ESTADOS;
module.exports = Encomenda;
