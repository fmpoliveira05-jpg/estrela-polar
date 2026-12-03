<?php
// =====================================================================
// Detalhe de uma encomenda: order.php?id=1
// O cliente só vê as suas encomendas; o administrador vê todas.
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();

$statement = db()->prepare(
    'SELECT o.*, u.name AS customer_name, u.email AS customer_email
     FROM orders o JOIN users u ON u.id = o.user_id
     WHERE o.id = ?'
);
$statement->execute([query_int('id')]);
$order = $statement->fetch();

if (!$order || ($order['user_id'] != $user['id'] && !is_admin())) {
    show_error(404, 'Encomenda não encontrada', 'Esta encomenda não existe ou não é tua.');
}

$statement = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
$statement->execute([$order['id']]);
$items = $statement->fetchAll();

$pageTitle = 'Encomenda n.º ' . $order['id'];
$currentPage = 'account';
require __DIR__ . '/templates/header.php';
?>

<p class="breadcrumbs"><a href="<?= url(is_admin() ? 'admin/orders.php' : 'account.php') ?>">« Voltar</a></p>
<div class="title-actions">
  <h1>Encomenda n.º <?= $order['id'] ?></h1>
  <?= status_badge($order['status']) ?>
</div>

<div class="two-columns">
  <div class="table-wrapper">
    <table class="table">
      <thead><tr><th>Produto</th><th>Preço</th><th>Qtd.</th><th>Subtotal</th></tr></thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td>
              <?php if ($item['product_id']): ?>
                <a href="<?= url('product.php?id=' . $item['product_id']) ?>"><?= e($item['product_name']) ?></a>
              <?php else: ?>
                <?= e($item['product_name']) ?>
              <?php endif; ?>
            </td>
            <td><?= money($item['unit_price']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= money($item['unit_price'] * $item['quantity']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot><tr><th colspan="3">Total</th><th><?= money($order['total']) ?></th></tr></tfoot>
    </table>
  </div>

  <aside class="summary">
    <h2>Entrega</h2>
    <p><strong><?= e($order['customer_name']) ?></strong><br><?= e($order['customer_email']) ?></p>
    <p><?= nl2br(e($order['address'])) ?></p>
    <p>Pagamento: <?= e($order['payment_method']) ?><br>Data: <?= format_date($order['created_at']) ?></p>
  </aside>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
