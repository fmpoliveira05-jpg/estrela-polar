<?php
// =====================================================================
// Ficheiro incluído no início de TODAS as páginas:
//   require __DIR__ . '/includes/bootstrap.php';
// Carrega a configuração, liga à base de dados e inicia a sessão.
// =====================================================================

$configFile = __DIR__ . '/../config/config.php';
if (!file_exists($configFile)) {
    exit('Falta o ficheiro config/config.php. Copia o config/config.example.php e preenche-o.');
}
require $configFile;

// Mostra os erros só enquanto se está a programar
ini_set('display_errors', DEBUG ? '1' : '0');
error_reporting(E_ALL);

// A sessão guarda quem fez login e o carrinho (cookie só acessível pelo servidor)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/cart.php';
