// Modelo Mensagem: mensagens enviadas pelo formulário de contactos
const mongoose = require('mongoose');

const mensagemSchema = new mongoose.Schema(
  {
    nome: { type: String, required: [true, 'O nome é obrigatório'], trim: true },
    email: { type: String, required: [true, 'O email é obrigatório'], trim: true, lowercase: true },
    assunto: { type: String, trim: true, default: '' },
    texto: { type: String, required: [true, 'Escreve a mensagem'], trim: true },
    lida: { type: Boolean, default: false },
  },
  { timestamps: true }
);

module.exports = mongoose.model('Mensagem', mensagemSchema, 'mensagens');
