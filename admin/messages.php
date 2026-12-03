<?php
// =====================================================================
// Administração: mensagens do formulário de contactos
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    $messageId = (int) input('message_id');
    if (input('action') === 'delete') {
        db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$messageId]);
        flash('success', 'Mensagem apagada.');
    } else {
        db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$messageId]);
    }
    redirect('admin/messages.php');
}

$messages = db()->query('SELECT * FROM messages ORDER BY is_read, created_at DESC')->fetchAll();

$pageTitle = 'Mensagens';
$currentPage = 'admin';
$adminPage = 'messages';
require __DIR__ . '/../templates/header.php';
?>

<div class="admin-layout">
  <?php require __DIR__ . '/../templates/admin-menu.php'; ?>
  <section>
    <h1>Mensagens</h1>
    <?php if (!$messages): ?>
      <p class="muted">Não há mensagens.</p>
    <?php endif; ?>

    <?php foreach ($messages as $message): ?>
      <article class="message <?= $message['is_read'] ? '' : 'message-new' ?>">
        <header>
          <strong><?= e($message['subject'] ?: '(sem assunto)') ?></strong>
          <small><?= e($message['name']) ?> | <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a> | <?= format_date($message['created_at']) ?></small>
        </header>
        <p><?= nl2br(e($message['body'])) ?></p>
        <div class="row-actions">
          <?php if (!$message['is_read']): ?>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
              <button class="link-button">Marcar como lida</button>
            </form>
          <?php endif; ?>
          <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
            <button class="link-button danger" data-confirm="Apagar esta mensagem?">Apagar</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
