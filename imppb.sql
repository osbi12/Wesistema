-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23-Nov-2025 às 07:01
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `imppb`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `comentarios_cursos`
--

CREATE TABLE `comentarios_cursos` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `comentario` text NOT NULL,
  `data_postagem` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `comentarios_cursos`
--

INSERT INTO `comentarios_cursos` (`id`, `curso_id`, `nome`, `email`, `comentario`, `data_postagem`, `status`) VALUES
(1, 9, 'Maria ', 'maria@gmail.com', 'eu quero saber so o curso ', '2025-11-12 11:45:39', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descricao` text NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `Is_Active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `cursos`
--

INSERT INTO `cursos` (`id`, `titulo`, `descricao`, `categoria`, `imagem`, `data_cadastro`, `Is_Active`) VALUES
(1, 'Informatica', 'Temos o melhor', 'TI', 'alunos.jpg', '2025-10-01 13:41:41', 0),
(2, 'Finanças ', 'Temos omelhor para ti', 'Finanças ', 'hero.png', '2025-10-01 13:55:22', 0),
(3, 'Informatica', 'Temos o melhor', 'TI', 'IMG_7014.JPG', '2025-10-01 14:01:23', 0),
(4, 'Informatica', 'Temos o melhor', 'TI', 'alunos.jpg', '2025-10-01 14:02:42', 0),
(5, 'Informatica', 'Temos o melhor', 'TI', 'IMG_7014.JPG', '2025-10-01 14:06:13', 0),
(6, 'Matematica', 'MMUII', 'jahaha', 'portfolio-4.jpg', '2025-10-01 14:08:37', 0),
(7, 'TF', 'Temos o melhor', 'TI', '87d0de889766a6f3f0c1e35d4d2c60e9.jpg', '2025-10-01 19:07:33', 1),
(8, 'Informatica', 'Temos o melhor', 'TI', '0f259760664ddf796ed2a34f12a3543d.jpg', '2025-10-01 19:10:49', 0),
(9, 'Informática ', 'Descubra o caminho para o futuro na era digital com nosso curso técnico de informática!  Prepare-se para uma jornada emocionante onde você explorará as infinitas possibilidades\r\n                                da tecnologia', 'TI', '87d0de889766a6f3f0c1e35d4d2c60e9.jpg', '2025-10-01 19:29:40', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tbladmin`
--

CREATE TABLE `tbladmin` (
  `id` int(11) NOT NULL,
  `AdminUserName` varchar(255) DEFAULT NULL,
  `AdminPassword` varchar(255) DEFAULT NULL,
  `AdminEmailId` varchar(255) DEFAULT NULL,
  `userType` int(11) DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tbladmin`
--

INSERT INTO `tbladmin` (`id`, `AdminUserName`, `AdminPassword`, `AdminEmailId`, `userType`, `CreationDate`, `UpdationDate`) VALUES
(1, 'admin', '81dc9bdb52d04dc20036dbd8313ed055', 'phpgurukulofficial@gmail.com', 1, '2024-01-09 18:30:00', '2025-10-01 13:41:20'),
(3, 'subadmin', 'f925916e2754e5e03f75dd58a5733251', 'sudamin@gmail.in', 0, '2024-01-09 18:30:00', '2024-01-31 05:43:01'),
(4, 'suadmin2', 'f925916e2754e5e03f75dd58a5733251', 'sbadmin@test.com', 0, '2024-01-09 18:30:00', '2024-01-31 05:43:01');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblcategory`
--

CREATE TABLE `tblcategory` (
  `id` int(11) NOT NULL,
  `CategoryName` varchar(200) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `Is_Active` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tblcategory`
--

INSERT INTO `tblcategory` (`id`, `CategoryName`, `Description`, `PostingDate`, `UpdationDate`, `Is_Active`) VALUES
(3, 'Disporto', 'Relatório Sobre os jogos no colégio ', '2024-01-11 18:30:00', '2025-11-02 07:31:42', 1),
(5, 'Entretenimento ', 'Últimas notícias sobre o entretenimento ', '2024-01-11 18:30:00', '2025-11-02 07:32:57', 1),
(6, 'Politica', 'Tudo sobre a política ', '2024-01-11 18:30:00', '2025-11-02 07:33:35', 1),
(7, 'Marketing ', 'Tudo sobre marketing do colégio ', '2024-01-11 18:30:00', '2025-11-02 07:34:23', 1),
(8, 'COVID-19', 'COVID-19', '2024-01-11 18:30:00', '2025-10-01 21:02:11', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblcomments`
--

CREATE TABLE `tblcomments` (
  `id` int(11) NOT NULL,
  `postId` int(11) DEFAULT NULL,
  `name` varchar(120) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `comment` mediumtext DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `status` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tblcomments`
--

INSERT INTO `tblcomments` (`id`, `postId`, `name`, `email`, `comment`, `postingDate`, `status`) VALUES
(4, 14, 'Rafael Malonda', 'rafael@gmail.com', 'Amei tudo que li sobre IA', '2025-11-02 15:25:05', 1),
(5, 14, 'Rafael Malonda', 'rafael@gmail.com', 'Estamos feliz ', '2025-11-02 15:57:24', 1),
(6, 14, 'Lucas Sambo', 'lucas@gmail.com', 'Amei essa abordagem ', '2025-11-14 00:27:59', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblpages`
--

CREATE TABLE `tblpages` (
  `id` int(11) NOT NULL,
  `PageName` varchar(200) DEFAULT NULL,
  `PageTitle` mediumtext DEFAULT NULL,
  `Description` longtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tblpages`
--

INSERT INTO `tblpages` (`id`, `PageName`, `PageTitle`, `Description`, `PostingDate`, `UpdationDate`) VALUES
(1, 'aboutus', ' Portal de Notícias Do Colégio Padre Builo', 'Rua do comércio, Cabassango, junto ao Largo da República, Cabinda, Angola\r\n\r\n926 873 381\r\n\r\ncpadrebuilo@gmail.com\r\n\r\npadrebuilu.com\r\n\r\nPerfil Institucional\r\nO ISPI – Instituto Superior Politécnico Independente tem a sua sede na província da Huíla e o seu âmbito de actuação e expansão circunscreve-se à Região Académica nº VI, que integra as Províncias da Huíla e de Namibe.\r\n\r\nMissão\r\nÉ missão do ISPI, enquanto instituição de ensino superior, oferecer uma formação académica à população em geral, contribuir para a investigação científica nas áreas académicas que a caracterizam, assegurar elevados padrões de exigência em actualização constante e integrando meios inovadores, como as TIC, realizar processos de transferência de tecnologia e contribuir para o desenvolvimento socioeconómico sustentável e promover a competitividade do país.\r\n\r\nNeste sentido, e em consonância com as Políticas do MESCTI, o ISPI tem por missão o desenvolvimento de actividades de formação académica e profissional de alto nível, da investigação científica e da extensão universitária, nos domínios das ciências CTEM e não CTEM.\r\n\r\nA missão do Instituto Superior Politécnico Independente, ISPI, pode ser sintetizada em: ensino, investigação científica e extensão universitária.\r\n\r\nVisão\r\nAté 2030 e alinhando-se com o Plano Nacional de Desenvolvimento da Educação: PNDE Educar – Angola 2030, a SECRIR, SA, pretende tornar o ISPI como uma Instituição de Ensino Superior de referência na Província da Huíla e na Região Sul de Angola, assim como apostar na diversificação das áreas de negócio nas quais actua e na área geográfica que abrange actualmente.\r\n\r\nNeste sentido, o ISPI, pretende ser reconhecido como centro de referência na produção e difusão de conhecimento científico, tecnológico, artístico e cultural, comprometido com as transformações da sociedade e com a transparência organizacional, formando técnicos superiores com qualidade e de excelência, através dum ensino inovador.\r\n\r\nValores\r\nOs valores são princípios intemporais que guiam a organização e encontram-se espelhados nos comportamentos dos docentes, funcionários e colaboradores do Instituto Superior Politécnico Independente, ISPI.\r\n\r\nO ISPI, é uma instituição que se rege pelos seguintes valores:\r\n\r\nÉtica e Responsabilidade Social,\r\nQualidade,\r\nRigor,\r\nExcelência,\r\nInovação,\r\nCompromisso Social,\r\nRespeito à diversidade,\r\nCooperação,\r\nPluralismo de ideias, garantindo a liberdade de ensino.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '2024-01-14 18:30:00', '2025-11-12 08:31:11'),
(2, 'contactus', 'Detalhes de Contactos ', 'Rua do Comércio, Cabassango, junto ao Largo da República, Cabinda, Angola\r\n\r\n926 873 381\r\n\r\ncpadrebuilo@gmail.com\r\n\r\npadrebuilu.com\r\n                                                                        ', '2024-01-15 18:30:00', '2025-11-12 11:02:35');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblposts`
--

CREATE TABLE `tblposts` (
  `id` int(11) NOT NULL,
  `PostTitle` longtext DEFAULT NULL,
  `CategoryId` int(11) DEFAULT NULL,
  `SubCategoryId` int(11) DEFAULT NULL,
  `PostDetails` longtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `Is_Active` int(1) DEFAULT NULL,
  `PostUrl` mediumtext DEFAULT NULL,
  `PostImage` varchar(255) DEFAULT NULL,
  `viewCounter` int(11) DEFAULT NULL,
  `postedBy` varchar(255) DEFAULT NULL,
  `lastUpdatedBy` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tblposts`
--

INSERT INTO `tblposts` (`id`, `PostTitle`, `CategoryId`, `SubCategoryId`, `PostDetails`, `PostingDate`, `UpdationDate`, `Is_Active`, `PostUrl`, `PostImage`, `viewCounter`, `postedBy`, `lastUpdatedBy`) VALUES
(14, 'Inteligência artificial ', 5, 6, 'gssjskskks,s,,.,,,', '2025-10-02 12:36:10', '2025-11-14 00:27:59', 1, 'Inteligência-artificial-', '5496ec6ae5cfc270bbf467ce87c5a866.jpg', 24, 'admin', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblsubcategory`
--

CREATE TABLE `tblsubcategory` (
  `SubCategoryId` int(11) NOT NULL,
  `CategoryId` int(11) DEFAULT NULL,
  `Subcategory` varchar(255) DEFAULT NULL,
  `SubCatDescription` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `Is_Active` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Extraindo dados da tabela `tblsubcategory`
--

INSERT INTO `tblsubcategory` (`SubCategoryId`, `CategoryId`, `Subcategory`, `SubCatDescription`, `PostingDate`, `UpdationDate`, `Is_Active`) VALUES
(3, 5, 'Dança tradicinal da Província de Cabinda ', 'Hoje foi um dia das festividades da cidade e no colégio houve uma organização surpresa de um bom espetáculo ', '2024-01-14 18:30:00', '2025-11-02 07:36:26', 1),
(4, 3, 'Cricket', 'Cricket\r\n\r\n', '2024-01-14 18:30:00', '2024-01-31 05:48:39', 1),
(5, 3, 'Footbal', 'Footbal é uma das maiores festas do mundo muita emoção euforia ', '2024-01-14 18:30:00', '2025-11-02 07:37:20', 1),
(6, 5, 'Televisão ', 'Televisão, teatro, dança e muito mais ', '2024-01-14 18:30:00', '2025-11-02 07:38:05', 1),
(7, 6, 'National', 'National', '2024-01-14 18:30:00', '2024-01-31 05:48:39', 1),
(8, 6, 'International', 'International', '2024-01-14 18:30:00', '2025-11-02 07:30:37', 0),
(9, 7, 'India', 'India', '2024-01-14 18:30:00', '2024-01-31 05:48:39', 1),
(10, 8, 'Vaccination', 'Vaccination', '2024-01-14 18:30:00', '2025-11-02 07:30:35', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblteam`
--

CREATE TABLE `tblteam` (
  `id` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Position` varchar(255) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `Facebook` varchar(255) DEFAULT NULL,
  `Twitter` varchar(255) DEFAULT NULL,
  `Instagram` varchar(255) DEFAULT NULL,
  `Linkedin` varchar(255) DEFAULT NULL,
  `Is_Active` tinyint(1) DEFAULT 1,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tblteam`
--

INSERT INTO `tblteam` (`id`, `Name`, `Position`, `Image`, `Facebook`, `Twitter`, `Instagram`, `Linkedin`, `Is_Active`, `PostingDate`, `UpdationDate`) VALUES
(3, 'Padre Carlos Gime', 'CEO- Fundador ', './team_images/1db06de14a98d585c3914339bbeb5747.png', 'carlos.com', '', '', '', 1, '2025-11-02 15:07:18', NULL),
(4, 'Pascoal Chincocolo', 'Chefe Administrativo ', './team_images/ea03606f30005e306d604c35bb1769ce.png', 'pascola', 'eu', '', '', 1, '2025-11-12 11:04:42', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `tblusers`
--

CREATE TABLE `tblusers` (
  `userId` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `emailId` varchar(255) DEFAULT NULL,
  `conatctNo` bigint(11) DEFAULT NULL,
  `address` mediumtext DEFAULT NULL,
  `regDate` int(11) DEFAULT NULL,
  `isActive` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `comentarios_cursos`
--
ALTER TABLE `comentarios_cursos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Índices para tabela `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `AdminUserName` (`AdminUserName`);

--
-- Índices para tabela `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `tblcomments`
--
ALTER TABLE `tblcomments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `postId` (`postId`);

--
-- Índices para tabela `tblpages`
--
ALTER TABLE `tblpages`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `tblposts`
--
ALTER TABLE `tblposts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `postcatid` (`CategoryId`),
  ADD KEY `postsucatid` (`SubCategoryId`),
  ADD KEY `subadmin` (`postedBy`);

--
-- Índices para tabela `tblsubcategory`
--
ALTER TABLE `tblsubcategory`
  ADD PRIMARY KEY (`SubCategoryId`),
  ADD KEY `catid` (`CategoryId`);

--
-- Índices para tabela `tblteam`
--
ALTER TABLE `tblteam`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`userId`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comentarios_cursos`
--
ALTER TABLE `comentarios_cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `tblcomments`
--
ALTER TABLE `tblcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tblpages`
--
ALTER TABLE `tblpages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `tblposts`
--
ALTER TABLE `tblposts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `tblsubcategory`
--
ALTER TABLE `tblsubcategory`
  MODIFY `SubCategoryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `tblteam`
--
ALTER TABLE `tblteam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `comentarios_cursos`
--
ALTER TABLE `comentarios_cursos`
  ADD CONSTRAINT `comentarios_cursos_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `tblcomments`
--
ALTER TABLE `tblcomments`
  ADD CONSTRAINT `pid` FOREIGN KEY (`postId`) REFERENCES `tblposts` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `tblposts`
--
ALTER TABLE `tblposts`
  ADD CONSTRAINT `postcatid` FOREIGN KEY (`CategoryId`) REFERENCES `tblcategory` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `postsucatid` FOREIGN KEY (`SubCategoryId`) REFERENCES `tblsubcategory` (`SubCategoryId`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `subadmin` FOREIGN KEY (`postedBy`) REFERENCES `tbladmin` (`AdminUserName`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `tblsubcategory`
--
ALTER TABLE `tblsubcategory`
  ADD CONSTRAINT `catid` FOREIGN KEY (`CategoryId`) REFERENCES `tblcategory` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
