-- Adds ta_name column and user_removed column to act as a flag to indicate if a health facility is removed (0 = false, 1 = true)

ALTER TABLE geographies 
ADD COLUMN ta_name VARCHAR(255) DEFAULT NULL,
ADD COLUMN user_removed TINYINT(1) DEFAULT 0; 
