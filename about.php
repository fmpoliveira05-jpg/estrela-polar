<?php
// =====================================================================
// Página "Sobre nós" (só texto)
// =====================================================================
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Sobre nós';
$currentPage = 'about';
require __DIR__ . '/templates/header.php';
?>

<article class="text-page">
  <h1>Sobre nós</h1>
  <p>A Estrela Polar nasceu de um grupo de amigos que se juntava nas noites de verão para observar o céu.
     Hoje ajudamos quem está a começar a escolher o primeiro telescópio e quem já tem experiência a ir mais longe.</p>
  <h2>O que nos distingue</h2>
  <ul>
    <li>Testamos todo o equipamento antes de o vender.</li>
    <li>Respondemos às dúvidas em menos de 24 horas.</li>
    <li>Organizamos sessões de observação gratuitas para os clientes.</li>
  </ul>
  <p><a href="<?= url('contact.php') ?>" class="button">Fala connosco</a></p>
</article>

<?php require __DIR__ . '/templates/footer.php'; ?>
