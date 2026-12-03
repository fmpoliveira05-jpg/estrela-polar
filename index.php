<?php
// =====================================================================
// Página inicial: produtos em destaque, novidades e categorias
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

// Consulta base dos cartões de produto (com o nome da categoria)
const PRODUCT_CARD_SQL = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id';

$featured   = db()->query(PRODUCT_CARD_SQL . ' WHERE p.featured = 1 ORDER BY p.name LIMIT 4')->fetchAll();
$newest     = db()->query(PRODUCT_CARD_SQL . ' ORDER BY p.created_at DESC, p.id DESC LIMIT 4')->fetchAll();
$categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$pageTitle = 'Início';
$currentPage = 'home';
require __DIR__ . '/templates/header.php';
?>

<section class="hero">
  <div>
    <h1>O universo começa no teu quintal</h1>
    <p>Telescópios, binóculos e acessórios escolhidos por quem passa as noites a olhar para o céu.</p>
    <a href="<?= url('products.php') ?>" class="button button-large">Ver produtos</a>
  </div>
</section>

<section>
  <h2>Categorias</h2>
  <div class="category-grid">
    <?php foreach ($categories as $category): ?>
      <a class="category-card" href="<?= url('products.php?category=' . $category['id']) ?>">
        <strong><?= e($category['name']) ?></strong>
        <span><?= e($category['description']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>Em destaque</h2>
  <div class="product-grid">
    <?php foreach ($featured as $product) require __DIR__ . '/templates/product-card.php'; ?>
  </div>
</section>

<section>
  <h2>Novidades</h2>
  <div class="product-grid">
    <?php foreach ($newest as $product) require __DIR__ . '/templates/product-card.php'; ?>
  </div>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
