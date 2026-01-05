-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2025 at 05:35 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `calcados_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` int NOT NULL,
  `nome` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categoria_pai_id` int DEFAULT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `descricao`, `categoria_pai_id`, `ativa`) VALUES
(1, 'Tênis', '', NULL, 1),
(2, 'Botas', '', NULL, 1),
(3, 'Chinelos', '', NULL, 1),
(5, 'Pantufas', '', NULL, 1),
(6, 'Tênis Esportivo', '', 1, 1),
(8, 'Chinelos Slide', '', 3, 1),
(9, 'Sapatilhas', '', NULL, 1),
(10, 'Chuteiras', '', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id` int NOT NULL,
  `nome` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `email`, `senha`, `telefone`, `criado_em`, `atualizado_em`) VALUES
(11, 'Samuel Santos de Lima Alves', 'samuelsantosdelimaalves@gmail.com', '$2y$10$X/zCaLiLT9/CN/ZtcZPQUu47PbRhrNEQJV9Od1pS8w0U22cZjapXa', '(77) 99123-1828', '2025-12-16 20:40:01', NULL),
(12, 'Jucimaria Francisca', 'judede@gmail.com', '$2y$10$O7DJQPNYdqgLE7vtYcvEzuDL6RdVyzD.lvsj6uqikwro.34KP12vO', '(13) 13131-3131', '2025-12-17 05:07:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enderecos`
--

CREATE TABLE `enderecos` (
  `id` int NOT NULL,
  `cliente_id` int NOT NULL,
  `logradouro` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo` enum('Residencial','Comercial','Cobrança','Entrega') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Residencial',
  `principal` tinyint(1) DEFAULT '0',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enderecos`
--

INSERT INTO `enderecos` (`id`, `cliente_id`, `logradouro`, `numero`, `bairro`, `cidade`, `estado`, `cep`, `tipo`, `principal`, `criado_em`) VALUES
(4, 11, 'Praça Felix Alves da Silva', '199', 'Rua do Fogo', 'Ibitiara', 'BA', '46700-000', 'Residencial', 1, '2025-12-16 20:40:07'),
(5, 12, 'Praça da Prefeitura', '13', 'Centro', 'Ibitiara', 'BA', '46700-000', 'Residencial', 1, '2025-12-17 05:07:48');

-- --------------------------------------------------------

--
-- Table structure for table `itens_pedido`
--

CREATE TABLE `itens_pedido` (
  `id` int NOT NULL,
  `pedido_id` int NOT NULL,
  `produto_id` int NOT NULL,
  `produto_variante_id` int DEFAULT NULL,
  `tamanho` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantidade` int NOT NULL DEFAULT '1',
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `itens_pedido`
--

INSERT INTO `itens_pedido` (`id`, `pedido_id`, `produto_id`, `produto_variante_id`, `tamanho`, `quantidade`, `preco_unitario`) VALUES
(10, 11, 37, 123, '37', 1, '149.99'),
(11, 12, 37, 123, '37', 2, '149.99'),
(12, 13, 38, 136, '36', 2, '329.99'),
(13, 14, 38, 136, '36', 2, '329.99'),
(14, 15, 37, 131, '41', 1, '149.99'),
(15, 15, 38, 137, '37', 1, '329.99'),
(16, 16, 37, 127, '41', 1, '149.99'),
(17, 17, 37, 123, '37', 1, '149.99'),
(18, 18, 37, 125, '39', 1, '149.99'),
(19, 19, 39, 143, '44', 1, '399.90'),
(20, 20, 40, 146, '43', 1, '129.99'),
(21, 21, 38, 138, '36', 1, '329.99'),
(22, 22, 40, 144, '41', 1, '129.99'),
(23, 22, 41, 153, '39', 1, '379.99');

-- --------------------------------------------------------

--
-- Table structure for table `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int NOT NULL,
  `cliente_id` int NOT NULL,
  `endereco_id` int DEFAULT NULL,
  `data_pedido` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pendente','confirmado','enviado','entregue','cancelado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pendente',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `desconto` decimal(10,2) NOT NULL DEFAULT '0.00',
  `frete` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente_id`, `endereco_id`, `data_pedido`, `status`, `subtotal`, `desconto`, `frete`, `total`) VALUES
(11, 11, NULL, '2025-12-17 00:01:17', 'pendente', '149.99', '0.00', '20.00', '169.99'),
(12, 11, NULL, '2025-12-17 00:04:42', 'pendente', '299.98', '0.00', '20.00', '319.98'),
(13, 11, NULL, '2025-12-17 00:27:53', 'pendente', '659.98', '0.00', '0.00', '659.98'),
(14, 11, NULL, '2025-12-17 00:32:22', 'confirmado', '659.98', '0.00', '0.00', '659.98'),
(15, 11, NULL, '2025-12-17 00:54:23', 'pendente', '479.98', '0.00', '0.00', '479.98'),
(16, 11, NULL, '2025-12-17 00:55:37', 'pendente', '149.99', '0.00', '0.00', '149.99'),
(17, 11, NULL, '2025-12-17 01:04:59', 'pendente', '149.99', '0.00', '0.00', '149.99'),
(18, 11, NULL, '2025-12-17 01:05:24', 'pendente', '149.99', '0.00', '0.00', '149.99'),
(19, 11, NULL, '2025-12-17 01:13:49', 'pendente', '399.90', '0.00', '0.00', '399.90'),
(20, 11, NULL, '2025-12-17 01:15:00', 'pendente', '129.99', '0.00', '0.00', '129.99'),
(21, 11, NULL, '2025-12-17 01:17:40', 'pendente', '329.99', '0.00', '0.00', '329.99'),
(22, 12, NULL, '2025-12-17 02:20:13', 'pendente', '509.98', '0.00', '0.00', '509.98');

-- --------------------------------------------------------

--
-- Table structure for table `precos`
--

CREATE TABLE `precos` (
  `id` int NOT NULL,
  `produto_id` int NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_inicio` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_fim` datetime DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `precos`
--

INSERT INTO `precos` (`id`, `produto_id`, `valor`, `data_inicio`, `data_fim`, `ativo`) VALUES
(86, 37, '149.99', '2025-12-16 17:48:50', NULL, 0),
(87, 37, '149.99', '2025-12-16 17:49:40', NULL, 1),
(88, 38, '329.99', '2025-12-16 17:57:32', NULL, 0),
(89, 38, '329.99', '2025-12-16 17:58:42', NULL, 1),
(90, 39, '399.90', '2025-12-16 18:06:43', NULL, 0),
(91, 39, '399.90', '2025-12-16 18:08:55', NULL, 1),
(92, 40, '129.99', '2025-12-16 18:16:19', NULL, 0),
(93, 40, '129.99', '2025-12-16 18:17:36', NULL, 1),
(94, 41, '379.99', '2025-12-16 18:25:41', NULL, 0),
(95, 41, '379.99', '2025-12-16 18:26:26', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `produtos`
--

CREATE TABLE `produtos` (
  `id` int NOT NULL,
  `categoria_id` int DEFAULT NULL,
  `nome` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `marca` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `genero` enum('Masculino','Feminino','Infantil','Unissex') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Unissex',
  `cor` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamanhos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ativo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produtos`
--

INSERT INTO `produtos` (`id`, `categoria_id`, `nome`, `descricao`, `marca`, `genero`, `cor`, `tamanhos`, `imagem`, `data_cadastro`, `ativo`) VALUES
(37, 8, 'Chinelo Olympikus Melbourne 2', 'O Chinelo Olympikus Melbourne 2, ideal para seus pés descansarem depois do treino, ganha sua segunda edição. Cabedal composto por laminado e tecido macio, que proporciona máxima praticidade ao calçar. Palmilha com a tecnologia Feet Pad em espuma e tecido, conferindo maciez e conforto durante o uso. Solado composto por EVA e tecnologia Evasense.', 'Olympikus', 'Unissex', NULL, NULL, NULL, '2025-12-16 20:48:50', 1),
(38, 6, 'Tênis Nike Revolution 8 Feminino', 'Um clássico que evolui com você. O Nike Revolution 8 combina amortecimento em espuma leve com antepé flexível, suavizando cada passada com conforto e fluidez.\r\n\r\nO cabedal em tela ventilada proporciona respirabilidade superior em relação à versão anterior, mantendo os pés frescos do início ao fim.\r\n\r\nO solado com sulcos flexíveis entrega uma sensação natural e amortecida durante toda a corrida.\r\n\r\nO Drop de 10 mm proporciona o equilíbrio ideal entre conforto e suporte.', 'Nike', 'Feminino', NULL, NULL, NULL, '2025-12-16 20:57:32', 1),
(39, 2, 'Bota Metropolitan James Hi-Soft 32 Mogno', 'A Bota Metropolitan James é confeccionada em couro e traz em destaque o conforto e design moderno.\r\nEla possui cabedal com recortes no couro e o bico em tonalidade mais escura. Seus elásticos nas laterais somado ao puxador no calcanhar facilitam o calce, o tornando mais prático. Conta com sola de micro expandido de laterais pretas. Também possuí palmilha em PU com a tecnologia hi-soft 32, que oferece absoluto conforto para os seus pés.', 'Democrata', 'Masculino', NULL, NULL, NULL, '2025-12-16 21:06:43', 1),
(40, 10, 'Chuteira Society Umbro Neo Striker', 'Seja o astro da partida com a chuteira de Society Umbro Neo Striker.\r\n\r\nConstruído em material sintético nobuckado, seu cabedal oferece ajuste firme e muito conforto durante os movimentos dentro de campo.\r\nO solado em PVC ajuda a manter o pé firme durante as corridas e dribles desconcertantes.', 'Umbro', 'Masculino', NULL, NULL, NULL, '2025-12-16 21:16:19', 1),
(41, 1, 'Tênis Old Skool', 'O Tênis Old Skool Black White é um tênis de cano baixo com cadarço que possui cabedal de lona têxtil e camurça resistente na cor preta, sidestripe em couro branco e viras laterais borracha na cor branca com biqueiras reforçadas para suportar o desgaste por repetição, cano acolchoado para dar suporte e flexibilidade e a clássica sola de borracha waffle vulcanizada exclusiva Vans.', 'Vans', 'Unissex', NULL, NULL, NULL, '2025-12-16 21:25:41', 1);

-- --------------------------------------------------------

--
-- Table structure for table `produto_imagens`
--

CREATE TABLE `produto_imagens` (
  `id` int NOT NULL,
  `produto_id` int NOT NULL,
  `imagem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `arquivo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produto_imagens`
--

INSERT INTO `produto_imagens` (`id`, `produto_id`, `imagem`, `arquivo`) VALUES
(74, 37, '6941c5b26f453_oly_mel_principal.webp', ''),
(75, 37, 'p_6941c5e4e2bdd.webp', ''),
(76, 37, 'p_6941c5e4e41a5.webp', ''),
(77, 37, 'p_6941c5e4e55e3.webp', ''),
(78, 37, 'p_6941c5e4e6b4f.webp', ''),
(79, 37, 'p_6941c5e4e7f3f.webp', ''),
(80, 37, 'p_6941c5e4e91c6.webp', ''),
(81, 37, 'p_6941c5e4ea4dd.webp', ''),
(82, 38, '6941c7bc62830_05886854A1.webp', ''),
(83, 38, 'p_6941c80258a28.webp', ''),
(84, 38, 'p_6941c8025a2bb.webp', ''),
(85, 38, 'p_6941c8025bafc.webp', ''),
(86, 38, 'p_6941c8025cf75.webp', ''),
(87, 38, 'p_6941c8025e402.webp', ''),
(88, 38, 'p_6941c8025f9a2.webp', ''),
(89, 38, 'p_6941c80260e06.webp', ''),
(90, 38, 'p_6941c8026250c.webp', ''),
(91, 38, 'p_6941c8026354f.webp', ''),
(92, 38, 'p_6941c80264847.webp', ''),
(93, 38, 'p_6941c80265c30.webp', ''),
(94, 39, '6941c9e3d62be_204446-1600-1600.webp', ''),
(95, 39, 'p_6941ca67261dc.webp', ''),
(96, 39, 'p_6941ca6727bde.webp', ''),
(97, 39, 'p_6941ca67295c7.webp', ''),
(98, 40, '6941cc23749ba_U01FB002011_192.webp', ''),
(99, 40, 'p_6941cc70e250b.webp', ''),
(100, 40, 'p_6941cc70e342f.webp', ''),
(101, 41, '6941ce55648ae_Midres-Vans-V1002001070011-01.webp', ''),
(102, 41, 'p_6941ce827f47e.webp', ''),
(103, 41, 'p_6941ce82801af.webp', ''),
(104, 41, 'p_6941ce8280e5e.webp', ''),
(105, 41, 'p_6941ce8281da9.webp', '');

-- --------------------------------------------------------

--
-- Table structure for table `produto_variantes`
--

CREATE TABLE `produto_variantes` (
  `id` int NOT NULL,
  `produto_id` int NOT NULL,
  `cor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamanho` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantidade` int NOT NULL DEFAULT '0',
  `preco` decimal(10,2) DEFAULT NULL,
  `imagem` text COLLATE utf8mb4_unicode_ci,
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produto_variantes`
--

INSERT INTO `produto_variantes` (`id`, `produto_id`, `cor`, `tamanho`, `sku`, `quantidade`, `preco`, `imagem`, `ativo`, `criado_em`) VALUES
(123, 37, 'Branco', '37', '37-BRA-37', 8, NULL, 'v_6941c5e4d803f.webp', 1, '2025-12-16 20:48:50'),
(124, 37, 'Branco', '38', '37-BRA-38', 121, NULL, 'v_6941c5e4d803f.webp', 1, '2025-12-16 20:48:50'),
(125, 37, 'Branco', '39', '37-BRA-39', 1111, NULL, 'v_6941c5e4d803f.webp', 1, '2025-12-16 20:48:50'),
(126, 37, 'Branco', '40', '37-BRA-40', 11, NULL, 'v_6941c5e4d803f.webp', 1, '2025-12-16 20:48:50'),
(127, 37, 'Branco', '41', '37-BRA-41', 11, NULL, 'v_6941c5e4d803f.webp', 1, '2025-12-16 20:48:50'),
(128, 37, 'Preto', '37', '37-PRE-37', 11, NULL, 'v_6941c5e4dd93b.webp', 1, '2025-12-16 20:48:50'),
(129, 37, 'Preto', '38', '37-PRE-38', 111, NULL, 'v_6941c5e4dd93b.webp', 1, '2025-12-16 20:48:50'),
(130, 37, 'Preto', '40', '37-PRE-40', 11, NULL, 'v_6941c5e4dd93b.webp', 1, '2025-12-16 20:48:50'),
(131, 37, 'Preto', '41', '37-PRE-41', 11, NULL, 'v_6941c5e4dd93b.webp', 1, '2025-12-16 20:48:50'),
(132, 38, 'Branco', '34', '38-BRA-34', 42, NULL, 'v_6941c8024bdd0.webp', 1, '2025-12-16 20:57:32'),
(133, 38, 'Branco', '35', '38-BRA-35', 21, NULL, 'v_6941c8024bdd0.webp', 1, '2025-12-16 20:57:32'),
(134, 38, 'Branco', '36', '38-BRA-36', 442, NULL, 'v_6941c8024bdd0.webp', 1, '2025-12-16 20:57:32'),
(135, 38, 'Branco', '37', '38-BRA-37', 22, NULL, 'v_6941c8024bdd0.webp', 1, '2025-12-16 20:57:32'),
(136, 38, 'Rose Gold', '36', '38-ROS-36', 122, NULL, 'v_6941c802546bd.webp', 1, '2025-12-16 20:57:32'),
(137, 38, 'Rose Gold', '37', '38-ROS-37', 11, NULL, 'v_6941c802546bd.webp', 1, '2025-12-16 20:57:32'),
(138, 38, 'Branco/Vinho', '36', '38-BRA-36', 11, NULL, 'v_6941c80251db2.webp', 1, '2025-12-16 20:57:32'),
(139, 38, 'Branco/Vinho', '37', '38-BRA-37', 230, NULL, 'v_6941c80251db2.webp', 1, '2025-12-16 20:57:32'),
(140, 39, 'Couro', '41', '39-COU-41', 11, NULL, 'v_6941ca6723069.webp', 1, '2025-12-16 21:06:43'),
(141, 39, 'Couro', '42', '39-COU-42', 11, NULL, 'v_6941ca6723069.webp', 1, '2025-12-16 21:06:43'),
(142, 39, 'Couro', '43', '39-COU-43', 11, NULL, 'v_6941ca6723069.webp', 1, '2025-12-16 21:06:43'),
(143, 39, 'Couro', '44', '39-COU-44', 11, NULL, 'v_6941ca6723069.webp', 1, '2025-12-16 21:06:43'),
(144, 40, 'Preta', '41', '40-PRE-41', 22, NULL, 'v_6941cc70de1a0.webp', 1, '2025-12-16 21:16:19'),
(145, 40, 'Preta', '42', '40-PRE-42', 222, NULL, 'v_6941cc70de1a0.webp', 1, '2025-12-16 21:16:19'),
(146, 40, 'Preta', '43', '40-PRE-43', 111, NULL, 'v_6941cc70de1a0.webp', 1, '2025-12-16 21:16:19'),
(147, 40, 'Preta', '44', '40-PRE-44', 222, NULL, 'v_6941cc70de1a0.webp', 1, '2025-12-16 21:16:19'),
(148, 40, 'Preta', '45', '40-PRE-45', 233, NULL, 'v_6941cc70de1a0.webp', 1, '2025-12-16 21:16:19'),
(149, 41, 'Black/White', '38', '41-BLA-38', 10, NULL, 'v_6941ce827a140.webp', 1, '2025-12-16 21:25:41'),
(150, 41, 'Black/White', '39', '41-BLA-39', 14, NULL, 'v_6941ce827a140.webp', 1, '2025-12-16 21:25:41'),
(151, 41, 'Black/White', '40', '41-BLA-40', 7, NULL, 'v_6941ce827a140.webp', 1, '2025-12-16 21:25:41'),
(152, 41, 'Black/White', '41', '41-BLA-41', 11, NULL, 'v_6941ce827a140.webp', 1, '2025-12-16 21:25:41'),
(153, 41, 'Blue Navy', '39', '41-BLU-39', 111, NULL, 'v_6941ce827d906.webp', 1, '2025-12-16 21:25:41'),
(154, 41, 'Blue Navy', '40', '41-BLU-40', 22, NULL, 'v_6941ce827d906.webp', 1, '2025-12-16 21:25:41');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `perfil` enum('admin','atendente') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'atendente',
  `status` enum('ativo','inativo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Administrador', 'admin@loja.com', '$2y$10$JcxBZc9sYz9RfIjx5l9hX.SXVgK6GC6/TEDa1Oe8AmKildYW0aLre', 'admin', 'ativo', '2025-11-17 15:01:18', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_pai` (`categoria_pai_id`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enderecos`
--
ALTER TABLE `enderecos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_endereco_cliente` (`cliente_id`);

--
-- Indexes for table `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_itens_pedido_pedido` (`pedido_id`),
  ADD KEY `idx_itens_pedido_produto` (`produto_id`),
  ADD KEY `item_pedido_variante` (`produto_variante_id`);

--
-- Indexes for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_endereco` (`endereco_id`),
  ADD KEY `idx_pedido_cliente` (`cliente_id`),
  ADD KEY `idx_pedido_status` (`status`);

--
-- Indexes for table `precos`
--
ALTER TABLE `precos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_preco_produto` (`produto_id`),
  ADD KEY `idx_preco_ativo` (`ativo`);

--
-- Indexes for table `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_categoria` (`categoria_id`),
  ADD KEY `idx_produtos_nome` (`nome`),
  ADD KEY `idx_produtos_marca` (`marca`);

--
-- Indexes for table `produto_imagens`
--
ALTER TABLE `produto_imagens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Indexes for table `produto_variantes`
--
ALTER TABLE `produto_variantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_variante_produto` (`produto_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `enderecos`
--
ALTER TABLE `enderecos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `itens_pedido`
--
ALTER TABLE `itens_pedido`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `precos`
--
ALTER TABLE `precos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `produto_imagens`
--
ALTER TABLE `produto_imagens`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `produto_variantes`
--
ALTER TABLE `produto_variantes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `categoria_pai` FOREIGN KEY (`categoria_pai_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enderecos`
--
ALTER TABLE `enderecos`
  ADD CONSTRAINT `endereco_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `item_pedido_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `item_pedido_variante` FOREIGN KEY (`produto_variante_id`) REFERENCES `produto_variantes` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedido_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pedido_endereco` FOREIGN KEY (`endereco_id`) REFERENCES `enderecos` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `precos`
--
ALTER TABLE `precos`
  ADD CONSTRAINT `preco_produto` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `produto_imagens`
--
ALTER TABLE `produto_imagens`
  ADD CONSTRAINT `produto_imagens_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produto_variantes`
--
ALTER TABLE `produto_variantes`
  ADD CONSTRAINT `produto_variantes_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
