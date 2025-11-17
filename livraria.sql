-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/11/2025 às 12:59
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `livraria`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `cpf` varchar(15) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nome`, `endereco`, `cpf`, `tel`, `email`) VALUES
(1, 'Rafael Fernandes de Oliveira Bravo', 'Mora por ali, 0', '60050040012', '41999999999', 'Rafael@lindodemais.abc'),
(2, 'Mell Bianca Barbosa Bravo', 'Mora por ali, 0', '12312312312', '12123412345', 'Mell@linda.dorafael'),
(4, 'Cesar Barbosa Bravo', 'Mora por ali, 0', '12312312311', '00 000000000', 'Bravo@cesar.dorafael');

-- --------------------------------------------------------

--
-- Estrutura para tabela `editoras`
--

CREATE TABLE `editoras` (
  `id_editora` int(10) NOT NULL,
  `nome` varchar(150) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `contato` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `editoras`
--

INSERT INTO `editoras` (`id_editora`, `nome`, `telefone`, `contato`) VALUES
(1, 'Sextante', '(41)70707-7070', 'Roseane'),
(2, 'Abril', '(41)12345-6789', 'Marcelo'),
(3, 'Luz', '(41)12345-6789', 'Claudia'),
(4, 'Chain', '(44)5623-6789', 'Aramris'),
(5, 'Cultura', '(43)99999-9999', 'Claudia'),
(6, 'Panini', '(43)50505-7943', 'Lucifer'),
(7, 'Globo', '(41)98887-4641', 'Angelika');

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `id_livro` int(10) NOT NULL,
  `titulo` varchar(500) NOT NULL,
  `autor` varchar(150) NOT NULL,
  `categoria` varchar(150) NOT NULL,
  `editora` int(150) NOT NULL,
  `num_de_pag` int(10) NOT NULL,
  `imagens` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`id_livro`, `titulo`, `autor`, `categoria`, `editora`, `num_de_pag`, `imagens`) VALUES
(1, 'Foras da lei barulhentos, bolhas raivosas e algumas outras coisas que não são tão sinistras, quem sabe, dependendo de como você se sente quanto a lugares que somem, celulares extraviados, seres vindos do espaço, pais que desaparecem no Peru, um homem chamado Lars Farf e outra história que não conseguimos acabar, de modo que talvez você possa quebrar esse galho', 'Neil Gaiman e outros autores.', 'contos e crônicas', 1, 224, ''),
(2, 'Percy Jackson e o Ladrão de Raios', 'Rick Riordan', 'Fantasia', 3, 400, ''),
(4, 'livro testador', '1234', 'ação', 4, 124, ''),
(5, 'conto', 'cronica', 'contos e crônicas', 1, 1234, ''),
(6, 'teste 2', 'aquele ali', 'ação', 7, 41, ''),
(9, 'ahaha', 'ele', 'aventura', 1, 123, 'arquivos/68e55e94b0995.png');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(250) NOT NULL,
  `cpf` varchar(50) NOT NULL,
  `status` varchar(100) NOT NULL,
  `email` varchar(300) NOT NULL,
  `login` varchar(20) NOT NULL,
  `senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome`, `cpf`, `status`, `email`, `login`, `senha`) VALUES
(1, 'Rafael Bravo', '12493943929', 'diretor', 'rafaelfob1@gmail.com', 'rafael', '$2y$10$f.L1m0fM3Mvs1heekJJ62OvwVM.H2RrOXLqc5AWHx1IM.l6gGcW3q'),
(3, 'cleito', '12312312312', 'diretor', 'a@a', 'cleito', '$2y$10$5EBc06/Rg3oZdHCl3NfTkuJ/3EggEl9Y1hOTcV5k7lykOdrEZwbhy'),
(4, 'aa', '12', 'estagiario', 'a@aa', 'aa', '$2y$10$gzmsbpCpG39Gq5UNrjcxfuZDXyMtibSprYIaw8RCBK6ow0YNc61Ma');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `cpf` (`cpf`);

--
-- Índices de tabela `editoras`
--
ALTER TABLE `editoras`
  ADD PRIMARY KEY (`id_editora`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id_livro`),
  ADD KEY `fk_editora` (`editora`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `editoras`
--
ALTER TABLE `editoras`
  MODIFY `id_editora` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `id_livro` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `livros`
--
ALTER TABLE `livros`
  ADD CONSTRAINT `fk_editora` FOREIGN KEY (`editora`) REFERENCES `editoras` (`id_editora`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
