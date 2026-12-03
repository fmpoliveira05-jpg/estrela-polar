<?php
// =====================================================================
// Carrinho: ver, adicionar, mudar a quantidade e remover produtos.
// Os formulários enviam action = add | update | remove
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

if (is_post()) {
    $action    = input('action');
    $productId = (int) input('product_id');
    $quantity  = max((int) input('quantity', '1'), 1);

    // Confirma que o produto existe e lê o stock atual
    $statement = db()->prepare('SELECT id, name, stock FROM products WHERE id = ?');
    $statement->execute([$productId]);
    $product = $statement->fetch();

    if (!$product) {
        flash('error', 'Este produto já não existe.');
    } elseif ($action === 'add') {
        $newQuantity = (cart()[$productId] ?? 0) + $quantity;
        if ($newQuantity > $product['stock']) {
            flash('error', "Só temos {$product['stock']} unidade(s) de {$product['name']}.");
        } else {
            cart_set($productId, $newQuantity);
            flash('success', "{$product['name']} foi adicionado ao carrinho.");
        }
    } elseif ($action === 'update') {
        cart_set($productId, min($quantity, $product['stock'])); // nunca mais do que o stock
    } elseif ($action === 'remove') {
        cart_set($productId, 0);
    }
    redirect('cart.php');
}

$cart = cart_details();

$pageTitle = 'Carrinho';
require __DIR__ . '/templates/header.php';
?>

<h1>Carrinho</h1>

<?php if (!$cart['items']): ?>
  <div class="empty">
    <p>O carrinho está vazio.</p>
    <a href="<?= url('products.php') ?>" class="button">Ver produtos</a>
  </div>
<?php else: ?>
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr><th>Produto</th><th>Preço</th><th>Quantidade</th><th>Subtotal</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($cart['items'] as $item): ?>
          <tr>
            <td>
              <a href="<?= url('product.php?id=' . $item['id']) ?>" class="with-image">
                <img src="<?= url($item['image']) ?>" alt=""> <?= e($item['name']) ?>
              </a>
            </td>
            <td><?= money($item['price']) ?></td>
            <td>
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="qty auto-submit">
              </form>
            </td>
            <td><?= money($item['subtotal']) ?></td>
            <td>
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                <button class="link-button danger">Remover</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><th colspan="3">Total</th><th colspan="2"><?= money($cart['total']) ?></th></tr>
      </tfoot>
    </table>
  </div>

  <div class="actions">
    <a href="<?= url('products.php') ?>" class="button button-outline">Continuar a comprar</a>
    <a href="<?= url('checkout.php') ?>" class="button button-large">Finalizar compra</a>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>
