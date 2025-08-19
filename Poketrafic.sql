-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mer. 15 mai 2024 à 16:12
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `Poketrafic`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonnement`
--

CREATE TABLE `abonnement` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `vendeur_id` int(11) DEFAULT NULL,
  `date_abonnement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `abonnement`
--

INSERT INTO `abonnement` (`id`, `utilisateur_id`, `vendeur_id`, `date_abonnement`) VALUES
(2, 20, 20, '2024-05-08 00:58:54'),
(3, 20, 18, '2024-05-08 00:59:32'),
(4, 18, 18, '2024-05-09 09:50:53');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

CREATE TABLE `commentaire` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `avis` int(11) DEFAULT NULL,
  `media` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentaire`
--

INSERT INTO `commentaire` (`id`, `produit_id`, `utilisateur_id`, `date_publication`, `contenu`, `avis`, `media`) VALUES
(109, 10, 12, '2024-04-30', 'chouette produit', 5, '10.png'),
(110, 10, 12, '2024-04-30', 'pas ouf', 2, '10.png'),
(139, 10, 12, '2024-04-30', 'm\'a sauvé la vie plus d\'une fois ', 5, NULL),
(141, 1, 18, '2024-04-30', 'Je préfére nagé dans en vomis en regrardant Ciryl Hanonoa', 1, '140.png'),
(142, 1, 18, '2024-04-30', 'fafqfqf', 3, '142.png'),
(143, 1, 18, '2024-04-30', 'fqfqfq', 3, '143.png'),
(144, 1, 18, '2024-05-05', 'ffqsfq', 5, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commentaire_pv`
--

CREATE TABLE `commentaire_pv` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `avis` int(11) DEFAULT NULL,
  `media` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentaire_pv`
--

INSERT INTO `commentaire_pv` (`id`, `produit_id`, `utilisateur_id`, `date_publication`, `contenu`, `avis`, `media`) VALUES
(146, 2, 20, '2024-05-02', 'coucou xD', 3, NULL),
(147, 2, 20, '2024-05-02', 'esfesffes', 1, '147.png');

-- --------------------------------------------------------

--
-- Structure de la table `historique`
--

CREATE TABLE `historique` (
  `id` int(11) NOT NULL,
  `date_achat` date NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique`
--

INSERT INTO `historique` (`id`, `date_achat`, `utilisateur_id`, `produit_id`, `quantite`, `prix`) VALUES
(1, '2024-04-21', 12, 2, 2, 100.00),
(2, '2024-04-21', 12, 10, 24, 300.00),
(3, '2024-04-21', 12, 2, 4, 100.00),
(4, '2024-04-21', 16, 2, 4, 100.00),
(5, '2024-04-21', 16, 5, 80, 9800.00),
(6, '2024-04-21', 16, 2, 1, 100.00),
(7, '2024-04-21', 16, 10, 4, 300.00),
(8, '2024-04-21', 16, 11, 75, 1000.00),
(9, '2024-04-30', 18, 10, 3, 300.00),
(10, '2024-04-30', 18, 1, 1, 1500.00),
(11, '2024-04-30', 18, 2, 0, 100.00),
(12, '2024-04-30', 18, 2, 0, 100.00),
(13, '2024-04-30', 18, 16, 0, 500000.00),
(14, '2024-04-30', 18, 1, 1, 1500.00),
(15, '2024-05-05', 18, 10, 1, 300.00),
(16, '2024-05-05', 18, 1, 0, 1500.00),
(17, '2024-05-05', 18, 10, 1, 300.00),
(18, '2024-05-09', 18, 17, 1, 4.00),
(19, '2024-05-09', 18, 17, 1, 4.00),
(20, '2024-05-09', 18, 16, 1, 500000.00),
(21, '2024-05-09', 18, 16, 1, 0.00);

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

CREATE TABLE `inscription` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_de_naissance` date DEFAULT NULL,
  `pokedollar` int(11) DEFAULT NULL,
  `administrateur` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscription`
--

