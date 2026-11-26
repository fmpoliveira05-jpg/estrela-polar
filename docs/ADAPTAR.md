# Adaptar a Estrela Polar ao vosso tema

Este guia transforma a loja de astronomia na **vossa** loja (informática, perfumes, jogos, roupa…). Façam pela ordem e **façam um commit no fim de cada passo** (ex.: `git commit -m "Muda as cores para o tema de perfumes"`).

> Dica: usem `Ctrl + Shift + F` no VS Code para procurar um texto em todos os ficheiros (ex.: "Estrela Polar").

## Passo 0: copiar o projeto para o vosso repositório

1. Um do par cria o repositório privado no GitHub (ex.: `pap-loja-perfumes`), **vazio**.
2. Copia a pasta `estrela-polar` (sem a pasta `node_modules`) para a pasta do vosso projeto e muda-lhe o nome.
3. No terminal, dentro da pasta:
   ```
   git init
   git add .
   git commit -m "Projeto inicial a partir da demonstração"
   git remote add origin https://github.com/<utilizador>/pap-loja-perfumes.git
   git push -u origin main
   ```
4. O colega faz `git clone`, `npm install` e cria o seu `.env`.

## Passo 1: nome e textos

| Onde | O que mudar |
|---|---|
| `package.json` | `name` e `description` |
| `views/partials/cabecalho.ejs` | O nome da loja, o texto da pesquisa (placeholder) e o título (`<title>`) |
| `views/partials/rodape.ejs` | Textos do rodapé e os vossos nomes |
| `views/loja/index.ejs` | O texto grande da página inicial (o "herói") |
| `views/loja/sobre.ejs` e `contactos.ejs` | A história e os contactos da vossa loja |
| `.env` | O nome da base de dados no fim do `MONGODB_URI` (ex.: `/loja-perfumes`) |

## Passo 2: cores, letra e logótipo

Em `public/css/style.css`, mudem **só** as variáveis no início (`:root`):

```css
:root {
  --cor-principal: #8e2d5a;       /* ex.: perfumes: bordeaux */
  --cor-principal-escura: #5c1a3a;
  --cor-destaque: #d4a24c;        /* ex.: dourado */
  --cor-fundo: #fbf7f4;
}
```

- O fundo do "herói" (`.heroi`) e as imagens têm tons de "céu noturno": mudem o `background` do `.heroi` e do `.rodape`.
- Troquem `public/img/logo.svg` pelo vosso logótipo (mesmo nome, ou mudem o nome no `cabecalho.ejs`).
- Cores que combinam: [coolors.co](https://coolors.co). Ícones e imagens livres: [unsplash.com](https://unsplash.com), [pexels.com](https://www.pexels.com).

## Passo 3: os campos dos produtos

Cada loja tem campos diferentes. Exemplos:

| Tema | Campos a acrescentar |
|---|---|
| Informática | `processador`, `ram` (GB), `armazenamento` (GB), `garantia` (anos) |
| Perfumes | `volumeMl`, `genero` (Homem/Mulher/Unissexo), `familiaOlfativa` |
| Jogos | `plataforma` (PC/PS5/Switch…), `idadeMinima` (PEGI), `genero` |

Para acrescentar um campo (ex.: `volumeMl` nos perfumes), mexe em **4 sítios**:

1. **Modelo** `models/Produto.js`:
   ```js
   volumeMl: { type: Number, min: 0 },
   ```
2. **Formulário do backoffice** `views/admin/produto-form.ejs` (copia o bloco do stock e adapta):
   ```html
   <label for="volumeMl">Volume (ml)</label>
   <input id="volumeMl" name="volumeMl" type="number" min="0" value="<%= produto.volumeMl ?? '' %>">
   ```
   O `name` do input tem de ser **igual** ao nome do campo no modelo: assim a rota guarda-o sozinha.
3. **Página do produto** `views/loja/produto.ejs`:
   ```html
   <% if (produto.volumeMl) { %><p>Volume: <%= produto.volumeMl %> ml</p><% } %>
   ```
4. **Dados de exemplo** `seed.js`: acrescenta `volumeMl: 100` aos produtos.

Para **filtrar** por um campo novo (ex.: género), vejam a rota `GET /produtos` em `routes/loja.js`: acrescentem `if (genero) filtro.genero = genero;` e um `<select name="genero">` no formulário de filtros de `views/loja/produtos.ejs`.

## Passo 4: categorias, produtos e imagens de exemplo

1. Em `seed.js`, mudem as listas `CATEGORIAS` e `PRODUTOS` (10 a 15 produtos chegam).
2. Ponham as imagens em `public/img/produtos/` e mudem o campo `imagem` de cada produto (o seed acrescenta `/img/produtos/` e `.svg`: mudem para `.jpg` se for o caso).
3. Corram `npm run seed` (apaga e volta a criar os dados).

## Passo 5: o que tirar ou acrescentar

- **Tirar** uma página: apaga a rota (em `routes/`), a página (em `views/`) e a ligação no menu (`cabecalho.ejs`).
- **Acrescentar** uma página simples: copia a rota `/sobre` de `routes/loja.js` e a página `views/loja/sobre.ejs`.
- **Ideias para se distinguirem** (escolham 1 ou 2):
  - Lista de desejos (favoritos) do cliente.
  - Avaliações dos produtos (estrelas e comentário), com um modelo `Avaliacao`.
  - Cupões de desconto no checkout.
  - Gráfico das vendas no painel (Chart.js).
  - Enviar um email ao cliente quando a encomenda muda de estado (Nodemailer).
  - Publicar o site na internet (Render ou Railway, com o MongoDB Atlas).

## Problemas frequentes

| Erro | Solução |
|---|---|
| `Cannot find module 'express'` | `npm install` |
| `Não foi possível ligar ao MongoDB` | Confirmar o `MONGODB_URI` no `.env` e o Network Access no Atlas |
| `EADDRINUSE :::3000` | Já há um servidor a correr: `Ctrl + C` no outro terminal |
| Mudei o CSS e não aparece | `Ctrl + F5` no browser (limpa a cache) |
| `Cast to ObjectId failed` | O endereço tem um id inválido (ex.: `/produtos/abc`) |
| A página dá `x is not defined` | A variável não foi enviada no `res.render(...)` da rota |
