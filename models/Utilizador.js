// =====================================================================
// Modelo Utilizador: clientes e administradores.
// A palavra-passe NUNCA se guarda como foi escrita: guarda-se o hash (bcrypt).
// =====================================================================
const mongoose = require('mongoose');
const bcrypt = require('bcryptjs');

const utilizadorSchema = new mongoose.Schema(
  {
    nome: { type: String, required: [true, 'O nome é obrigatório'], trim: true },
    email: { type: String, required: [true, 'O email é obrigatório'], unique: true, lowercase: true, trim: true },
    password: { type: String, required: true }, // hash da palavra-passe
    tipo: { type: String, enum: ['cliente', 'admin'], default: 'cliente' },
    morada: { type: String, trim: true, default: '' },
    telefone: { type: String, trim: true, default: '' },
  },
  { timestamps: true }
);

// Antes de guardar, se a palavra-passe mudou, troca-a pelo hash
utilizadorSchema.pre('save', async function () {
  if (!this.isModified('password')) return;
  this.password = await bcrypt.hash(this.password, 10);
});

// Compara a palavra-passe escrita no login com o hash guardado
utilizadorSchema.methods.verificarPassword = function (passwordEscrita) {
  return bcrypt.compare(passwordEscrita, this.password);
};

module.exports = mongoose.model('Utilizador', utilizadorSchema);
