-- =====================================================================
-- Estrela Polar: base de dados (MySQL / MariaDB do XAMPP)
-- Como usar: phpMyAdmin > Importar > escolher este ficheiro > Importar.
-- ATENÇÃO: apaga a base de dados estrela_polar (se existir) e cria-a de novo,
-- com os dados de exemplo. Para o teu tema, muda o nome da base de dados,
-- as tabelas e os INSERT.
-- =====================================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS estrela_polar;
CREATE DATABASE estrela_polar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE estrela_polar;

-- ---------------------------------------------------------------------
-- Tabelas
-- ---------------------------------------------------------------------

-- Utilizadores: clientes e administradores
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- nunca se guarda a palavra-passe, só o hash
  role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  address       VARCHAR(255) NOT NULL DEFAULT '',
  phone         VARCHAR(20)  NOT NULL DEFAULT '',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categorias dos produtos
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

-- Produtos (cada produto pertence a uma categoria)
CREATE TABLE products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name        VARCHAR(150) NOT NULL,
  description TEXT,
  brand       VARCHAR(100) NOT NULL DEFAULT '',
  price       DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  stock       INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  image       VARCHAR(255) NOT NULL DEFAULT 'assets/img/no-image.svg',
  featured    TINYINT(1) NOT NULL DEFAULT 0,  -- 1 = aparece na página inicial
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  -- RESTRICT: não deixa apagar uma categoria que ainda tem produtos
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Encomendas (cabeçalho: quem, quando, morada, total, estado)
CREATE TABLE orders (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NOT NULL,
  address        VARCHAR(255) NOT NULL,
  payment_method ENUM('MB WAY', 'Multibanco', 'Cobrança') NOT NULL DEFAULT 'MB WAY',
  status         ENUM('pending', 'paid', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
  total          DECIMAL(10,2) NOT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Linhas de cada encomenda (que produtos, quantos e a que preço)
-- O nome e o preço ficam guardados: se o produto mudar depois, a encomenda não muda.
CREATE TABLE order_items (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  order_id     INT NOT NULL,
  product_id   INT NULL,
  product_name VARCHAR(150) NOT NULL,
  unit_price   DECIMAL(10,2) NOT NULL,
  quantity     INT NOT NULL CHECK (quantity > 0),
  CONSTRAINT fk_items_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Mensagens do formulário de contactos
CREATE TABLE messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  subject    VARCHAR(150) NOT NULL DEFAULT '',
  body       TEXT NOT NULL,
  is_read    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Dados de exemplo
-- ---------------------------------------------------------------------

INSERT INTO categories (id, name, description) VALUES
(1, 'Telescópios',    'Para ver a Lua, os planetas e as galáxias.'),
(2, 'Binóculos',      'Leves e fáceis: o primeiro passo na astronomia.'),
(3, 'Acessórios',     'Oculares, filtros, montagens e mais.'),
(4, 'Livros e mapas', 'Para saber o que procurar no céu.');

INSERT INTO products (id, category_id, name, brand, price, stock, featured, image, description) VALUES
(1,  1, 'Telescópio refrator 70 mm', 'Orion Lusa', 149.90, 8, 1, 'assets/img/products/refractor-70.svg',
 'O telescópio ideal para começar: monta-se em 10 minutos e mostra as crateras da Lua e os anéis de Saturno. Inclui tripé e duas oculares.'),
(2,  1, 'Telescópio Dobson 200 mm', 'Skyport', 489.00, 3, 1, 'assets/img/products/dobson-200.svg',
 'Muita abertura por pouco dinheiro. Com 200 mm de espelho, vês nebulosas e galáxias. Base giratória simples de usar.'),
(3,  1, 'Telescópio refletor 130 mm', 'Orion Lusa', 279.00, 5, 0, 'assets/img/products/reflector-130.svg',
 'Refletor newtoniano com montagem equatorial. Um bom equilíbrio entre preço, tamanho e o que se consegue ver.'),
(4,  2, 'Binóculos 10x50', 'Celeste', 79.90, 15, 1, 'assets/img/products/binoculars-10x50.svg',
 'Os binóculos mais recomendados para astronomia: aumento de 10 vezes e lentes de 50 mm. Perfeitos para a Via Láctea.'),
(5,  2, 'Binóculos gigantes 15x70', 'Celeste', 129.00, 2, 0, 'assets/img/products/binoculars-15x70.svg',
 'Mais aumento e mais luz. Para usar com tripé (adaptador incluído). Mostram as luas de Júpiter.'),
(6,  3, 'Ocular Plössl 25 mm', 'Skyport', 34.50, 20, 0, 'assets/img/products/plossl-eyepiece.svg',
 'Ocular de 1,25 polegadas com campo largo. Compatível com quase todos os telescópios.'),
(7,  3, 'Filtro lunar', 'Celeste', 14.90, 0, 0, 'assets/img/products/moon-filter.svg',
 'Reduz o brilho da Lua cheia e mostra mais pormenores. Enrosca na ocular.'),
(8,  3, 'Montagem equatorial EQ3', 'Skyport', 219.00, 4, 0, 'assets/img/products/eq-mount.svg',
 'Montagem que acompanha o movimento das estrelas. Tripé de alumínio e contrapeso incluídos.'),
(9,  3, 'Lanterna de luz vermelha', 'Noite Escura', 9.90, 30, 0, 'assets/img/products/red-flashlight.svg',
 'A luz vermelha não estraga a adaptação dos olhos ao escuro. Indispensável para ler mapas à noite.'),
(10, 4, 'Planisfério celeste', 'Estrela Polar', 12.50, 25, 1, 'assets/img/products/planisphere.svg',
 'Roda o disco para a data e a hora e vês as constelações que estão no céu. Feito para a latitude de Portugal.'),
(11, 4, 'Guia do céu para principiantes', 'Edições Órbita', 18.90, 12, 0, 'assets/img/products/sky-guide.svg',
 'Livro em português com mapas de cada estação e dicas para encontrar planetas, enxames e nebulosas.'),
(12, 3, 'Mochila para telescópio', 'Noite Escura', 59.00, 6, 0, 'assets/img/products/telescope-backpack.svg',
 'Mochila almofadada para telescópios até 80 cm e acessórios. Leva tudo para um sítio sem poluição luminosa.'),
(13, 3, 'Câmara planetária USB', 'Skyport', 169.00, 1, 0, 'assets/img/products/planetary-camera.svg',
 'Liga ao portátil e grava vídeos da Lua e dos planetas. Encaixa no lugar da ocular.');

-- Palavras-passe: admin123 e cliente123 (guardadas como hash, criado com password_hash() do PHP)
INSERT INTO users (id, name, email, password_hash, role, address, phone) VALUES
(1, 'Administrador', 'admin@estrelapolar.pt', '$2y$10$v7pAJyqx7AkCBjVRuZrYxehqSJei3/tdtHYp2LfOnxyTvpj0jiG4q', 'admin', '', ''),
(2, 'Ana Silva', 'ana@exemplo.pt', '$2y$10$SKUOaNnCsmbUBHXDcLiIEuYfUUfQGj2AWTKS/aRLDkTUmv7fl.FIK', 'customer', 'Rua do Sol, 10, 4580-000 Paredes', '912345678');

INSERT INTO orders (id, user_id, address, payment_method, status, total) VALUES
(1, 2, 'Rua do Sol, 10, 4580-000 Paredes', 'MB WAY', 'shipped', 104.90);

INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES
(1, 4,  'Binóculos 10x50',     79.90, 1),
(1, 10, 'Planisfério celeste', 12.50, 2);

INSERT INTO messages (name, email, subject, body) VALUES
('Rui Costa', 'rui@exemplo.pt', 'Primeiro telescópio', 'Olá! Que telescópio me aconselham para ver Saturno? O orçamento é de 200 euros.');
