-- Adds edited date and count columns to submissions_ifa table.

ALTER TABLE submissions_ifa 
ADD COLUMN hf_edited_date DATETIME NULL DEFAULT NULL AFTER dist_dho_date,
ADD COLUMN hf_edited_count INT(11) NULL DEFAULT 0 AFTER hf_edited_date,
ADD COLUMN dist_edited_date DATETIME NULL DEFAULT NULL AFTER hf_edited_count,
ADD COLUMN dist_edited_count INT NULL DEFAULT 0 AFTER dist_edited_date;
