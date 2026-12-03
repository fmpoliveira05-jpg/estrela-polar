<?php
// =====================================================================
// Administração: painel com os números principais
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$stats = [
    'products'     => db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'lowStock'     => db()->query('SELECT COUNT(*) FROM products WHERE stock <= 3')->fetchColumn(),
    'pending'      => db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'sales'        => db()->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn(),
    'unreadEmails' => db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
];

// Produtos mais vendidos (JOIN + GROUP BY + SUM)
$bestSellers = db()->query(
    "SELECT oi.product_name, SUM(oi.quantity) AS units
     FROM order_items oi JOIN orders o ON o.id = oi.order_id
     WHERE o.status <> 'cancelled'
     GROUP BY oi.product_name
     ORDER BY units DESC
     LIMIT 5"
)->fetchAll();

$pageTitle = 'Administração';
$currentPage = 'admin';
$adminPage = 'dashboard';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <h1>Painel</h1>
    <div class="stats">
      <a class="stat" href="<?= url('admin/products.php') ?>"><strong><?= $stats['products'] ?></strong><span>produtos</span></a>
      <a class="stat <?= $stats['lowStock'] ? 'stat-alert' : '' ?>" href="<?= url('admin/products.php?low_stock=1') ?>"><strong><?= $stats['lowStock'] ?></strong><span>com stock baixo</span></a>
      <a class="stat <?= $stats['pending'] ? 'stat-alert' : '' ?>" href="<?= url('admin/orders.php?status=pending') ?>"><strong><?= $stats['pending'] ?></strong><span>encomendas pendentes</span></a>
      <a class="stat" href="<?= url('admin/orders.php') ?>"><strong><?= money($stats['sales']) ?></strong><span>em vendas</span></a>
      <a class="stat <?= $stats['unreadEmails'] ? 'stat-alert' : '' ?>" href="<?= url('admin/messages.php') ?>"><strong><?= $stats['unreadEmails'] ?></strong><span>mensagens por ler</span></a>
    </div>

    <h2>Mais vendidos</h2>
    <?php if (!$bestSellers): ?>
      <p class="muted">Ainda não há vendas.</p>
    <?php else: ?>
      <ol class="simple-list">
        <?php foreach ($bestSellers as $row): ?>
          <li><?= e($row['product_name']) ?> (<?= $row['units'] ?> unidades)</li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </section>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
