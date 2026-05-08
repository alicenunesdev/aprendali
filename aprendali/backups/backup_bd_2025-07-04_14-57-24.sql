mysqldump: [Warning] Using a password on the command line interface can be insecure.
-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: localhost    Database: aprendali
-- ------------------------------------------------------
-- Server version	8.0.41

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `aluno_cursos`
--

DROP TABLE IF EXISTS `aluno_cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aluno_cursos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aluno_id` int NOT NULL,
  `curso_id` int NOT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `data_liberacao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_aluno_curso` (`aluno_id`,`curso_id`),
  KEY `fk_aluno_cursos_aluno` (`aluno_id`),
  KEY `fk_aluno_cursos_curso` (`curso_id`),
  KEY `idx_aluno_cursos_ativo` (`ativo`),
  CONSTRAINT `fk_aluno_cursos_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_aluno_cursos_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aluno_cursos`
--

LOCK TABLES `aluno_cursos` WRITE;
/*!40000 ALTER TABLE `aluno_cursos` DISABLE KEYS */;
INSERT INTO `aluno_cursos` VALUES (4,6,3,1,'2025-06-30 16:02:11'),(8,12,3,1,'2025-06-30 16:11:03'),(9,13,2,1,'2025-06-30 16:15:56'),(11,14,2,1,'2025-06-30 16:49:29');
/*!40000 ALTER TABLE `aluno_cursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cursos`
--

DROP TABLE IF EXISTS `cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cursos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `materias` text,
  `professor_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_cursos_professor` (`professor_id`),
  CONSTRAINT `fk_cursos_professor` FOREIGN KEY (`professor_id`) REFERENCES `usuario` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cursos`
--

LOCK TABLES `cursos` WRITE;
/*!40000 ALTER TABLE `cursos` DISABLE KEYS */;
INSERT INTO `cursos` VALUES (2,'CBMERJ',1,'[\"Português\",\"Matemárica\"]',1),(3,'Sargento Músico',1,'[\"Teoria Musical\"]',5);
/*!40000 ALTER TABLE `cursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historico_backup`
--

DROP TABLE IF EXISTS `historico_backup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historico_backup` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `tamanho` varchar(50) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `data` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `arquivo` (`arquivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historico_backup`
--

LOCK TABLES `historico_backup` WRITE;
/*!40000 ALTER TABLE `historico_backup` DISABLE KEYS */;
/*!40000 ALTER TABLE `historico_backup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materias`
--

DROP TABLE IF EXISTS `materias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `topico` varchar(255) DEFAULT NULL,
  `tipo` enum('pdf','video') NOT NULL,
  `conteudo` text NOT NULL,
  `curso_id` int NOT NULL,
  `professor_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_materias_curso` (`curso_id`),
  KEY `fk_materias_professor` (`professor_id`),
  CONSTRAINT `fk_materias_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`),
  CONSTRAINT `fk_materias_professor` FOREIGN KEY (`professor_id`) REFERENCES `usuario` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materias`
--

LOCK TABLES `materias` WRITE;
/*!40000 ALTER TABLE `materias` DISABLE KEYS */;
INSERT INTO `materias` VALUES (6,'Matemática','Lógica','video','https://www.youtube.com/watch?v=urJ41zJMquk&pp=ygURbWF0ZW1hdGljYSBjYm1lcmo%3D',2,NULL),(8,'transcrição musical','transcrição musical','video','https://www.youtube.com/watch?v=qeaBczSwje8',3,NULL),(9,'Série Harmonica','Série Harmonica','video','https://youtu.be/4vS4nqR4_yI',3,NULL),(11,'matematica avançada','teste','pdf','uploads/Apostila CBMERJ.pdf',2,NULL),(16,'Português','Apostila','pdf','https://drive.google.com/file/d/1gnoT0BlHCaufZnU5AtDayIv5Z12e_4QE/view?usp=sharing',2,NULL);
/*!40000 ALTER TABLE `materias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materias_concluidas`
--

DROP TABLE IF EXISTS `materias_concluidas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materias_concluidas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `materia_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materias_concluidas`
--

LOCK TABLES `materias_concluidas` WRITE;
/*!40000 ALTER TABLE `materias_concluidas` DISABLE KEYS */;
INSERT INTO `materias_concluidas` VALUES (1,1,4),(2,1,6),(3,1,8),(4,1,9),(6,1,10),(8,1,11),(10,1,16);
/*!40000 ALTER TABLE `materias_concluidas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questoes`
--

DROP TABLE IF EXISTS `questoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `questoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `materia` varchar(100) DEFAULT NULL,
  `dificuldade` varchar(20) DEFAULT NULL,
  `pergunta` text,
  `resposta_A` text,
  `resposta_B` text,
  `resposta_C` text,
  `resposta_D` text,
  `resposta_correta` char(1) DEFAULT NULL,
  `descricao` text,
  `criado_em` date DEFAULT (curdate()),
  `curso_id` int NOT NULL,
  `professor_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_questoes_professor` (`professor_id`),
  KEY `idx_questoes_materia` (`materia`),
  KEY `idx_questoes_curso_id` (`curso_id`),
  KEY `idx_questoes_dificuldade` (`dificuldade`),
  CONSTRAINT `fk_questoes_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_questoes_professor` FOREIGN KEY (`professor_id`) REFERENCES `usuario` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questoes`
--

LOCK TABLES `questoes` WRITE;
/*!40000 ALTER TABLE `questoes` DISABLE KEYS */;
INSERT INTO `questoes` VALUES (9,NULL,'Média','Questão (CFN 2021 – Sargento Músico)\r\n“De acordo com o professor Bohumil Med, o conjunto de sons que acompanham um som fundamental chama–se série harmônica. Logo, se o som gerador for a nota LÁ, qual será o 5º harmônico e quais serão os intervalos formados entre o 3º e 4º harmônicos e entre o 5º e 6º harmônicos, respectivamente?”','Dó, 4ª justa e 3ª menor.','Lá, 3ª maior e 2ª maior.','… (demais omitidas)','Si, 2ª maior e 5ª maior.','A',' Dó, 4ª justa e 3ª menor ','2025-07-01',3,5),(10,NULL,'Fácil','(IDECAN – 2024 – PM‑ES) - Aritmética e Raciocínio Lógico \r\nEnunciado: Ricardo distribui todos os gibis de sua coleção entre quatro sobrinhos. Após a divisão igualitária, sobraram 3 gibis. Em seguida, cada sobrinho deu 4 gibis a um mesmo amigo, que ficou com exatamente a mesma quantidade que cada sobrinho. O total de gibis que Ricardo possuía originalmente era:\r\n','80','67','83','64','C','83 gibis','2025-07-01',2,6),(11,'Português','Fácil','[CBMERJ - IDECAN 2022] Assinale a alternativa em que todas as palavras estão corretamente acentuadas.','heroico, hífen, juiz','heróico, hifen, juiz','heróico, hífen, juíz','heroico, hífen, juíz','A','A forma correta segue as regras atuais do Acordo Ortográfico.','2025-07-01',2,NULL),(12,'Matemática','Média','[CBMERJ - IDECAN 2021] Em uma progressão aritmética (PA), o primeiro termo é 5 e a razão é 3. Qual é o 10º termo?','30','32','35','27','C','Fórmula do n-ésimo termo: an = a1 + (n-1)r → 5 + (10-1)*3 = 5 + 27 = 32.','2025-07-01',2,NULL),(13,'Raciocínio Lógico','Difícil','[CBMERJ - IDECAN 2023] Se João é mais alto que Pedro, e Pedro é mais alto que Carlos, então:','João é mais baixo que Carlos.','Carlos é mais alto que João.','João é mais alto que Carlos.','Pedro é mais alto que João.','C','Utiliza-se a lógica de transitividade: João > Pedro > Carlos ⇒ João > Carlos.','2025-07-01',2,NULL),(14,'Teoria Musical','Fácil','[CBMERJ - Sargento Músico - IDECAN 2022] Qual das alternativas apresenta somente escalas maiores?','Ré maior, Fá maior, Si maior','Lá menor, Ré maior, Mi menor','Sol maior, Dó menor, Si maior','Lá maior, Ré menor, Fá menor','A','As escalas Ré, Fá e Si são maiores. As demais envolvem escalas menores.','2025-07-01',3,NULL),(15,'Teoria Musical','Média','[CBMERJ - Sargento Músico - IDECAN 2021] Um intervalo de terça menor corresponde a:','3 semitons','4 semitons','5 semitons','2 semitons','A','A terça menor possui 3 semitons, diferentemente da terça maior (4 semitons).','2025-07-01',3,NULL),(16,'Teoria Musical','Média','[CBMERJ - Sargento Músico - IDECAN 2023] Em um compasso 6/8, qual das afirmações é correta?','É um compasso quaternário simples','É um compasso binário composto','É um compasso ternário simples','É um compasso duplo composto','B','No compasso 6/8 há 2 tempos por compasso, subdivididos em 3 colcheias (binário composto).','2025-07-01',3,NULL),(17,'Teoria Musical','Difícil','[CBMERJ - Sargento Músico - IDECAN 2022] A armadura de clave com três sustenidos representa qual tonalidade?','Lá maior ou Fá# menor','Re maior ou Si menor','Mi maior ou Dó# menor','Si maior ou Sol# menor','A','A armadura com três sustenidos (F#, C#, G#) corresponde a Lá maior ou Fá# menor.','2025-07-01',3,NULL),(18,'História da Música','Fácil','[CBMERJ - Sargento Músico - IDECAN 2021] Quem é considerado o pai da sinfonia clássica?','Wolfgang Amadeus Mozart','Johann Sebastian Bach','Joseph Haydn','Ludwig van Beethoven','C','Joseph Haydn é amplamente reconhecido como o “pai da sinfonia” e do quarteto de cordas.','2025-07-01',3,NULL);
/*!40000 ALTER TABLE `questoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessoes_ativas`
--

DROP TABLE IF EXISTS `sessoes_ativas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessoes_ativas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `session_id` varchar(128) NOT NULL,
  `usuario_id` int NOT NULL,
  `usuario_nome` varchar(100) DEFAULT NULL,
  `usuario_login` varchar(50) DEFAULT NULL,
  `usuario_email` varchar(150) DEFAULT NULL,
  `usuario_perfil` enum('admin','aluno','professor') DEFAULT NULL,
  `browser_fingerprint` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agente` text,
  `data_login` datetime DEFAULT CURRENT_TIMESTAMP,
  `data_ultima_atividade` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ativo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_id` (`session_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `sessoes_ativas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessoes_ativas`
--

LOCK TABLES `sessoes_ativas` WRITE;
/*!40000 ALTER TABLE `sessoes_ativas` DISABLE KEYS */;
INSERT INTO `sessoes_ativas` VALUES (1,'3lmrgm0qv5luf9gg13gg6hdia1',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 12:41:38','2025-06-25 12:43:31',0),(2,'ngle6rc5nhjkas3lfb7kveq6uf',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 12:43:43','2025-06-25 12:44:12',0),(3,'4obr3t249ks0mc2irbo3teirob',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:28:04','2025-06-25 13:38:03',0),(4,'hlga6v3mq0r991san5oa1vdm85',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:38:03','2025-06-25 13:43:53',0),(5,'jg5fif4rqgqbam2i47uqn4t713',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:43:53','2025-06-25 13:44:33',0),(7,'cbksqkksgigqok0ias61a5kj28',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:45:53','2025-06-25 13:49:27',0),(8,'j0kdp7l20v6dv39pud6hur1m9j',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:49:33','2025-06-25 13:53:53',0),(9,'a7ssu0lsum78trs40ti770mv6a',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 13:53:57','2025-06-25 13:54:54',0),(11,'cfo932p31b4plsqp9j8ctl1ccv',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 15:27:49','2025-06-25 15:27:54',0),(13,'4v26i40a4t61jop795kqj9fm3s',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 15:30:53','2025-06-25 15:50:18',0),(14,'c2ee6beea830h7icrjajjgelvs',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 15:50:32','2025-06-25 16:15:47',0),(15,'6bdehc6ss4u7rd4mae8npj1c2l',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 16:16:18','2025-06-25 16:19:21',0),(17,'pln9r4r2ekgekheu44mp51dfik',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 16:20:04','2025-06-25 17:46:32',0),(18,'uofldstfd4g8lmnfc0v6gmc97f',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-25 17:46:42','2025-06-25 21:41:33',0),(19,'b1o7t40kh3ele2oil589eqpp63',1,'Admin Teste','admin','admin@teste.com','admin','0dc764070912cb4676648352f037a43542ef3991c08bae0e0a7d9884a60e98cc','45.226.117.127','Mozilla/5.0 (iPhone; CPU iPhone OS 18_1_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/137.0.7151.107 Mobile/15E148 Safari/604.1','2025-06-25 21:41:33','2025-06-26 14:52:59',0),(20,'t53uce0dmlipt6nrgqc2bup7dt',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-26 14:53:04','2025-06-27 09:46:10',0),(21,'tsgsga2pcunump6v3ps8j9cmek',1,'Admin Teste','admin','admin@teste.com','admin','b4a21ed0724e59138c13c31020939227facaaf3001df4da5e52a9286c0dbbf6c','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','2025-06-27 09:46:42','2025-06-30 10:53:18',0),(22,'qqd5qqsb3jpa72mk213smo0uug',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 10:53:18','2025-06-30 12:31:36',0),(23,'3q03c8aq2gvstpf44r5ccgrrh1',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 12:31:41','2025-06-30 12:31:51',0),(24,'pjr9ebf92pv3kv5epv7ni4nbbh',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 12:31:58','2025-06-30 12:32:43',0),(25,'s76nali6hf0aj5bklma1fgn76t',6,'alice','alicinha','alice@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 12:32:48','2025-06-30 12:33:02',0),(26,'hcajrhdco8oq2a9em9qfaor139',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 12:33:16','2025-06-30 12:47:28',0),(27,'8pmgi7acq2mllqh26d3elrustb',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 12:47:38','2025-06-30 13:05:36',0),(28,'e8r0b4afc8oe1m9o3q82fncja6',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 13:05:42','2025-06-30 13:11:58',0),(30,'79rpn5lq247n61snq3h21rl5er',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 13:14:59','2025-06-30 13:23:17',0),(32,'ih2bg1va4101hmiklh6gce3ru0',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 13:33:22','2025-06-30 13:33:44',0),(33,'t1v9as62cl9js3vmriacjsjsdr',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 13:33:52','2025-06-30 13:41:09',0),(35,'tuvsu4uu42rn6tnbhah1nibf8u',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 13:44:41','2025-06-30 14:22:05',0),(36,'62tv3gh9v53vv9hn13j8fbu8i5',6,'alice','alicinha','alice@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 14:22:19','2025-06-30 14:25:22',0),(37,'la3euiu0m53l3ne71sunn9i0re',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 14:25:39','2025-06-30 15:56:14',0),(38,'c64954dptfkju07md3sccvo0e9',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 15:57:00','2025-06-30 16:05:24',0),(39,'56c5sr2d52mala1e6eeduunac9',6,'alice','alicinha','alice@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:05:38','2025-06-30 16:06:09',0),(40,'qlfq5g6b6kpmc04ouavo1d8s3s',12,'teste3','teste3','teste3@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:06:21','2025-06-30 16:06:57',0),(41,'7427ttluij5vgdl5c4mfttsihr',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:07:05','2025-06-30 16:11:07',0),(42,'2lic43k1vurt6pqi01js5c6mu6',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:11:32','2025-06-30 16:46:18',0),(43,'kumck52ceh44tsciatdp2cpnsd',14,'Laercio Silveira','laercio','laercio@teste.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:46:23','2025-06-30 16:46:45',0),(44,'idto57qrjn10ta8kulrvmj2bcm',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:46:51','2025-06-30 16:47:36',0),(45,'al6k1pv3f65bptj8i44vvpffe7',6,'alice','alicinha','alice@gmail.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:47:53','2025-06-30 16:48:12',0),(46,'n6gm1kbpp0e2fstmpkar0ou19e',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:48:21','2025-06-30 16:49:32',0),(47,'jkqvm0ci3m4ju6mmkaofm4d0uj',14,'Laercio Silveira','laercio','laercio@teste.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-06-30 16:49:39','2025-07-01 11:28:40',0),(48,'l4rl66v0hpu82linjpotjatvhr',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 08:49:36','2025-07-01 09:49:43',0),(49,'6nsl8bj2ls7l0ia54la475pf76',1,'Admin Teste','admin','admin@teste.com','admin','736357d05d01fc4e8f96dfe240061ad6ad7db6d207361cafc6dea2256037f621','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0','2025-07-01 09:49:43','2025-07-01 10:15:16',0),(50,'ev8vartte9ipii9ho8saeq0ibo',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 10:15:16','2025-07-01 10:20:48',0),(51,'e5a57k7v5la8uljhe5b4ft7gva',12,'teste3','teste3','teste3@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 10:21:22','2025-07-01 10:26:56',0),(52,'cqbg28l88grtl2n8dmbr7ndb4n',12,'teste3','teste3','teste3@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 10:27:02','2025-07-01 10:43:54',0),(53,'nludng68ofm0f3ktl6ecr93p1g',12,'teste3','teste3','teste3@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 10:44:00','2025-07-01 11:01:28',0),(54,'c6a4usr6ff7cotagn724o7tp0s',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:01:41','2025-07-01 11:26:51',0),(55,'80m74o0eqm2ocvoobclpk03dnt',6,'alice','alicinha','alice@gmail.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:27:21','2025-07-01 11:28:24',0),(56,'rip69nflj1hljd828k5nuub8ep',14,'Laercio Silveira','laercio','laercio@teste.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:28:40','2025-07-01 11:32:23',0),(57,'rukb0ppuna71iegpa935cpfqm3',12,'teste3','teste3','teste3@gmail.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:32:27','2025-07-01 11:39:14',0),(58,'eaqvho7i1c6taam2hs1184iq05',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:39:32','2025-07-01 11:40:06',0),(59,'gihdk3kasrt7fa5c3fl76srkq0',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:40:18','2025-07-01 11:42:02',0),(60,'e8f9fb3p8ubofahjalcfut7ge1',14,'Laercio Silveira','laercio','laercio@teste.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:42:10','2025-07-01 11:45:55',0),(61,'c8scv6hebcbtbmcfvd44a1a30c',6,'alice','alicinha','alice@gmail.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 11:46:02','2025-07-01 12:36:10',0),(62,'c10ceqmp50qpcm5a5fcrr5tk70',5,'Jorgee Rafael','Jorgee','jorge@gmai.com','professor','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 12:36:29','2025-07-01 12:37:16',0),(63,'o2k3hqgradmgu361f3hsm441el',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 12:37:21','2025-07-01 15:25:22',0),(64,'p0bh8upn60mp4hfum23n213527',14,'Laercio Silveira','laercio','laercio@teste.com','aluno','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-01 15:25:28','2025-07-01 15:25:28',1),(65,'6cd725irsvcgotjv7jomf6snnj',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-02 12:53:22','2025-07-02 14:13:51',0),(66,'m1ptgb64lm2l2pgq6f5drjd13c',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-02 14:13:51','2025-07-02 15:30:43',0),(67,'efadvt28hs7r33r4jm6dnmk2r4',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-02 15:30:43','2025-07-04 09:43:34',0),(68,'vek8l3n60ekivsr9qk4594j5d8',1,'Admin Teste','admin','admin@teste.com','admin','9559d1e35f81d5056027cc076b5180ea0a8606127d56fdf2f861c9185cc17cb7','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-07-04 09:43:34','2025-07-04 09:43:34',1);
/*!40000 ALTER TABLE `sessoes_ativas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','aluno','professor') DEFAULT 'aluno',
  `professor_id` int DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP,
  `data_ultimo_login` datetime DEFAULT NULL,
  `curso_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `usuario` (`usuario`),
  KEY `fk_usuario_professor` (`professor_id`),
  CONSTRAINT `fk_usuario_professor` FOREIGN KEY (`professor_id`) REFERENCES `usuario` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,'Admin Teste','admin@teste.com','admin','admin123','admin',1,1,'2025-06-25 12:30:46',NULL,NULL),(5,'Jorgee Rafael','jorge@gmai.com','Jorgee','123123','professor',5,1,'2025-06-30 12:31:28',NULL,NULL),(6,'alice','alice@gmail.com','alicinha','alice123','professor',1,1,'2025-06-30 12:32:21',NULL,2),(7,'Professor Teste','professor@teste.com','professor','prof123','professor',NULL,1,'2025-06-30 12:52:04',NULL,NULL),(12,'teste3','teste3@gmail.com','teste3','teste3','aluno',5,1,'2025-06-30 16:04:08',NULL,3),(13,'teste4','teste4@gmail.com','teste4','teste4','aluno',NULL,1,'2025-06-30 16:15:25',NULL,2),(14,'Laercio Silveira','laercio@teste.com','laercio','lala123','aluno',1,1,'2025-06-30 16:46:14',NULL,2);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'aprendali'
--
/*!50003 DROP PROCEDURE IF EXISTS `LimparSessoesExpiradas` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `LimparSessoesExpiradas`()
BEGIN
    DELETE FROM sessoes 
    WHERE data_expiracao < NOW() OR ativo = FALSE;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `ResetarTentativasLogin` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `ResetarTentativasLogin`(IN user_email VARCHAR(150))
BEGIN
    UPDATE usuarios 
    SET tentativas_login = 0, bloqueado_ate = NULL 
    WHERE email = user_email;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-04 11:57:24
