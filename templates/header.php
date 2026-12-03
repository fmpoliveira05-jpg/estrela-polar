<?php
// Cabeçalho de todas as páginas. Antes de o incluir, define $pageTitle.
// $currentPage (opcional) marca a opção ativa do menu: 'home', 'products', 'about', 'contact', 'admin', 'account', 'login'
$user = current_user();
$currentPage = $currentPage ?? '';
$activeClass = fn(string $page) => $currentPage === $page ? 'active' : '';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Início') ?> | Estrela Polar</title>
  <link rel="icon" href="<?= url('assets/img/logo.svg') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
  <header class="site-header">
    <div class="container header-row">
      <a href="<?= url('index.php') ?>" class="brand"><img src="<?= url('assets/img/logo.svg') ?>" alt="" width="36" height="36"> Estrela Polar</a>

      <!-- pesquisa: envia para products.php?q=...; o main.js mostra sugestões enquanto se escreve -->
      <form action="<?= url('products.php') ?>" method="get" class="search" role="search">
        <input type="search" name="q" id="search" placeholder="Procurar telescópios, binóculos…" autocomplete="off" aria-label="Procurar"
               data-api="<?= url('api/search.php') ?>" data-product-url="<?= url('product.php') ?>">
        <ul id="suggestions" class="suggestions" hidden></ul>
      </form>

      <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">&#9776;</button>
      <nav class="menu" id="menu">
        <a href="<?= url('index.php') ?>" class="<?= $activeClass('home') ?>">Início</a>
        <a href="<?= url('products.php') ?>" class="<?= $activeClass('products') ?>">Produtos</a>
        <a href="<?= url('about.php') ?>" class="<?= $activeClass('about') ?>">Sobre</a>
        <a href="<?= url('contact.php') ?>" class="<?= $activeClass('contact') ?>">Contactos</a>
        <?php if ($user): ?>
          <?php if ($user['role'] === 'admin'): ?>
            <a href="<?= url('admin/index.php') ?>" class="<?= $activeClass('admin') ?>">Administração</a>
          <?php endif; ?>
          <a href="<?= url('account.php') ?>" class="<?= $activeClass('account') ?>">Olá, <?= e(explode(' ', $user['name'])[0]) ?></a>
          <form action="<?= url('logout.php') ?>" method="post" class="inline">
            <?= csrf_field() ?>
            <button class="link-button">Sair</button>
          </form>
        <?php else: ?>
          <a href="<?= url('login.php') ?>" class="<?= $activeClass('login') ?>">Entrar</a>
        <?php endif; ?>
        <a href="<?= url('cart.php') ?>" class="cart-link" aria-label="Carrinho">&#128722; <span class="counter"><?= cart_count() ?></span></a>
      </nav>
    </div>
  </header>

  <main class="container content">
    <?php require __DIR__ . '/alerts.php'; ?>
