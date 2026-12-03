<?php
// =====================================================================
// Carrinho de compras. Fica na sessão como [id do produto => quantidade]:
//   $_SESSION['cart'] = [4 => 1, 10 => 2]
// Os preços e o stock vêm sempre da base de dados (nunca da sessão).
// =====================================================================

/**
 * Devolve o carrinho da sessão: [id do produto => quantidade]
 */
function cart(): array
{
    return $_SESSION['cart'] ?? [];
}

/**
 * Número total de unidades no carrinho (para o contador do menu).
 */
function cart_count(): int
{
    return array_sum(cart());
}

/**
 * Muda a quantidade de um produto no carrinho (0 tira o produto).
 */
function cart_set(int $productId, int $quantity): void
{
    if ($quantity > 0) {
        $_SESSION['cart'][$productId] = $quantity;
    } else {
        unset($_SESSION['cart'][$productId]);
    }
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

/**
 * Lê da base de dados os produtos do carrinho e calcula os subtotais e o total.
 * Devolve ['items' => [...], 'total' => 123.45]
 */
function cart_details(): array
{
    $cart = cart();
    if (!$cart) {
        return ['items' => [], 'total' => 0.0];
    }

    // Um ? por cada produto: WHERE id IN (?, ?, ?)
    $placeholders = implode(',', array_fill(0, count($cart), '?'));
    $statement = db()->prepare("SELECT id, name, price, stock, image FROM products WHERE id IN ($placeholders)");
    $statement->execute(array_keys($cart));

    $items = [];
    $total = 0.0;
    foreach ($statement->fetchAll() as $product) {
        $quantity = $cart[$product['id']];
        $subtotal = $product['price'] * $quantity;
        $items[] = $product + ['quantity' => $quantity, 'subtotal' => $subtotal];
        $total += $subtotal;
    }
    return ['items' => $items, 'total' => $total];
}
