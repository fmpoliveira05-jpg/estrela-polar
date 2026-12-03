<?php
// =====================================================================
// Contactos: formulário que guarda a mensagem na tabela messages
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
$data = ['name' => '', 'email' => '', 'subject' => '', 'body' => ''];

if (is_post()) {
    foreach ($data as $field => $value) {
        $data[$field] = input($field);
    }

    // Validação: as regras ficam todas aqui, antes de gravar
    if ($data['name'] === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Escreve um email válido.';
    }
    if ($data['body'] === '') {
        $errors[] = 'Escreve a mensagem.';
    }

    if (!$errors) {
        $statement = db()->prepare('INSERT INTO messages (name, email, subject, body) VALUES (?, ?, ?, ?)');
        $statement->execute([$data['name'], $data['email'], $data['subject'], $data['body']]);
        flash('success', 'Mensagem enviada. Respondemos em breve!');
        redirect('contact.php'); // redireciona para não reenviar o formulário ao atualizar a página
    }
}

$pageTitle = 'Contactos';
$currentPage = 'contact';
require __DIR__ . '/templates/header.php';
?>

<div class="two-columns">
  <form method="post" class="form" novalidate>
    <h1>Contactos</h1>
    <?= csrf_field() ?>
    <label for="name">Nome</label>
    <input id="name" name="name" value="<?= e($data['name']) ?>" required>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($data['email']) ?>" required>
    <label for="subject">Assunto</label>
    <input id="subject" name="subject" value="<?= e($data['subject']) ?>">
    <label for="body">Mensagem</label>
    <textarea id="body" name="body" rows="6" required><?= e($data['body']) ?></textarea>
    <button class="button">Enviar</button>
  </form>

  <aside class="summary">
    <h2>Loja</h2>
    <p>Rua das Estrelas, 42<br>4580-000 Paredes</p>
    <p>Telefone: 255 000 000<br>Email: geral@estrelapolar.pt</p>
    <p class="muted">Segunda a sábado, das 10h às 19h.</p>
  </aside>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
