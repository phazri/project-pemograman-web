-- Ekspor database UTS Pemrograman Web
-- Project: Portal Profil & Biodata Mahasiswa D3
-- Generated: 2026-12-05

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `biodatas`;
CREATE TABLE `biodatas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `program_studi` varchar(50) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `biodatas_nim_unique` (`nim`),
  KEY `biodatas_user_id_foreign` (`user_id`),
  CONSTRAINT `biodatas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--
INSERT INTO `users` (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) VALUES (1, 'Mahasiswa D3', 'mahasiswa@example.com', NULL, '$2y$12$AZeDnJ9wMnCVP6zlWZNtJ.eBWCsT/lKWh6SbuRk8CmWeZ4SMfnw9K', NULL, '2026-12-04 16:33:20', '2026-12-04 16:33:20');

--
-- Dumping data for table `biodatas`
--
INSERT INTO `biodatas` (id, user_id, nim, nama_lengkap, program_studi, jenis_kelamin, tanggal_lahir, no_hp, alamat, foto, created_at, updated_at) VALUES (1, 1, 'D32021001', 'Andi Pratama', 'TI', 'L', '2003-04-15', '081234567890', 'Jl. Merdeka No. 12, Bandung', NULL, '2026-12-04 16:33:20', '2026-12-04 16:33:20');
INSERT INTO `biodatas` (id, user_id, nim, nama_lengkap, program_studi, jenis_kelamin, tanggal_lahir, no_hp, alamat, foto, created_at, updated_at) VALUES (2, 1, 'D32021002', 'Siti Nurhaliza', 'SI', 'P', '2004-07-22', '085678901234', 'Jl. Cendana No. 8, Bandung', NULL, '2026-12-04 16:33:20', '2026-12-04 16:33:20');
INSERT INTO `biodatas` (id, user_id, nim, nama_lengkap, program_studi, jenis_kelamin, tanggal_lahir, no_hp, alamat, foto, created_at, updated_at) VALUES (3, 1, 'D32021003', 'Rizky Ramadhan', 'MI', 'L', '2003-11-05', '082112345678', 'Jl. Melati No. 21, Bandung', NULL, '2026-12-04 16:33:20', '2026-12-04 16:33:20');

-- Session sengaja tidak diekspor (data sensitif & bersifat sementara).
SET FOREIGN_KEY_CHECKS=1;
