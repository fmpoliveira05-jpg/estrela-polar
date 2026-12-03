<?php
// =====================================================================
// API em JSON para as sugestões da pesquisa (usada pelo main.js com fetch)
// Exemplo: api/search.php?q=tele  ->  [{"id":1,"name":"...","price":"149.90","image":"..."}]
// =====================================================================
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$search = trim($_GET['q'] ?? '');
if (mb_strlen($search) < 2) {
    echo '[]';
    exit;
}

$statement = db()->prepare('SELECT id, name, price, image FROM products WHERE name LIKE ? ORDER BY name LIMIT 5');
$statement->execute(["%$search%"]);
$products = $statement->fetchAll();

// O caminho das imagens passa a endereço completo (o JavaScript usa-o diretamente)
foreach ($products as &$product) {
    $product['image'] = url($product['image']);
}

echo json_encode($products, JSON_UNESCAPED_UNICODE);
