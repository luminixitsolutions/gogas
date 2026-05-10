-- Gogass Connect Videos: table + control-panel menu option
-- Run once against your application database.
-- After running: assign option id 175 to roles in tbl_users.Options or Options2 (comma-separated).

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

CREATE TABLE IF NOT EXISTS `tbl_gogass_connect_videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL DEFAULT '',
  `detail` text,
  `video` varchar(255) NOT NULL DEFAULT '',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_option_cp` (`id`, `Name`) VALUES
(175, 'Gogass Connect Videos')
ON DUPLICATE KEY UPDATE `Name` = VALUES(`Name`);
