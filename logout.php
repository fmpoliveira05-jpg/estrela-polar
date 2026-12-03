<?php
// =====================================================================
// Sair da conta (só por POST, com o código CSRF)
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

if (is_post()) {
    logout_user();
    flash('success', 'Saíste da tua conta. Até breve!');
}
redirect('index.php');
