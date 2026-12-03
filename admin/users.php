<?php
// =====================================================================
// Administração: utilizadores (mudar o tipo de conta)
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
$admin = require_admin();

if (is_post()) {
    $userId = (int) input('user_id');
    $role = input('role');
    if ($userId === $admin['id']) {
        flash('error', 'Não podes mudar o tipo da tua própria conta.');
    } elseif (in_array($role, ['customer', 'admin'], true)) {
        db()->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $userId]);
        flash('success', 'Tipo de conta atualizado.');
    }
    redirect('admin/users.php');
}

$users = db()->query(
    'SELECT u.id, u.name, u.email, u.role, u.created_at, COUNT(o.id) AS order_count
     FROM users u LEFT JOIN orders o ON o.user_id = u.id
     GROUP BY u.id
     ORDER BY u.name'
)->fetchAll();

$pageTitle = 'Utilizadores';
$currentPage = 'admin';
$adminPage = 'users';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <h1>Utilizadores</h1>
    <div class="table-wrapper">
      <table class="table">
        <thead><tr><th>Nome</th><th>Email</th><th>Desde</th><th>Encomendas</th><th>Tipo</th></tr></thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= e($user['name']) ?></td>
              <td><?= e($user['email']) ?></td>
              <td><?= format_date($user['created_at']) ?></td>
              <td><?= $user['order_count'] ?></td>
              <td>
                <form method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                  <select name="role" class="auto-submit" <?= $user['id'] == $admin['id'] ? 'disabled' : '' ?>>
                    <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Cliente</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
