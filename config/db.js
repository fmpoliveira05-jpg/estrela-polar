// =====================================================================
// Ligação à base de dados MongoDB (com o Mongoose)
// O endereço (MONGODB_URI) está no ficheiro .env, porque tem a palavra-passe.
// =====================================================================
const mongoose = require('mongoose');

async function ligarBD() {
  try {
    await mongoose.connect(process.env.MONGODB_URI);
    console.log('Ligado ao MongoDB');
  } catch (err) {
    console.error('Não foi possível ligar ao MongoDB:', err.message);
    console.error('Confirma o MONGODB_URI no ficheiro .env e o Network Access no Atlas.');
    process.exit(1); // sem base de dados o site não funciona: termina o servidor
  }
}

module.exports = ligarBD;
