// =====================================================================
// Povoa a base de dados com dados de exemplo:  npm run seed
// ATENÇÃO: apaga os dados que existirem nas coleções e volta a criá-los.
// Para o teu tema, muda as listas CATEGORIAS e PRODUTOS.
// =====================================================================
require('dotenv').config({ quiet: true });
const mongoose = require('mongoose');
const Categoria = require('./models/Categoria');
const Produto = require('./models/Produto');
const Utilizador = require('./models/Utilizador');
const Encomenda = require('./models/Encomenda');
const Mensagem = require('./models/Mensagem');

const CATEGORIAS = [
  { nome: 'Telescópios', descricao: 'Para ver a Lua, os planetas e as galáxias.' },
  { nome: 'Binóculos', descricao: 'Leves e fáceis: o primeiro passo na astronomia.' },
  { nome: 'Acessórios', descricao: 'Oculares, filtros, montagens e mais.' },
  { nome: 'Livros e mapas', descricao: 'Para saber o que procurar no céu.' },
];

// categoria: o nome da categoria (o script troca-o pelo _id)
const PRODUTOS = [
  { nome: 'Telescópio refrator 70 mm', categoria: 'Telescópios', marca: 'Orion Lusa', preco: 149.9, stock: 8, destaque: true, imagem: 'refrator-70',
    descricao: 'O telescópio ideal para começar: monta-se em 10 minutos e mostra as crateras da Lua e os anéis de Saturno. Inclui tripé e duas oculares.' },
  { nome: 'Telescópio Dobson 200 mm', categoria: 'Telescópios', marca: 'Skyport', preco: 489, stock: 3, destaque: true, imagem: 'dobson-200',
    descricao: 'Muita abertura por pouco dinheiro. Com 200 mm de espelho, vês nebulosas e galáxias. Base giratória simples de usar.' },
  { nome: 'Telescópio refletor 130 mm', categoria: 'Telescópios', marca: 'Orion Lusa', preco: 279, stock: 5, imagem: 'reflector-130',
    descricao: 'Refletor newtoniano com montagem equatorial. Um bom equilíbrio entre preço, tamanho e o que se consegue ver.' },
  { nome: 'Binóculos 10x50', categoria: 'Binóculos', marca: 'Celeste', preco: 79.9, stock: 15, destaque: true, imagem: 'binoculos-10x50',
    descricao: 'Os binóculos mais recomendados para astronomia: aumento de 10 vezes e lentes de 50 mm. Perfeitos para a Via Láctea.' },
  { nome: 'Binóculos gigantes 15x70', categoria: 'Binóculos', marca: 'Celeste', preco: 129, stock: 2, imagem: 'binoculos-15x70',
    descricao: 'Mais aumento e mais luz. Para usar com tripé (adaptador incluído). Mostram as luas de Júpiter.' },
  { nome: 'Ocular Plössl 25 mm', categoria: 'Acessórios', marca: 'Skyport', preco: 34.5, stock: 20, imagem: 'ocular-plossl',
    descricao: 'Ocular de 1,25 polegadas com campo largo. Compatível com quase todos os telescópios.' },
  { nome: 'Filtro lunar', categoria: 'Acessórios', marca: 'Celeste', preco: 14.9, stock: 0, imagem: 'filtro-lunar',
    descricao: 'Reduz o brilho da Lua cheia e mostra mais pormenores. Enrosca na ocular.' },
  { nome: 'Montagem equatorial EQ3', categoria: 'Acessórios', marca: 'Skyport', preco: 219, stock: 4, imagem: 'montagem-eq',
    descricao: 'Montagem que acompanha o movimento das estrelas. Tripé de alumínio e contrapeso incluídos.' },
  { nome: 'Lanterna de luz vermelha', categoria: 'Acessórios', marca: 'Noite Escura', preco: 9.9, stock: 30, imagem: 'lanterna-vermelha',
    descricao: 'A luz vermelha não estraga a adaptação dos olhos ao escuro. Indispensável para ler mapas à noite.' },
  { nome: 'Planisfério celeste', categoria: 'Livros e mapas', marca: 'Estrela Polar', preco: 12.5, stock: 25, destaque: true, imagem: 'planisferio',
    descricao: 'Roda o disco para a data e a hora e vês as constelações que estão no céu. Feito para a latitude de Portugal.' },
  { nome: 'Guia do céu para principiantes', categoria: 'Livros e mapas', marca: 'Edições Órbita', preco: 18.9, stock: 12, imagem: 'guia-ceu',
    descricao: 'Livro em português com mapas de cada estação e dicas para encontrar planetas, enxames e nebulosas.' },
  { nome: 'Mochila para telescópio', categoria: 'Acessórios', marca: 'Noite Escura', preco: 59, stock: 6, imagem: 'mochila-telescopio',
    descricao: 'Mochila almofadada para telescópios até 80 cm e acessórios. Leva tudo para um sítio sem poluição luminosa.' },
  { nome: 'Câmara planetária USB', categoria: 'Acessórios', marca: 'Skyport', preco: 169, stock: 1, imagem: 'camara-planetaria',
    descricao: 'Liga ao portátil e grava vídeos da Lua e dos planetas. Encaixa no lugar da ocular.' },
];

async function povoar() {
  await mongoose.connect(process.env.MONGODB_URI);
  console.log('Ligado ao MongoDB. A apagar os dados antigos…');
  await Promise.all([Categoria.deleteMany(), Produto.deleteMany(), Utilizador.deleteMany(), Encomenda.deleteMany(), Mensagem.deleteMany()]);

  const categorias = await Categoria.insertMany(CATEGORIAS);
  const idCategoria = Object.fromEntries(categorias.map(c => [c.nome, c._id]));

  const produtos = await Produto.insertMany(PRODUTOS.map(p => ({ ...p, categoria: idCategoria[p.categoria], imagem: `/img/produtos/${p.imagem}.svg` })));

  // create() (e não insertMany) para correr o pre('save') que faz o hash da palavra-passe
  await Utilizador.create({ nome: 'Administrador', email: 'admin@estrelapolar.pt', password: 'admin123', tipo: 'admin' });
  const ana = await Utilizador.create({ nome: 'Ana Silva', email: 'ana@exemplo.pt', password: 'cliente123', morada: 'Rua do Sol, 10, 4580-000 Paredes', telefone: '912345678' });

  const p1 = produtos[3], p2 = produtos[9];
  await Encomenda.create({ cliente: ana._id, morada: ana.morada, estado: 'Enviada', pagamento: 'MB WAY',
    itens: [{ produto: p1._id, nome: p1.nome, preco: p1.preco, quantidade: 1 }, { produto: p2._id, nome: p2.nome, preco: p2.preco, quantidade: 2 }],
    total: p1.preco + p2.preco * 2 });

  await Mensagem.create({ nome: 'Rui Costa', email: 'rui@exemplo.pt', assunto: 'Primeiro telescópio', texto: 'Olá! Que telescópio me aconselham para ver Saturno? O orçamento é de 200 euros.' });

  console.log(`Criados: ${categorias.length} categorias, ${produtos.length} produtos, 2 utilizadores, 1 encomenda e 1 mensagem.`);
  console.log('Administrador: admin@estrelapolar.pt / admin123');
  console.log('Cliente:       ana@exemplo.pt / cliente123');
  await mongoose.disconnect();
}

povoar().catch(err => { console.error('Erro:', err.message); process.exit(1); });
