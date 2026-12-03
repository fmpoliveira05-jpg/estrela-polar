<?php
// =====================================================================
// Página de um produto: product.php?id=3
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$statement = db()->prepare(
    'SELECT p.*, c.name AS category_name
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.id = ?'
);
$statement->execute([query_int('id')]);
$product = $statement->fetch();

if (!$product) {
    show_error(404, 'Produto não encontrado', 'Este produto não existe.');
}

// Produtos da mesma categoria (sem o próprio)
$statement = db()->prepare(
    'SELECT p.*, c.name AS category_name
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.category_id = ? AND p.id <> ?
     LIMIT 4'
);
$statement->execute([$product['category_id'], $product['id']]);
$related = $statement->fetchAll();

$pageTitle = $product['name'];
$currentPage = 'products';
require __DIR__ . '/templates/header.php';
?>

<p class="breadcrumbs">
  <a href="<?= url('products.php') ?>">Produtos</a> ›
  <a href="<?= url('products.php?category=' . $product['category_id']) ?>"><?= e($product['category_name']) ?></a> ›
  <?= e($product['name']) ?>
</p>

<article class="product-detail">
  <img src="<?= url($product['image']) ?>" alt="<?= e($product['name']) ?>" class="product-image">
  <div>
    <small class="category-label"><?= e($product['category_name']) ?> | <?= e($product['brand']) ?></small>
    <h1><?= e($product['name']) ?></h1>
    <p class="price price-large"><?= money($product['price']) ?></p>

    <?php if ($product['stock'] == 0): ?>
      <p class="stock stock-out">Esgotado</p>
    <?php elseif ($product['stock'] <= 3): ?>
      <p class="stock stock-low">Últimas <?= $product['stock'] ?> unidades</p>
    <?php else: ?>
      <p class="stock">Em stock</p>
    <?php endif; ?>

    <p><?= nl2br(e($product['description'])) ?></p>

    <?php if ($product['stock'] > 0): ?>
      <form action="<?= url('cart.php') ?>" method="post" class="buy">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <label for="quantity">Quantidade</label>
        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
        <button class="button button-large">Adicionar ao carrinho</button>
      </form>
    <?php endif; ?>
  </div>
</article>

<?php if ($related): ?>
  <h2>Da mesma categoria</h2>
  <div class="product-grid">
    <?php foreach ($related as $product) require __DIR__ . '/templates/product-card.php'; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
