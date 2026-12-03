<?php
// =====================================================================
// Configuração do site.
// 1. Copia este ficheiro para um ficheiro novo chamado config.php (na mesma pasta).
// 2. Troca os valores pelos teus. O config.php NUNCA vai para o GitHub (.gitignore).
// =====================================================================

// Base de dados (no XAMPP, o utilizador é "root" e a palavra-passe fica vazia)
const DB_HOST = 'localhost';
const DB_NAME = 'estrela_polar';
const DB_USER = 'root';
const DB_PASS = '';

// Endereço do site depois de localhost (o nome da pasta dentro de C:\xampp\htdocs)
// Exemplo: http://localhost/estrela-polar  ->  '/estrela-polar'
const BASE_URL = '/estrela-polar';

// true enquanto estás a programar (mostra os erros); false quando o site estiver pronto
const DEBUG = true;
