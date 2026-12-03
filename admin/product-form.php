<?php
// =====================================================================
// Administração: criar um produto (sem id) ou editar (product-form.php?id=3)
// O mesmo formulário serve para as duas coisas.
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$productId = query_int('id');
$errors = [];

// Valores iniciais: vazios (novo) ou lidos da base de dados (editar)
$product = ['name' => '', 'category_id' => '', 'brand' => '', 'price' => '', 'stock' => 0,
            'description' => '', 'featured' => 0, 'image' => 'assets/img/no-image.svg'];
if ($productId) {
    $statement = db()->prepare('SELECT * FROM products WHERE id = ?');
    $statement->execute([$productId]);
    $product = $statement->fetch() ?: show_error(404, 'Produto não encontrado', 'Este produto não existe.');
}

if (is_post()) {
    $product['name']        = input('name');
    $product['category_id'] = (int) input('category_id');
    $product['brand']       = input('brand');
    $product['price']       = str_replace(',', '.', input('price')); // aceita 12,50 e 12.50
    $product['stock']       = input('stock');
    $product['description'] = input('description');
    $product['featured']    = isset($_POST['featured']) ? 1 : 0;

    // Validação
    if ($product['name'] === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if (!$product['category_id']) {
        $errors[] = 'Escolhe uma categoria.';
    }
    if (!is_numeric($product['price']) || $product['price'] < 0) {
        $errors[] = 'O preço tem de ser um número igual ou maior do que 0.';
    }
    if (filter_var($product['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors[] = 'O stock tem de ser um número inteiro igual ou maior do que 0.';
    }

    // Imagem (opcional): só é trocada se foi escolhida uma nova
    if (!$errors) {
        try {
            $newImage = upload_image('image');
            if ($newImage) {
                $product['image'] = $newImage;
            }
        } catch (RuntimeException $error) {
            $errors[] = $error->getMessage();
        }
    }

    if (!$errors) {
        $values = [$product['category_id'], $product['name'], $product['description'], $product['brand'],
                   $product['price'], $product['stock'], $product['image'], $product['featured']];
        if ($productId) {
            $statement = db()->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, brand = ?,
                                        price = ?, stock = ?, image = ?, featured = ? WHERE id = ?');
            $statement->execute([...$values, $productId]);
            flash('success', 'Produto atualizado.');
        } else {
            $statement = db()->prepare('INSERT INTO products (category_id, name, description, brand, price, stock, image, featured)
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $statement->execute($values);
            flash('success', 'Produto criado.');
        }
        redirect('admin/products.php');
    }
}

$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$pageTitle = $productId ? 'Editar produto' : 'Novo produto';
$currentPage = 'admin';
$adminPage = 'products';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <!-- enctype="multipart/form-data" é obrigatório para enviar ficheiros -->
  <form method="post" enctype="multipart/form-data" class="form form-wide">
    <h1><?= $pageTitle ?></h1>
    <?= csrf_field() ?>

    <label for="name">Nome</label>
    <input id="name" name="name" value="<?= e($product['name']) ?>" required>

    <div class="side-by-side">
      <div>
        <label for="category_id">Categoria</label>
        <select id="category_id" name="category_id" required>
          <option value="">Escolhe…</option>
          <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>" <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="brand">Marca</label>
        <input id="brand" name="brand" value="<?= e($product['brand']) ?>">
      </div>
      <div>
        <label for="price">Preço (€)</label>
        <input id="price" name="price" value="<?= e((string) $product['price']) ?>" inputmode="decimal" required>
      </div>
      <div>
        <label for="stock">Stock</label>
        <input id="stock" name="stock" type="number" min="0" value="<?= e((string) $product['stock']) ?>" required>
      </div>
    </div>

    <label for="description">Descrição</label>
    <textarea id="description" name="description" rows="5"><?= e($product['description']) ?></textarea>

    <label for="image">Imagem (JPG, PNG, WEBP ou GIF, até 2 MB)</label>
    <input id="image" name="image" type="file" accept="image/*">
    <img id="preview" src="<?= url($product['image']) ?>" alt="" class="preview">

    <label class="option"><input type="checkbox" name="featured" <?= $product['featured'] ? 'checked' : '' ?>> Mostrar na página inicial (destaque)</label>

    <div class="actions">
      <a href="<?= url('admin/products.php') ?>" class="button button-outline">Cancelar</a>
      <button class="button">Guardar</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
