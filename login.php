<?php
// =====================================================================
// Entrar na conta
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect('account.php');
}

$errors = [];
$email = '';

if (is_post()) {
    $email = input('email');
    $password = $_POST['password'] ?? '';

    $statement = db()->prepare('SELECT * FROM users WHERE email = ?');
    $statement->execute([$email]);
    $user = $statement->fetch();

    // password_verify compara a palavra-passe escrita com o hash guardado
    if ($user && password_verify($password, $user['password_hash'])) {
        login_user($user);
        flash('success', 'Olá, ' . $user['name'] . '!');
        redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    // A mesma mensagem nos dois casos: não se revela se o email existe
    $errors[] = 'Email ou palavra-passe errados.';
}

$pageTitle = 'Entrar';
$currentPage = 'login';
require __DIR__ . '/templates/header.php';
?>

<div class="narrow">
  <form method="post" class="form">
    <h1>Entrar</h1>
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" required autofocus>
    <label for="password">Palavra-passe</label>
    <input id="password" name="password" type="password" required>
    <button class="button">Entrar</button>
    <p class="muted">Ainda não tens conta? <a href="<?= url('register.php') ?>">Cria uma aqui</a>.</p>
  </form>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
