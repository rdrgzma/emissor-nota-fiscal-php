
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `config_sped` (
  `id` int(11) NOT NULL,
  `ambiente` text CHARACTER SET latin1 NOT NULL,
  `certificado` text CHARACTER SET latin1 NOT NULL,
  `senha` text CHARACTER SET latin1 NOT NULL,
  `access_token` text CHARACTER SET latin1 NOT NULL,
  `atualizacao` datetime NOT NULL,
  `razaosocial` varchar(255) NOT NULL,
  `siglaUF` char(2) NOT NULL,
  `cnpj` varchar(14) NOT NULL,
  `schemes` varchar(50) NOT NULL,
  `versao` varchar(10) NOT NULL,
  `tokenIBPT` varchar(50) NOT NULL,
  `CSC` varchar(255) NOT NULL,
  `CSCid` varchar(10) NOT NULL,
  `proxyIp` varchar(50) DEFAULT NULL,
  `proxyPort` varchar(10) DEFAULT NULL,
  `proxyUser` varchar(50) DEFAULT NULL,
  `proxyPass` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Despejando dados para a tabela `config_sped`
--

INSERT INTO `config_sped` (`id`, `ambiente`, `certificado`, `senha`, `access_token`, `atualizacao`, `razaosocial`, `siglaUF`, `cnpj`, `schemes`, `versao`, `tokenIBPT`, `CSC`, `CSCid`, `proxyIp`, `proxyPort`, `proxyUser`, `proxyPass`) VALUES
(1, '2', 'certificado.pfx', '', '321', '2024-12-04 12:34:56', 'Plataforma FLY', 'SP', '0000000000000', 'PL_008i2', '4.00', 'AAAAAA', '', '000001', '', '', '', '');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `config_sped`
--
ALTER TABLE `config_sped`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `config_sped`
--
ALTER TABLE `config_sped`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
