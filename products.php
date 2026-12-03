<?php
// =====================================================================
// Catálogo com pesquisa, filtro por categoria, ordenação e páginas
// Exemplo: products.php?q=celeste&category=2&sort=price-asc&page=2
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

const PER_PAGE = 8;

$search     = trim($_GET['q'] ?? '');
$categoryId = query_int('category');
$sort       = $_GET['sort'] ?? 'newest';
$page       = max(query_int('page', 1), 1);

// Ordenações possíveis. Só se usa o que está nesta lista (nunca o texto do endereço diretamente no SQL)
$sortOptions = [
    'newest'     => ['label' => 'Mais recentes',   'sql' => 'p.created_at DESC, p.id DESC'],
    'price-asc'  => ['label' => 'Preço: mais baixo', 'sql' => 'p.price ASC'],
    'price-desc' => ['label' => 'Preço: mais alto',  'sql' => 'p.price DESC'],
    'name'       => ['label' => 'Nome (A-Z)',      'sql' => 'p.name ASC'],
];
if (!isset($sortOptions[$sort])) {
    $sort = 'newest';
}

// Monta o WHERE aos poucos, só com os filtros que o utilizador escolheu
$conditions = [];
$params = [];
if ($search !== '') {
    $conditions[] = '(p.name LIKE ? OR p.brand LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($categoryId) {
    $conditions[] = 'p.category_id = ?';
    $params[] = $categoryId;
}
$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

// Total de produtos (para saber quantas páginas há)
$countStatement = db()->prepare("SELECT COUNT(*) FROM products p $where");
$countStatement->execute($params);
$total = (int) $countStatement->fetchColumn();
$pages = max((int) ceil($total / PER_PAGE), 1);
$offset = ($page - 1) * PER_PAGE;

// Produtos desta página
$statement = db()->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p JOIN categories c ON c.id = p.category_id
     $where
     ORDER BY {$sortOptions[$sort]['sql']}
     LIMIT " . PER_PAGE . " OFFSET $offset"
);
$statement->execute($params);
$products = $statement->fetchAll();

$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

/**
 * Endereço de uma página, mantendo a pesquisa, a categoria e a ordenação.
 */
function page_url(int $pageNumber): string
{
    $query = array_merge($_GET, ['page' => $pageNumber]);
    return url('products.php?' . http_build_query($query));
}

$pageTitle = 'Produtos';
$currentPage = 'products';
require __DIR__ . '/templates/header.php';
?>

<h1>Produtos</h1>

<form class="filters" method="get">
  <input type="search" name="q" value="<?= e($search) ?>" placeholder="Nome ou marca">
  <select name="category" class="auto-submit">
    <option value="">Todas as categorias</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= $category['id'] ?>" <?= $category['id'] == $categoryId ? 'selected' : '' ?>><?= e($category['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="sort" class="auto-submit">
    <?php foreach ($sortOptions as $value => $option): ?>
      <option value="<?= $value ?>" <?= $value === $sort ? 'selected' : '' ?>><?= $option['label'] ?></option>
    <?php endforeach; ?>
  </select>
  <button class="button">Filtrar</button>
  <span class="muted"><?= $total ?> produto(s)</span>
</form>

<?php if (!$products): ?>
  <div class="empty">
    <p>Não encontrámos produtos com estes filtros.</p>
    <a href="<?= url('products.php') ?>" class="button button-outline">Ver todos</a>
  </div>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $product) require __DIR__ . '/templates/product-card.php'; ?>
  </div>

  <?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Páginas">
      <?php for ($number = 1; $number <= $pages; $number++): ?>
        <a href="<?= e(page_url($number)) ?>" class="<?= $number === $page ? 'active' : '' ?>"><?= $number ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
