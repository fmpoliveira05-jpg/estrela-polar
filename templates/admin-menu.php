<?php
// Menu lateral da administração. Antes de o incluir, define $adminPage.
$adminLinks = [
    'dashboard'  => ['index.php', 'Painel'],
    'products'   => ['products.php', 'Produtos'],
    'categories' => ['categories.php', 'Categorias'],
    'orders'     => ['orders.php', 'Encomendas'],
    'messages'   => ['messages.php', 'Mensagens'],
    'users'      => ['users.php', 'Utilizadores'],
];
?>
<nav class="admin-menu">
  <?php foreach ($adminLinks as $key => [$file, $label]): ?>
    <a href="<?= url('admin/' . $file) ?>" class="<?= ($adminPage ?? '') === $key ? 'active' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</nav>
