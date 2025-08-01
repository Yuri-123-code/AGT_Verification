-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 01/08/2025 às 16:30
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `agt_verifications`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `company`
--

CREATE TABLE `company` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `nif` varchar(9) NOT NULL,
  `forma_juridica` varchar(50) NOT NULL,
  `data_constituicao` date NOT NULL,
  `estado_empresa` enum('ativa','inativa') DEFAULT 'ativa',
  `numero_processo_agt` varchar(50) NOT NULL,
  `numero_registo_comercial` varchar(50) NOT NULL,
  `email_oficial` varchar(100) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL,
  `categoria_empresa` enum('Micro','Pequena','Media','Grande') DEFAULT NULL,
  `tipo_atividade` enum('Comercial','Industrial','Servicos') DEFAULT NULL,
  `setor_atividade` varchar(100) DEFAULT NULL,
  `regime_tributario` enum('Geral','Simplificado','Microempresario') DEFAULT NULL,
  `situacao_tributaria` enum('Regular','Irregular','Suspensa') DEFAULT 'Regular',
  `licenca_atividade_valida` tinyint(1) DEFAULT 1,
  `alvara_comercial` varchar(100) DEFAULT NULL,
  `declara_iva` tinyint(1) DEFAULT 0,
  `tem_contabilidade_organizada` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `company`
--

INSERT INTO `company` (`id`, `nome`, `nif`, `forma_juridica`, `data_constituicao`, `estado_empresa`, `numero_processo_agt`, `numero_registo_comercial`, `email_oficial`, `provincia`, `categoria_empresa`, `tipo_atividade`, `setor_atividade`, `regime_tributario`, `situacao_tributaria`, `licenca_atividade_valida`, `alvara_comercial`, `declara_iva`, `tem_contabilidade_organizada`, `criado_em`) VALUES
(1, 'TechNova LDA', '500123456', 'LDA', '2018-03-15', 'ativa', 'AGT-2023-001', 'RC-789456', 'contacto@technova.co.ao', 'Luanda', 'Media', 'Servicos', 'Tecnologia', 'Geral', 'Regular', 1, 'ALV-123456', 1, 1, '2025-08-01 09:03:53'),
(2, 'AgroMais SU', '500987654', 'SU', '2020-07-22', 'ativa', 'AGT-2023-002', 'RC-123789', 'admin@agromais.ao', 'Huambo', 'Pequena', 'Industrial', 'Agricultura', 'Simplificado', 'Regular', 1, 'ALV-789123', 0, 1, '2025-08-01 09:03:53'),
(3, 'Comércio Total ENI', '500654321', 'ENI', '2021-01-10', 'inativa', 'AGT-2023-003', 'RC-321654', 'geral@comtotal.ao', 'Benguela', 'Micro', 'Comercial', 'Varejo', 'Microempresario', 'Irregular', 0, NULL, 0, 0, '2025-08-01 09:03:53'),
(4, 'InfraConstruções SA', '500333222', 'SA', '2015-09-30', 'ativa', 'AGT-2023-004', 'RC-456123', 'infra@infracons.co.ao', 'Luanda', 'Grande', 'Industrial', 'Construção Civil', 'Geral', 'Regular', 1, 'ALV-456789', 1, 1, '2025-08-01 09:03:53'),
(5, 'Serviços Médicos Angola LDA', '500111999', 'LDA', '2019-05-05', 'ativa', 'AGT-2023-005', 'RC-654987', 'contacto@smangola.co.ao', 'Huíla', 'Media', 'Servicos', 'Saúde', 'Geral', 'Suspensa', 1, 'ALV-654321', 1, 1, '2025-08-01 09:03:53');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `nome`, `email`, `password`, `criado_em`) VALUES
(1, 'Administrador', 'admin@exemplo.com', '1234', '2025-08-01 10:38:08');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nif` (`nif`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `company`
--
ALTER TABLE `company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
