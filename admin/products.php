<?php
// =====================================================================
// Administração: lista de produtos e apagar produtos
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

// Apagar um produto (formulário POST com o botão "Apagar")
if (is_post() && input('action') === 'delete') {
    $productId = (int) input('product_id');
    $statement = db()->prepare('SELECT image FROM products WHERE id = ?');
    $statement->execute([$productId]);
    $image = $statement->fetchColumn();

    db()->prepare('DELETE FROM products WHERE id = ?')->execute([$productId]);

    // Apaga também a imagem, se foi carregada no backoffice (as de exemplo ficam)
    if ($image && str_starts_with($image, 'uploads/') && is_file(__DIR__ . '/../' . $image)) {
        unlink(__DIR__ . '/../' . $image);
    }
    flash('success', 'Produto apagado.');
    redirect('admin/products.php');
}

$lowStockOnly = isset($_GET['low_stock']);
$sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id'
     . ($lowStockOnly ? ' WHERE p.stock <= 3' : '')
     . ' ORDER BY p.name';
$products = db()->query($sql)->fetchAll();

$pageTitle = 'Produtos';
$currentPage = 'admin';
$adminPage = 'products';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <div class="title-actions">
      <h1>Produtos<?= $lowStockOnly ? ' com stock baixo' : '' ?></h1>
      <a href="<?= url('admin/product-form.php') ?>" class="button">Novo produto</a>
    </div>

    <div class="table-wrapper">
      <table class="table">
        <thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Stock</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($products as $product): ?>
            <tr>
              <td class="with-image"><img src="<?= url($product['image']) ?>" alt=""> <?= e($product['name']) ?></td>
              <td><?= e($product['category_name']) ?></td>
              <td><?= money($product['price']) ?></td>
              <td class="<?= $product['stock'] <= 3 ? 'danger' : '' ?>"><?= $product['stock'] ?></td>
              <td class="row-actions">
                <a href="<?= url('admin/product-form.php?id=' . $product['id']) ?>">Editar</a>
                <form method="post" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                  <button class="link-button danger" data-confirm="Apagar &quot;<?= e($product['name']) ?>&quot;?">Apagar</button>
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
