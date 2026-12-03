<?php
// Mensagem que aparece uma só vez (depois de guardar, apagar, fazer login…)
$flashMessage = take_flash();
?>
<?php if ($flashMessage): ?>
  <div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert"><?= e($flashMessage['text']) ?></div>
<?php endif; ?>

<?php // Lista de erros de um formulário: a página define $errors = ['...', '...'] ?>
<?php if (!empty($errors)): ?>
  <div class="alert alert-error" role="alert">
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
