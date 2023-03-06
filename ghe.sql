-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12-Dez-2022 às 15:58
-- Versão do servidor: 10.4.27-MariaDB
-- versão do PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ghe`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_cidade`
--

CREATE TABLE `tb_cidade` (
  `cd_Cidade` int(11) NOT NULL,
  `nm_Cidade` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tb_cidade`
--

INSERT INTO `tb_cidade` (`cd_Cidade`, `nm_Cidade`) VALUES
(1, 'Itanhaem'),
(2, 'Mongaguá'),
(3, 'Peruibe');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_usuario`
--

CREATE TABLE `tb_usuario` (
  `id` int(11) NOT NULL,
  `Rm` int(11) NOT NULL,
  `pontuacao` double NOT NULL,
  `disp_aula` int(11) NOT NULL,
  `nm_Usuario` varchar(45) NOT NULL,
  `ds_Habilitacao` varchar(45) NOT NULL,
  `Email` longtext NOT NULL,
  `Senha` varchar(45) NOT NULL,
  `id_Cidade` int(11) NOT NULL,
  `path` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tb_usuario`
--

INSERT INTO `tb_usuario` (`id`, `Rm`, `pontuacao`, `disp_aula`, `nm_Usuario`, `ds_Habilitacao`, `Email`, `Senha`, `id_Cidade`, `path`) VALUES
(30, 580, 4995, 15, 'USUÁRIO TESTE', 'Testador', 'teste@teste', '580', 3, 'arquivos/63972c110fe25.png'),
(32, 9090, 800, 6, 'Kathleen Fernandes', 'Docente', 'fernandes@gmail', 'vri84cN_', 1, 'arquivos/6387e62b20bb2.jpeg'),
(33, 123, 700, 5, 'vinicius Henrique ', 'Docente', 'vini@gmail', '1234', 1, 'arquivos/6387e5db6634e.jpeg'),
(34, 3492, 600, 0, 'Fernanda Oliveira', 'Docente', 'fern andaoli@gmail', 'k7f0@R36', 3, 'arquivos/6387e57b81096.jpeg'),
(35, 569, 500, 24, 'Austin Fernalitti', 'Docente', 'fernalitti@gmail.com', '&sYUWb95', 2, 'arquivos/6387e537730f6.jpeg'),
(36, 385, 5000, 20, 'Kakakaka', 'Estudante', 'sepriano@fdgd', '%AXcYqw5', 0, 'arquivos/6366faee22234.jpg'),
(37, 21225, 400, 10, 'Amanda Bertoni', 'Docente', 'amandinha@gmail.com', '369V#WA2', 1, 'arquivos/6387e4e3d040d.jpeg'),
(38, 2, 300, 2, 'Wilson Silva', 'Docente', 'silvawilson@gmail.com', 'g7W%KfMm', 3, 'arquivos/6387e45958977.jpeg'),
(39, 1234, 200, 2, 'Aline GuimarÃ£es', 'Docente', 'alineguima@gmail.com', 'aQP5AL#E', 1, 'arquivos/6387e4005b288.jpeg'),
(40, 6, 100, 32, 'Roberto Andrade', 'Docente', 'robertoandrade@gmail.com', 'lJwXWtPY', 2, 'arquivos/6387e36f533cc.jpeg'),
(52, 0, 0, 0, '[value-5]', '[value-6]', '[value-7]', '[value-8]', 0, '[value-10]');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_usuario_horarios`
--

CREATE TABLE `tb_usuario_horarios` (
  `id` int(11) NOT NULL,
  `fk_rm` int(11) NOT NULL,
  `ds_horarios` text NOT NULL,
  `flg_editavel` int(11) DEFAULT NULL,
  `flg_view` int(11) DEFAULT NULL,
  `flg_alert` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tb_usuario_horarios`
--

INSERT INTO `tb_usuario_horarios` (`id`, `fk_rm`, `ds_horarios`, `flg_editavel`, `flg_view`, `flg_alert`) VALUES
(33, 580234, '{\"periodosM\":[],\"periodosV\":[],\"periodosN\":{\"19:00 - 19:45\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"19:45 - 20:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"20:45 - 21:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"21:30 - 22:15\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"}}}', 0, 0, NULL),
(36, 9090, '{\"periodosM\":[],\"periodosV\":[],\"periodosN\":{\"19:00 - 19:45\":{\"quarta\":\"on\",\"quinta\":\"on\"},\"19:45 - 20:30\":{\"quarta\":\"on\",\"quinta\":\"on\"},\"20:45 - 21:30\":{\"quarta\":\"on\",\"quinta\":\"on\"},\"21:30 - 22:15\":{\"quarta\":\"on\",\"quinta\":\"on\"}}}', 0, 0, NULL),
(38, 453, '{\"periodosM\":[],\"periodosV\":[],\"periodosN\":{\"19:00 - 19:45\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"19:45 - 20:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"20:45 - 21:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"21:30 - 22:15\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"}}}', 0, 0, NULL),
(39, 580, '{\"periodosM\":{\"08:00 - 08:50\":{\"terca\":\"on\"},\"08:50 - 09:40\":{\"terca\":\"on\"},\"09:40 - 10:00\":{\"terca\":\"on\"},\"10:00 - 11:00\":{\"terca\":\"on\"},\"11:00 - 12:30\":{\"terca\":\"on\"}},\"periodosV\":[],\"periodosN\":{\"19:00 - 19:45\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"19:45 - 20:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"20:45 - 21:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"21:30 - 22:15\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"}}}', 0, 0, NULL),
(40, 6, '{\"periodosM\":{\"08:00 - 08:50\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"08:50 - 09:40\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"09:40 - 10:00\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"10:00 - 11:00\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"},\"11:00 - 12:30\":{\"segunda\":\"on\",\"terca\":\"on\",\"quarta\":\"on\",\"quinta\":\"on\",\"sexta\":\"on\",\"sabado\":\"on\"}},\"periodosV\":{\"14:00 - 14:50\":{\"segunda\":\"on\"},\"14:50 - 15:40 \":{\"segunda\":\"on\"},\"15:40 - 16:30\":{\"segunda\":\"on\"}},\"periodosN\":[]}', 0, 0, NULL),
(41, 1234, '{\"periodosM\":[],\"periodosV\":[],\"periodosN\":[]}', 0, NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `tb_cidade`
--
ALTER TABLE `tb_cidade`
  ADD PRIMARY KEY (`cd_Cidade`);

--
-- Índices para tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vw_usuario_cidade` (`id_Cidade`);

--
-- Índices para tabela `tb_usuario_horarios`
--
ALTER TABLE `tb_usuario_horarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_cidade`
--
ALTER TABLE `tb_cidade`
  MODIFY `cd_Cidade` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `tb_usuario`
--
ALTER TABLE `tb_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de tabela `tb_usuario_horarios`
--
ALTER TABLE `tb_usuario_horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
