<?php
// =====================================================================
// Finalizar a compra (só com login).
// Usa uma TRANSAÇÃO: ou se grava tudo (encomenda, linhas e stock) ou não se grava nada.
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$cart = cart_details();
if (!$cart['items']) {
    redirect('cart.php');
}

$errors = [];
$statement = db()->prepare('SELECT address FROM users WHERE id = ?');
$statement->execute([$user['id']]);
$address = $statement->fetchColumn();
$paymentMethod = PAYMENT_METHODS[0];

if (is_post()) {
    $address = input('address');
    $paymentMethod = input('payment_method');

    if ($address === '') {
        $errors[] = 'Escreve a morada de entrega.';
    }
    if (!in_array($paymentMethod, PAYMENT_METHODS, true)) {
        $errors[] = 'Escolhe o método de pagamento.';
    }

    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();

            // 1. Baixar o stock. "AND stock >= ?" garante que não fica negativo
            //    (o stock pode ter mudado desde que o produto foi para o carrinho)
            $updateStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($cart['items'] as $item) {
                $updateStock->execute([$item['quantity'], $item['id'], $item['quantity']]);
                if ($updateStock->rowCount() === 0) {
                    throw new RuntimeException("Já não há stock suficiente de {$item['name']}.");
                }
            }

            // 2. Gravar a encomenda e as linhas (com o preço atual de cada produto)
            $insertOrder = $pdo->prepare('INSERT INTO orders (user_id, address, payment_method, total) VALUES (?, ?, ?, ?)');
            $insertOrder->execute([$user['id'], $address, $paymentMethod, $cart['total']]);
            $orderId = (int) $pdo->lastInsertId();

            $insertItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)');
            foreach ($cart['items'] as $item) {
                $insertItem->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['quantity']]);
            }

            // 3. Guardar a morada no perfil (para a próxima compra)
            $pdo->prepare('UPDATE users SET address = ? WHERE id = ?')->execute([$address, $user['id']]);

            $pdo->commit();
            cart_clear();
            flash('success', "Obrigado! A encomenda n.º $orderId foi registada.");
            redirect('order.php?id=' . $orderId);
        } catch (RuntimeException $error) {
            $pdo->rollBack(); // desfaz tudo o que foi feito dentro da transação
            $errors[] = $error->getMessage();
        } catch (PDOException $error) {
            $pdo->rollBack();
            $errors[] = 'Não foi possível registar a encomenda. Tenta outra vez.';
        }
    }
}

$pageTitle = 'Finalizar compra';
require __DIR__ . '/templates/header.php';
?>

<h1>Finalizar compra</h1>

<div class="two-columns">
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label for="address">Morada de entrega</label>
    <textarea id="address" name="address" rows="3" required><?= e($address) ?></textarea>

    <fieldset>
      <legend>Pagamento</legend>
      <?php foreach (PAYMENT_METHODS as $method): ?>
        <label class="option">
          <input type="radio" name="payment_method" value="<?= e($method) ?>" <?= $method === $paymentMethod ? 'checked' : '' ?>> <?= e($method) ?>
        </label>
      <?php endforeach; ?>
    </fieldset>
    <button class="button button-large">Confirmar encomenda</button>
  </form>

  <aside class="summary">
    <h2>Resumo</h2>
    <ul>
      <?php foreach ($cart['items'] as $item): ?>
        <li><span><?= $item['quantity'] ?> × <?= e($item['name']) ?></span> <span><?= money($item['subtotal']) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <p class="total"><span>Total</span> <span><?= money($cart['total']) ?></span></p>
  </aside>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
