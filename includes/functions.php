<?php
// =====================================================================
// Funções usadas em todo o site
// =====================================================================

/**
 * Escapa texto antes de o mostrar no HTML (proteção contra XSS).
 * Usa SEMPRE: <?= e($product['name']) ?>
 */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Monta um endereço do site: url('products.php') -> /estrela-polar/products.php
 */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Envia o browser para outra página e termina o script.
 */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Formata um valor em euros: 149.9 -> "149,90 €"
 */
function money(float|string $value): string
{
    return number_format((float) $value, 2, ',', ' ') . ' €';
}

/**
 * Formata uma data da base de dados: 2026-12-03 10:15:00 -> 03/12/2026
 */
function format_date(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

/**
 * Guarda uma mensagem para mostrar na próxima página (aparece uma só vez).
 * $type: 'success', 'error' ou 'warning'
 */
function flash(string $type, string $text): void
{
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

/**
 * Devolve (e apaga) a mensagem guardada com flash().
 */
function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

/**
 * Lê um campo enviado por um formulário (POST), sem espaços no início e no fim.
 */
function input(string $name, string $default = ''): string
{
    return trim((string) ($_POST[$name] ?? $default));
}

/**
 * Lê um número inteiro do endereço (GET), por exemplo product.php?id=3
 */
function query_int(string $name, int $default = 0): int
{
    return filter_var($_GET[$name] ?? $default, FILTER_VALIDATE_INT) ?: $default;
}

// ---------------------------------------------------------------------
// Proteção CSRF: cada formulário POST leva um código secreto da sessão.
// Assim, outro site não consegue enviar formulários em nome do utilizador.
// ---------------------------------------------------------------------

/**
 * Campo escondido a pôr dentro de todos os <form method="post">.
 */
function csrf_field(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

/**
 * Confirma o código CSRF. Chama-se no início de cada pedido POST.
 */
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Pedido inválido. Volta atrás e atualiza a página.');
    }
}

/**
 * true se a página foi pedida por um formulário POST (e o código CSRF está certo).
 */
function is_post(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    verify_csrf();
    return true;
}

/**
 * Mostra a página de erro e termina (ex.: produto que não existe).
 */
function show_error(int $code, string $title, string $message): never
{
    http_response_code($code);
    $pageTitle = $title;
    require __DIR__ . '/../templates/header.php';
    echo '<div class="empty"><h1>' . e($title) . '</h1><p>' . e($message) . '</p>'
        . '<a class="button" href="' . url('index.php') . '">Voltar ao início</a></div>';
    require __DIR__ . '/../templates/footer.php';
    exit;
}

/**
 * Guarda uma imagem enviada num formulário (campo <input type="file" name="...">).
 * Devolve o caminho da imagem (ex.: uploads/6750f1c2a9b3e.jpg) ou null se não foi enviada nenhuma.
 * Lança uma exceção com a mensagem de erro se a imagem não for válida.
 */
function upload_image(string $field): ?string
{
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível enviar a imagem.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('A imagem tem de ter, no máximo, 2 MB.');
    }

    // Confirma o tipo pelo conteúdo do ficheiro (e não pelo nome, que pode ser falso)
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mimeType = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mimeType])) {
        throw new RuntimeException('A imagem tem de ser JPG, PNG, WEBP ou GIF.');
    }

    // Nome novo e único (nunca se usa o nome original do ficheiro)
    $fileName = uniqid('', true) . '.' . $allowed[$mimeType];
    move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $fileName);
    return 'uploads/' . $fileName;
}

// Estados das encomendas: o valor guardado na base de dados => o texto que aparece no site
const ORDER_STATUSES = [
    'pending'   => 'Pendente',
    'paid'      => 'Paga',
    'shipped'   => 'Enviada',
    'delivered' => 'Entregue',
    'cancelled' => 'Cancelada',
];

const PAYMENT_METHODS = ['MB WAY', 'Multibanco', 'Cobrança'];

/**
 * Etiqueta colorida com o estado de uma encomenda.
 */
function status_badge(string $status): string
{
    return '<span class="status status-' . e($status) . '">' . e(ORDER_STATUSES[$status] ?? $status) . '</span>';
}
