<?php // Cartão de um produto (página inicial, catálogo e relacionados). Recebe: $product ?>
<article class="product-card">
  <a href="<?= url('product.php?id=' . $product['id']) ?>" class="card-image">
    <img src="<?= url($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    <?php if ($product['stock'] == 0): ?>
      <span class="badge badge-sold-out">Esgotado</span>
    <?php elseif ($product['featured']): ?>
      <span class="badge">Destaque</span>
    <?php endif; ?>
  </a>
  <div class="card-body">
    <?php if (!empty($product['category_name'])): ?>
      <small class="category-label"><?= e($product['category_name']) ?></small>
    <?php endif; ?>
    <h3><a href="<?= url('product.php?id=' . $product['id']) ?>"><?= e($product['name']) ?></a></h3>
    <div class="card-footer">
      <span class="price"><?= money($product['price']) ?></span>
      <?php if ($product['stock'] > 0): ?>
        <form action="<?= url('cart.php') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <input type="hidden" name="quantity" value="1">
          <button class="button button-small">Adicionar</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</article>
