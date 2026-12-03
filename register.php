<?php
// =====================================================================
// Criar conta de cliente
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect('account.php');
}

$errors = [];
$data = ['name' => '', 'email' => ''];

if (is_post()) {
    $data['name'] = input('name');
    $data['email'] = input('email');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($data['name'] === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Escreve um email válido.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'A palavra-passe tem de ter, pelo menos, 8 caracteres.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'As palavras-passe não são iguais.';
    }

    // O email tem de ser único
    if (!$errors) {
        $statement = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $statement->execute([$data['email']]);
        if ($statement->fetchColumn() > 0) {
            $errors[] = 'Já existe uma conta com este email.';
        }
    }

    if (!$errors) {
        // password_hash cifra a palavra-passe: na base de dados nunca fica a palavra-passe verdadeira
        $statement = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $statement->execute([$data['name'], $data['email'], password_hash($password, PASSWORD_DEFAULT)]);

        login_user(['id' => db()->lastInsertId(), 'name' => $data['name'], 'role' => 'customer']);
        flash('success', 'Conta criada. Bem-vindo(a), ' . $data['name'] . '!');
        redirect('index.php');
    }
}

$pageTitle = 'Criar conta';
$currentPage = 'login';
require __DIR__ . '/templates/header.php';
?>

<div class="narrow">
  <form method="post" class="form">
    <h1>Criar conta</h1>
    <?= csrf_field() ?>
    <label for="name">Nome</label>
    <input id="name" name="name" value="<?= e($data['name']) ?>" required>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($data['email']) ?>" required>
    <label for="password">Palavra-passe (mínimo 8 caracteres)</label>
    <input id="password" name="password" type="password" minlength="8" required>
    <label for="password_confirm">Repetir a palavra-passe</label>
    <input id="password_confirm" name="password_confirm" type="password" minlength="8" required>
    <button class="button">Criar conta</button>
    <p class="muted">Já tens conta? <a href="<?= url('login.php') ?>">Entra aqui</a>.</p>
  </form>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
