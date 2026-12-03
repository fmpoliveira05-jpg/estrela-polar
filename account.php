<?php
// =====================================================================
// Área do cliente: os seus dados e as suas encomendas
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$errors = [];

$statement = db()->prepare('SELECT name, email, address, phone FROM users WHERE id = ?');
$statement->execute([$user['id']]);
$profile = $statement->fetch();

if (is_post()) {
    $profile['name'] = input('name');
    $profile['address'] = input('address');
    $profile['phone'] = input('phone');

    if ($profile['name'] === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if ($profile['phone'] !== '' && !preg_match('/^\d{9}$/', $profile['phone'])) {
        $errors[] = 'O telefone tem de ter 9 algarismos.';
    }

    if (!$errors) {
        $statement = db()->prepare('UPDATE users SET name = ?, address = ?, phone = ? WHERE id = ?');
        $statement->execute([$profile['name'], $profile['address'], $profile['phone'], $user['id']]);
        $_SESSION['user']['name'] = $profile['name']; // atualiza o nome que aparece no menu
        flash('success', 'Dados guardados.');
        redirect('account.php');
    }
}

$statement = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC');
$statement->execute([$user['id']]);
$orders = $statement->fetchAll();

$pageTitle = 'A minha conta';
$currentPage = 'account';
require __DIR__ . '/templates/header.php';
?>

<h1>A minha conta</h1>

<div class="two-columns">
  <section>
    <h2>As minhas encomendas</h2>
    <?php if (!$orders): ?>
      <p class="muted">Ainda não tens encomendas.</p>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr><th>N.º</th><th>Data</th><th>Total</th><th>Estado</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?= $order['id'] ?></td>
                <td><?= format_date($order['created_at']) ?></td>
                <td><?= money($order['total']) ?></td>
                <td><?= status_badge($order['status']) ?></td>
                <td><a href="<?= url('order.php?id=' . $order['id']) ?>">Ver</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <form method="post" class="form">
    <h2>Os meus dados</h2>
    <?= csrf_field() ?>
    <label for="name">Nome</label>
    <input id="name" name="name" value="<?= e($profile['name']) ?>" required>
    <label>Email</label>
    <input value="<?= e($profile['email']) ?>" disabled>
    <label for="address">Morada</label>
    <textarea id="address" name="address" rows="2"><?= e($profile['address']) ?></textarea>
    <label for="phone">Telefone</label>
    <input id="phone" name="phone" value="<?= e($profile['phone']) ?>" inputmode="numeric" maxlength="9">
    <button class="button">Guardar</button>
  </form>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
