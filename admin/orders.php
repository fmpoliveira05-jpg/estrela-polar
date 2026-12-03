<?php
// =====================================================================
// Administração: encomendas (filtrar por estado e mudar o estado)
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    $orderId = (int) input('order_id');
    $newStatus = input('status');

    $statement = db()->prepare('SELECT status FROM orders WHERE id = ?');
    $statement->execute([$orderId]);
    $oldStatus = $statement->fetchColumn();

    if ($oldStatus !== false && array_key_exists($newStatus, ORDER_STATUSES) && $newStatus !== $oldStatus) {
        // Cancelar devolve o stock; "descancelar" volta a tirá-lo.
        // Transação: o estado e o stock mudam juntos (ou nenhum muda).
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $orderId]);
        if ($newStatus === 'cancelled' || $oldStatus === 'cancelled') {
            $sign = $newStatus === 'cancelled' ? '+' : '-';
            $pdo->prepare(
                "UPDATE products p JOIN order_items oi ON oi.product_id = p.id
                 SET p.stock = p.stock $sign oi.quantity
                 WHERE oi.order_id = ?"
            )->execute([$orderId]);
        }
        $pdo->commit();
        flash('success', 'Estado da encomenda atualizado.');
    }
    redirect('admin/orders.php?' . http_build_query($_GET));
}

$statusFilter = $_GET['status'] ?? '';
$params = [];
$where = '';
if (array_key_exists($statusFilter, ORDER_STATUSES)) {
    $where = 'WHERE o.status = ?';
    $params[] = $statusFilter;
}

$statement = db()->prepare(
    "SELECT o.*, u.name AS customer_name
     FROM orders o JOIN users u ON u.id = o.user_id
     $where
     ORDER BY o.created_at DESC, o.id DESC"
);
$statement->execute($params);
$orders = $statement->fetchAll();

$pageTitle = 'Encomendas';
$currentPage = 'admin';
$adminPage = 'orders';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <h1>Encomendas</h1>

    <form class="filters" method="get">
      <select name="status" class="auto-submit">
        <option value="">Todos os estados</option>
        <?php foreach (ORDER_STATUSES as $value => $label): ?>
          <option value="<?= $value ?>" <?= $value === $statusFilter ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if (!$orders): ?>
      <p class="muted">Não há encomendas.</p>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr><th>N.º</th><th>Data</th><th>Cliente</th><th>Total</th><th>Estado</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?= $order['id'] ?></td>
                <td><?= format_date($order['created_at']) ?></td>
                <td><?= e($order['customer_name']) ?></td>
                <td><?= money($order['total']) ?></td>
                <td>
                  <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <select name="status" class="auto-submit">
                      <?php foreach (ORDER_STATUSES as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $value === $order['status'] ? 'selected' : '' ?>><?= $label ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td><a href="<?= url('order.php?id=' . $order['id']) ?>">Ver</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
