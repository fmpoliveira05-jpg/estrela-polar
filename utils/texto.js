// Escapa os caracteres especiais das expressões regulares (. * + ? ( ) [ ] …)
// para a pesquisa procurar o texto tal como foi escrito.
const escaparRegex = texto => texto.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

module.exports = { escaparRegex };
