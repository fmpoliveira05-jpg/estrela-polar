// =====================================================================
// Middleware: funções que correm ANTES da rota e decidem se o pedido continua.
// =====================================================================

// Só deixa passar quem tem sessão iniciada
function precisaLogin(req, res, next) {
  if (req.session.utilizador) return next();
  req.session.flash = { tipo: 'aviso', texto: 'Inicia sessão para continuar.' };
  req.session.voltarPara = req.originalUrl; // depois do login, volta para aqui
  res.redirect('/login');
}

// Só deixa passar administradores
function precisaAdmin(req, res, next) {
  if (req.session.utilizador && req.session.utilizador.tipo === 'admin') return next();
  res.status(403).render('erro', { titulo: 'Acesso negado', mensagem: 'Esta página é só para administradores.' });
}

module.exports = { precisaLogin, precisaAdmin };
