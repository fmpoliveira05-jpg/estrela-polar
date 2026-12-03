<?php
// =====================================================================
// Login, logout e páginas protegidas
// =====================================================================

/**
 * Devolve o utilizador com sessão iniciada (ou null).
 * $_SESSION['user'] = ['id' => 2, 'name' => 'Ana Silva', 'role' => 'customer']
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

/**
 * Inicia a sessão do utilizador (depois de confirmar o email e a palavra-passe).
 */
function login_user(array $user): void
{
    session_regenerate_id(true); // novo id de sessão: evita roubo de sessão
    $_SESSION['user'] = ['id' => (int) $user['id'], 'name' => $user['name'], 'role' => $user['role']];
}

function logout_user(): void
{
    unset($_SESSION['user']);
    session_regenerate_id(true);
}

/**
 * Página só para quem tem sessão iniciada. Põe-se no topo da página.
 */
function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('warning', 'Entra na tua conta para continuar.');
        redirect('login.php');
    }
    return $user;
}

/**
 * Página só para administradores.
 */
function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        show_error(403, 'Sem acesso', 'Esta página é só para administradores.');
    }
    return $user;
}
