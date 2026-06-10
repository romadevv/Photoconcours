-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 04 juin 2026 à 14:39
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sae-c7`
--

-- --------------------------------------------------------

--
-- Structure de la table `photos`
--

CREATE TABLE `photos` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `description` tinytext NOT NULL,
  `file_path` varchar(128) NOT NULL,
  `upload_date` datetime NOT NULL,
  `title` varchar(128) NOT NULL,
  `moyenne` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `photos`
--

INSERT INTO `photos` (`id`, `author_id`, `description`, `file_path`, `upload_date`, `title`, `moyenne`) VALUES
(1, 1, 'Beautiful', 'public/media/images/aline_nature.jpg', '2023-05-23 09:26:07', 'nature', 3.33333),
(2, 1, 'Superbe', 'public/media/images/aline_fantasy.jpg', '2023-05-23 09:27:01', 'fantasy', 4),
(3, 1, 'Chouette!', 'public/media/images/aline_chouette.jpg', '2023-05-23 09:28:37', 'chouette', 3.5),
(4, 4, 'Que de fleurs', 'public/media/images/jean_fleurs.jpg', '2023-05-27 15:51:33', 'fleurs', 4.5),
(5, 3, 'Une route', 'public/media/images/jacques_route.jpg', '2023-05-27 19:34:59', 'route', 4),
(6, 4, 'Photo de Man Ray', 'public/media/images/jean_Larmes.jpg', '2023-05-27 21:07:19', 'Larmes', 3),
(7, 5, 'pomme sur fond noir', 'public/media/images/p_pomme.jpg', '2024-03-23 19:51:17', 'pomme', 4);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `alias` varchar(30) NOT NULL,
  `email` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `alias`, `email`, `password`) VALUES
(1, 'aline', 'al@gmail.com', 'a'),
(2, 'aline2', 'a@a', 'a'),
(3, 'jacques', 'j@j.com', 'j'),
(4, 'jean', 'jean@gmail.com', 'j'),
(5, 'p', 'p@p', 'p'),
(10, 'serkan', 'serk@an', '$2y$10$Xw8Vt69oD9fEpsNVkErObeTRWdr3z5vSDEomWdpxwQH1tUucJogWm'),
(11, 'mmi', 'mmi@mmi', '$2y$10$Q5Gc7CMjIT7DhsdnAMolSeSZlS3P7uArI2mWfEHGiSqZPc3broXWm'),
(12, 'admin', 'a@a', '$2y$10$Fhn4sunvXXBbLtfhmFZLrunxKIz/QMVi0N8TqaZ6oqx5fwAeIA5oO');

-- --------------------------------------------------------

--
-- Structure de la table `votes`
--

CREATE TABLE `votes` (
  `photo_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `grade` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `votes`
--

INSERT INTO `votes` (`photo_id`, `user_id`, `grade`) VALUES
(1, 1, 3),
(1, 2, 3),
(1, 10, 4),
(2, 2, 3),
(2, 10, 5),
(3, 2, 3),
(3, 10, 4),
(4, 2, 4),
(4, 10, 5),
(5, 2, 5),
(5, 10, 3),
(6, 2, 1),
(6, 10, 5),
(7, 2, 4),
(7, 10, 4);

--
-- Déclencheurs `votes`
--
DELIMITER $$
CREATE TRIGGER `update_moyenne` AFTER INSERT ON `votes` FOR EACH ROW UPDATE photos 
SET moyenne = (SELECT AVG(grade) FROM votes WHERE photo_id = NEW.photo_id)
WHERE id = NEW.photo_id
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_moyenne_delete` AFTER DELETE ON `votes` FOR EACH ROW UPDATE photos 
SET moyenne = (SELECT AVG(grade) FROM votes WHERE photo_id = OLD.photo_id)
WHERE id = OLD.photo_id
$$
DELIMITER ;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_photos_author` (`author_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`photo_id`,`user_id`),
  ADD KEY `fk_votes_user` (`user_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `fk_photos_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_votes_photo` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`id`),
  ADD CONSTRAINT `fk_votes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
