# Adaptar a Estrela Polar ao vosso tema

Este guia transforma a loja de astronomia na **vossa** loja (informática, perfumes, jogos, roupa…). Façam pela ordem e **façam um commit no GitHub Desktop no fim de cada passo** (ex.: "Muda as cores para o tema de perfumes").

> Dica: usem `Ctrl + Shift + F` no VS Code para procurar um texto em todos os ficheiros (ex.: "Estrela Polar").

## Passo 0: copiar o projeto

1. Copiem a pasta `estrela-polar` para `C:\xampp\htdocs\` e mudem-lhe o nome (ex.: `loja-perfumes`, sem espaços nem acentos).
2. Em `config/config.php`, mudem `BASE_URL` para `'/loja-perfumes'` e `DB_NAME` para `'loja_perfumes'`.
3. Em `database/estrela_polar.sql` (mudem também o nome do ficheiro), troquem `estrela_polar` pelo nome da vossa base de dados nas 3 linhas do início (`DROP DATABASE`, `CREATE DATABASE` e `USE`).
4. Ponham o projeto no GitHub (Cheat Sheet de Git, passos 5 a 9 ou alternativa A).

## Passo 1: nome e textos

| Onde | O que mudar |
|---|---|
| `templates/header.php` | O nome da loja, o texto da pesquisa (placeholder) e o título (`<title>`) |
| `templates/footer.php` | Textos do rodapé e os vossos nomes |
| `index.php` | O texto grande da página inicial (o "herói") |
| `about.php` e `contact.php` | A história e os contactos da vossa loja |

## Passo 2: cores, letra e logótipo

Em `assets/css/style.css`, mudem **só** as variáveis no início (`:root`):

```css
:root {
  --color-primary: #8e2d5a;       /* ex.: perfumes: bordeaux */
  --color-primary-dark: #5c1a3a;
  --color-accent: #d4a24c;        /* ex.: dourado */
  --color-background: #fbf7f4;
}
```

- O fundo do "herói" (`.hero`) e do rodapé (`.site-footer`) têm tons de "céu noturno": mudem o `background`.
- Troquem `assets/img/logo.svg` pelo vosso logótipo (mesmo nome, ou mudem o nome no `header.php`).
- Cores que combinam: [coolors.co](https://coolors.co). Imagens livres: [unsplash.com](https://unsplash.com), [pexels.com](https://www.pexels.com).

## Passo 3: os campos dos produtos

Cada loja tem campos diferentes. Exemplos:

| Tema | Colunas a acrescentar à tabela `products` |
|---|---|
| Informática | `processor VARCHAR(100)`, `ram_gb INT`, `storage_gb INT`, `warranty_years INT` |
| Perfumes | `volume_ml INT`, `gender ENUM('Homem','Mulher','Unissexo')`, `fragrance_family VARCHAR(50)` |
| Jogos | `platform VARCHAR(30)`, `min_age INT` (PEGI), `genre VARCHAR(50)` |

Para acrescentar uma coluna (ex.: `volume_ml` nos perfumes), mexe em **4 sítios**:

1. **Base de dados** `database/...sql`: na tabela `products`, acrescenta `volume_ml INT NULL,` e o valor em cada `INSERT`. Volta a importar no phpMyAdmin.
2. **Formulário do backoffice** `admin/product-form.php`:
   - em `$product = [...]` acrescenta `'volume_ml' => ''`;
   - no `if (is_post())` lê o campo: `$product['volume_ml'] = input('volume_ml');` e valida-o;
   - acrescenta a coluna ao `INSERT` e ao `UPDATE` (e o valor ao `$values`, pela mesma ordem);
   - copia o bloco do stock no HTML e adapta:
   ```php
   <label for="volume_ml">Volume (ml)</label>
   <input id="volume_ml" name="volume_ml" type="number" min="0" value="<?= e((string) $product['volume_ml']) ?>">
   ```
3. **Página do produto** `product.php`:
   ```php
   <?php if ($product['volume_ml']): ?><p>Volume: <?= $product['volume_ml'] ?> ml</p><?php endif; ?>
   ```
4. **Filtrar** por um campo novo (ex.: género) em `products.php`: acrescenta `if ($gender) { $conditions[] = 'p.gender = ?'; $params[] = $gender; }` e um `<select name="gender">` no formulário de filtros.

## Passo 4: categorias, produtos e imagens de exemplo

1. No ficheiro `.sql`, mudem os `INSERT INTO categories` e `INSERT INTO products` (10 a 15 produtos chegam).
2. Ponham as imagens em `assets/img/products/` e mudem a coluna `image` de cada produto (ex.: `assets/img/products/perfume-1.jpg`).
3. Voltem a importar o ficheiro no phpMyAdmin (apaga e volta a criar tudo).

## Passo 5: o que tirar ou acrescentar

- **Tirar** uma página: apaga o ficheiro `.php` e a ligação no menu (`templates/header.php`).
- **Acrescentar** uma página simples: copia `about.php` e acrescenta a ligação no menu.
- **Acrescentar** um CRUD no backoffice: copia `admin/categories.php` (o mais simples) ou `admin/products.php` + `admin/product-form.php`.
- **Ideias para se distinguirem** (escolham 1 ou 2):
  - Lista de desejos (favoritos) do cliente.
  - Avaliações dos produtos (estrelas e comentário), com uma tabela `reviews`.
  - Cupões de desconto no checkout.
  - Gráfico das vendas no painel ([Chart.js](https://www.chartjs.org)).
  - Recuperar a palavra-passe por email.

## Problemas frequentes

| Erro | Solução |
|---|---|
| `Falta o ficheiro config/config.php` | Copiar o `config.example.php` para `config.php` |
| `Não foi possível ligar à base de dados` | Ligar o MySQL no XAMPP; confirmar o `DB_NAME` no `config.php`; importar o `.sql` |
| `Not Found` ou página sem CSS | O `BASE_URL` no `config.php` tem de ser igual ao nome da pasta em `htdocs` |
| O MySQL não arranca no XAMPP | A porta 3306 está ocupada (outro MySQL instalado): fechar o outro programa |
| O Apache não arranca no XAMPP | A porta 80 está ocupada (Skype, IIS…): fechar o outro programa |
| Mudei o CSS e não aparece | `Ctrl + F5` no browser (limpa a cache) |
| `Undefined array key "..."` | O nome do campo no formulário (`name="..."`) é diferente do usado no PHP |
| `Pedido inválido. Volta atrás e atualiza a página.` | Falta o `<?= csrf_field() ?>` dentro do `<form method="post">` |
| `SQLSTATE[23000]` | Violação de uma regra da tabela: valor repetido num campo `UNIQUE` ou chave estrangeira |
