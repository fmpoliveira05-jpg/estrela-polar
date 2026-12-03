<?php
// =====================================================================
// Administração: categorias (criar, editar e apagar na mesma página)
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$errors = [];

if (is_post()) {
    $action = input('action');
    $categoryId = (int) input('category_id');
    $name = input('name');
    $description = input('description');

    if ($action === 'delete') {
        // Uma categoria com produtos não pode ser apagada (a chave estrangeira não deixa)
        $statement = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $statement->execute([$categoryId]);
        if ($statement->fetchColumn() > 0) {
            flash('error', 'Não podes apagar uma categoria que tem produtos.');
        } else {
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$categoryId]);
            flash('success', 'Categoria apagada.');
        }
        redirect('admin/categories.php');
    }

    // Criar ou atualizar
    if ($name === '') {
        $errors[] = 'O nome da categoria é obrigatório.';
    } else {
        try {
            if ($action === 'update') {
                db()->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?')->execute([$name, $description, $categoryId]);
                flash('success', 'Categoria atualizada.');
            } else {
                db()->prepare('INSERT INTO categories (name, description) VALUES (?, ?)')->execute([$name, $description]);
                flash('success', 'Categoria criada.');
            }
            redirect('admin/categories.php');
        } catch (PDOException $error) {
            // 23000 = violação de uma regra da tabela (aqui: nome repetido, porque é UNIQUE)
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            $errors[] = 'Já existe uma categoria com esse nome.';
        }
    }
}

$categories = db()->query(
    'SELECT c.*, COUNT(p.id) AS product_count
     FROM categories c LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id
     ORDER BY c.name'
)->fetchAll();

$pageTitle = 'Categorias';
$currentPage = 'admin';
$adminPage = 'categories';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <h1>Categorias</h1>

    <div class="table-wrapper">
      <table class="table">
        <thead><tr><th>Nome</th><th>Descrição</th><th>Produtos</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $category): ?>
            <tr>
              <!-- cada linha é um formulário: muda o texto e carrega em Guardar -->
              <td><input form="edit<?= $category['id'] ?>" name="name" value="<?= e($category['name']) ?>" required></td>
              <td><input form="edit<?= $category['id'] ?>" name="description" value="<?= e($category['description']) ?>"></td>
              <td><?= $category['product_count'] ?></td>
              <td class="row-actions">
                <form method="post" id="edit<?= $category['id'] ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                  <button class="link-button">Guardar</button>
                </form>
                <form method="post" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                  <button class="link-button danger" data-confirm="Apagar a categoria &quot;<?= e($category['name']) ?>&quot;?">Apagar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <form method="post" class="form form-wide">
      <h2>Nova categoria</h2>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">
      <label for="name">Nome</label>
      <input id="name" name="name" required>
      <label for="description">Descrição</label>
      <input id="description" name="description">
      <button class="button">Criar categoria</button>
    </form>
  </section>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
