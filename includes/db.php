<?php
// =====================================================================
// Ligação à base de dados MySQL com PDO.
// Usa-se sempre assim: db()->prepare('SELECT ... WHERE id = ?')
// =====================================================================

/**
 * Devolve a ligação à base de dados (cria-a só na primeira vez).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erros de SQL lançam exceções
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // cada linha é um array ['coluna' => valor]
                PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statements a sério (contra SQL injection)
            ]);
        } catch (PDOException $error) {
            http_response_code(500);
            exit('Não foi possível ligar à base de dados. Confirma que o MySQL está ligado no XAMPP e os dados do config/config.php.'
                . (DEBUG ? '<br><small>' . htmlspecialchars($error->getMessage()) . '</small>' : ''));
        }
    }
    return $pdo;
}
