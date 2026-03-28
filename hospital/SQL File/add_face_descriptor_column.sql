-- Run once on your `hms` database (phpMyAdmin) if automatic migration does not run:
ALTER TABLE `users` ADD COLUMN `face_descriptor` LONGTEXT NULL;