INSERT INTO `inscription` (`id`, `nom`, `email`, `mot_de_passe`, `date_de_naissance`, `pokedollar`, `administrateur`) VALUES
(1, 'Pokémarket', 'sucre@gmail.com', '$2y$10$uEVrj8r70mMxqKlXeLXF7uMzXvSiy/u8bkBvw.Zjzsq1/Ae0do886', '2024-04-03', 3600, 1),
(15, 'smarti', 'sucre@gmail.com', '$2y$10$Q0QCR1JA5mKSQlun.nLCfetFlgatEa2vftSd.S8TVJ4Ql1ds4XJgW', '2024-04-17', NULL, 0),
(16, 'Concombre', 'ff@gmail.com', '$2y$10$sulIQV4F7ucTga1AlqVmMOOdueoi/XJAxPL2btM8.cKO.5y9Cuwr6', '2024-04-04', 4139300, 0),
(17, 'a', 'dsqd@gmail.com', '$2y$10$CsZ5KrExsLd.6t9VPqzipuvEB/QWC8R5mqbLSU0J3I1ie/bXipOw2', '2024-04-10', NULL, 0),
(18, 'r', 'fsfs@gmail.com', '$2y$10$lyvoVCuKsXUD7zDM2mLVAOX5I9Zdov/b4maVqx9nXBgjXAxIijjjC', '2024-04-10', 9376, 1),
(19, 'e', 'eiqffqf@gmail.com', '$2y$10$AO6JEo0aMrKUXCrf75jprerkNE8/r9QiHoJiaDfO6BipXLwfTn.iO', '2024-05-05', NULL, 0);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `date_envoi` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `message`, `nom`, `date_envoi`) VALUES
(1, 'Nouvelle notification...', 'Utilisateur1', '2024-05-08');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`id`, `utilisateur_id`, `produit_id`, `quantite`) VALUES
(35, 11, 5, 9),
(36, 12, 2, 1),
(37, 12, 3, 12),
(38, 15, 8, -9),
(39, 15, 8, 43),
(40, 15, 4, 5),
(41, 15, 4, 1),
(42, 15, 4, 19),
(61, 18, 16, 17);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT '',
  `prix` decimal(10,2) NOT NULL DEFAULT 100.00,
  `nombre_achat` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT '',
  `date_ajout` datetime NOT NULL DEFAULT current_timestamp(),
  `stockage` int(11) NOT NULL DEFAULT 100,
  `regional` tinyint(1) NOT NULL DEFAULT 0,
  `categorie` varchar(255) NOT NULL DEFAULT '',
  `contrebande` tinyint(1) DEFAULT 0,
  `utilisateur_id` int(11) DEFAULT NULL,
  `unlimited` tinyint(1) DEFAULT 1,
  `date_limite` datetime DEFAULT NULL,
  `pourcentage_promo` decimal(5,2) DEFAULT 0.00 CHECK (`pourcentage_promo` >= 0 and `pourcentage_promo` <= 100),
  `date_limite_promo` datetime DEFAULT NULL
) ;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `image`, `prix`, `nombre_achat`, `description`, `date_ajout`, `stockage`, `regional`, `categorie`, `contrebande`, `utilisateur_id`, `unlimited`, `date_limite`, `pourcentage_promo`, `date_limite_promo`) VALUES
(1, 'Rappel', 'rappel.png', 1500.00, 2, 'Un médicament qui ranime un Pokémon K.O. et restaure la moitié de ses PV max.', '2024-04-16 07:25:34', 53, 0, 'Médicaments', 0, 1, 1, NULL, 0.00, NULL),
(2, 'Poké Ball', 'pokeball.png', 100.00, 5, 'Un objet semblable à une capsule, qui capture les Pokémon sauvages. Il suffit pour cela de le lancer comme une balle.', '2024-04-16 07:45:38', 395, 0, 'Balls', 0, 1, 1, NULL, 0.00, NULL),
(3, 'Attaque +', 'attaque+.png', 875.00, 0, 'Augmente beaucoup l\'Attaque pendant un combat.', '2024-04-16 07:46:36', 100, 1, 'Objets de combat', 0, 1, 1, NULL, 0.00, NULL),
(4, 'Boîte Jetons', 'boite_jetons.png', 20000.00, 0, 'Une boîte pour conserver les Jetons obtenus au Casino.', '2024-04-16 07:47:09', 30, 1, 'Utilitaire', 0, 1, 1, NULL, 0.00, NULL),
(5, 'Calcium', 'calcium.png', 9800.00, 80, 'Une boisson très nutritive qui augmente l\'Attaque Spéciale de base d\'un Pokémon.', '2024-04-16 07:47:54', 0, 0, 'Médicaments', 0, 1, 1, NULL, 0.00, NULL),
(6, 'Canne', 'canne.png', 5500.00, 0, 'Canne pour pêcher des Pokémon sauvages dans l\'eau.', '2024-04-16 07:48:19', 20, 0, 'Utilitaire', 0, 1, 1, NULL, 0.00, NULL),
(7, 'Corde Sortie', 'corde_sortie.png', 550.00, 0, 'Une corde longue et solide permettant de sortir rapidement d\'une cave ou d\'un souterrain.', '2024-04-16 07:48:52', 260, 0, 'Utilitaire', 0, 1, 1, NULL, 0.00, NULL),
(8, 'Pierre Feu', 'pierre_feu.png', 20000.00, 0, 'Une pierre étrange qui fait évoluer certaines espèces de Pokémon. Elle est jaune et orange.', '2024-04-16 07:49:24', 55, 1, 'Pierre', 0, 1, 1, NULL, 0.00, NULL),
(9, 'Pierre Foudre', 'pierre_foudre.png', 20000.00, 0, 'Une pierre étrange qui fait évoluer certaines espèces de Pokémon. Un éclair est dessiné dessus.', '2024-04-16 07:49:43', 55, 1, 'Pierre', 0, 1, 1, NULL, 0.00, NULL),
(10, 'Potion', 'potion.png', 300.00, 9, 'Un spray qui soigne les blessures. Permet de restaurer un peu de PV à un Pokémon.', '2024-04-16 07:50:19', 641, 0, 'Médicaments', 0, 1, 1, NULL, 0.00, NULL),
(11, 'Précision +', 'precision+.png', 1000.00, 75, 'Augmente beaucoup la Précision pendant un combat.', '2024-04-16 07:51:17', 0, 1, 'Objets de combat', 0, 1, 1, NULL, 0.00, NULL),
(12, 'Vieil Ambre', 'vieil_ambre.png', 75000.00, 0, 'Un morceau d\'ambre contenant l\'ADN d\'un ancien Pokémon. Il est de couleur jaune.', '2024-04-16 07:52:15', 15, 0, 'Fossile', 0, 1, 1, NULL, 0.00, NULL),
(16, 'Queue-Ramoloss', 'Queue-Ramoloss.png', 500000.00, 7, 'Sta', '2024-04-30 20:13:44', 17, 1, 'Utilitaire', 1, 18, 0, '2024-05-10 15:35:00', 100.00, '2024-05-30 11:11:00'),
(17, 'Cyril', 'Cyril.png', 4.00, 6, 'Le seul unique', '2024-04-30 21:46:54', 95, 1, 'Humoriste confiérmé', 1, 18, 1, NULL, 0.00, NULL),
(21, 'Queue-Ramoloss', 'Queue-Ramoloss.png', 5000000.00, 0, 'Délicieux!!!!!', '2024-05-15 16:08:25', 10, 1, 'Utilitaire', 1, 1, 1, NULL, 0.00, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `signalement`
--

CREATE TABLE `signalement` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `motif` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_signalement` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `signalement`
--

INSERT INTO `signalement` (`id`, `utilisateur_id`, `produit_id`, `motif`, `description`, `date_signalement`) VALUES
(3, 20, 10, 'erronees', 'j\'ai eu d\'affreux maux de ventre après avoir bu la potion !!! quelle honte de vendre un produit pareil !!!!!!!!!!', '2024-05-03'),
(8, 20, 17, 'autre', 'c koi cte merde', '2024-05-03');

-- --------------------------------------------------------

--
-- Structure de la table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `date_ajout` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `wishlist`
--

INSERT INTO `wishlist` (`id`, `utilisateur_id`, `produit_id`, `date_ajout`) VALUES
(4, 20, 6, '2024-05-03 15:22:13'),
(5, 20, 1, '2024-05-03 16:18:22'),
(6, 20, 8, '2024-05-03 16:18:27'),
(7, 20, 9, '2024-05-03 16:19:50'),
(8, 20, 12, '2024-05-03 16:19:53'),
(9, 20, 5, '2024-05-03 16:20:09'),
(10, 18, 2, '2024-05-05 12:00:41'),
(11, 18, 5, '2024-05-05 12:01:06'),
(13, 18, 8, '2024-05-09 11:55:54'),
(14, 18, 11, '2024-05-09 11:55:58'),
(15, 18, 1, '2024-05-09 11:56:09'),
(16, 18, 10, '2024-05-09 11:56:21'),
(17, 18, 12, '2024-05-09 11:56:31'),
(18, 18, 4, '2024-05-09 11:56:35'),
(19, 18, 7, '2024-05-09 11:56:42'),
(20, 18, 3, '2024-05-09 11:56:54');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `abonnement`
--
ALTER TABLE `abonnement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `commentaire_pv`
--
ALTER TABLE `commentaire_pv`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `historique`
--
ALTER TABLE `historique`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `signalement`
--
ALTER TABLE `signalement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `abonnement`
--
ALTER TABLE `abonnement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `commentaire`
--
ALTER TABLE `commentaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT pour la table `commentaire_pv`
--
ALTER TABLE `commentaire_pv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT pour la table `historique`
--
ALTER TABLE `historique`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `inscription`
--
ALTER TABLE `inscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `signalement`
--
ALTER TABLE `signalement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
