CREATE TABLE `hfacility_general_data` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `disease` ENUM('LF','ONCHO','STH','SCHISTO') NOT NULL,
    `hfacility_name` VARCHAR(255) NOT NULL,
    `ward` VARCHAR(150),
    `district` VARCHAR(100) NOT NULL,
    `region` VARCHAR(100) NOT NULL,
    `facility_level` ENUM('Hospital','Health Center','Dispensary') NOT NULL,
    `registration_number` VARCHAR(100),
    `mda_start_date` DATE,
    `mda_end_date` DATE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_hfacility` FOREIGN KEY (`hfacility_name`) REFERENCES `geographies`(`hfacility_name`)
)ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_general_statistics`;
CREATE TABLE IF NOT EXISTS `hfacility_general_statistics` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hfacility_id` INT NOT NULL, -- FK links to hfacility_general_data.id
  `number_of_villages` INT DEFAULT 0,
  `number_of_hamlets` INT DEFAULT 0,
  `number_of_households` INT DEFAULT 0,
  `number_of_primary_schools` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_advocacy`;
CREATE TABLE IF NOT EXISTS `hfacility_advocacy` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hfacility_id` INT NOT NULL, -- FK links to hfacility_general_data.id
  `villages_fem` INT DEFAULT 0,
  `villages_male` INT DEFAULT 0,
  `villages_total` INT DEFAULT 0,
  `ward_fem` INT DEFAULT 0,
  `ward_male` INT DEFAULT 0,
  `ward_total` INT DEFAULT 0,
  `councilors_fem` INT DEFAULT 0,
  `councilors_male` INT DEFAULT 0,
  `councilors_total` INT DEFAULT 0,
  `citizens_fem` INT DEFAULT 0,
  `citizens_male` INT DEFAULT 0,
  `citizens_total` INT DEFAULT 0,
  `total_fem` INT DEFAULT 0,
  `total_male` INT DEFAULT 0,
  `total_total` INT DEFAULT 0,
  `meetings_villages` INT DEFAULT 0,
  `meetings_ward` INT DEFAULT 0,
  `meetings_councilors` INT DEFAULT 0,
  `meetings_citizens` INT DEFAULT 0,
  `meetings_total` INT DEFAULT 0,
  `other_advocacy_activities` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_training`;
CREATE TABLE IF NOT EXISTS `hfacility_training` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `hfacility_id` INT NOT NULL, -- FK links to hfacility_general_data.id
    
    `frontline_hw_new_fem` INT DEFAULT 0,
    `frontline_hw_new_male` INT DEFAULT 0,
    `frontline_hw_new_total` INT DEFAULT 0,
    
    `frontline_hw_retrained_fem` INT DEFAULT 0,
    `frontline_hw_retrained_male` INT DEFAULT 0,
    `frontline_hw_retrained_total` INT DEFAULT 0,
    
    `teachers_new_fem` INT DEFAULT 0,
    `teachers_new_male` INT DEFAULT 0,
    `teachers_new_total` INT DEFAULT 0,
    
    `teachers_retrained_fem` INT DEFAULT 0,
    `teachers_retrained_male` INT DEFAULT 0,
    `teachers_retrained_total` INT DEFAULT 0,
    
    `drug_distributors_new_fem` INT DEFAULT 0,
    `drug_distributors_new_male` INT DEFAULT 0,
    `drug_distributors_new_total` INT DEFAULT 0,
    
    `drug_distributors_retrained_fem` INT DEFAULT 0,
    `drug_distributors_retrained_male` INT DEFAULT 0,
    `drug_distributors_retrained_total` INT DEFAULT 0,
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_population`;
CREATE TABLE `hfacility_population` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hfacility_id` INT NOT NULL,  -- FK links to hfacility_general_data.id
  
  `total_population_fem` INT DEFAULT 0,
  `total_population_male` INT DEFAULT 0,
  `total_population_total` INT DEFAULT 0,
  
  `children_0_5_fem` INT DEFAULT 0,
  `children_0_5_male` INT DEFAULT 0,
  `children_0_5_total` INT DEFAULT 0,
  
  `enrolled_children_fem` INT DEFAULT 0,
  `enrolled_children_male` INT DEFAULT 0,
  `enrolled_children_total` INT DEFAULT 0,
  
  `non_enrolled_children_fem` INT DEFAULT 0,
  `non_enrolled_children_male` INT DEFAULT 0,
  `non_enrolled_children_total` INT DEFAULT 0,
  
  `school_age_total_fem` INT DEFAULT 0,
  `school_age_total_male` INT DEFAULT 0,
  `school_age_total_total` INT DEFAULT 0,
  
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_mda`;
CREATE TABLE `hfacility_mda` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hfacility_id` INT NOT NULL,

  `ivm_fem` INT DEFAULT 0,
  `ivm_male` INT DEFAULT 0,
  `ivm_total` INT DEFAULT 0,

  `alb_fem` INT DEFAULT 0,
  `alb_male` INT DEFAULT 0,
  `alb_total` INT DEFAULT 0,

  `pzq_fem` INT DEFAULT 0,
  `pzq_male` INT DEFAULT 0,
  `pzq_total` INT DEFAULT 0,

  `sae_ivm_fem` INT DEFAULT 0,
  `sae_ivm_male` INT DEFAULT 0,
  `sae_ivm_total` INT DEFAULT 0,

  `sae_alb_fem` INT DEFAULT 0,
  `sae_alb_male` INT DEFAULT 0,
  `sae_alb_total` INT DEFAULT 0,

  `sae_pzq_fem` INT DEFAULT 0,
  `sae_pzq_male` INT DEFAULT 0,
  `sae_pzq_total` INT DEFAULT 0,

  `inked_ivm_fem` INT DEFAULT 0,
  `inked_ivm_male` INT DEFAULT 0,
  `inked_ivm_total` INT DEFAULT 0,

  `inked_alb_fem` INT DEFAULT 0,
  `inked_alb_male` INT DEFAULT 0,
  `inked_alb_total` INT DEFAULT 0,

  `inked_pzq_fem` INT DEFAULT 0,
  `inked_pzq_male` INT DEFAULT 0,
  `inked_pzq_total` INT DEFAULT 0,

  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `hfacility_drugs`;
CREATE TABLE `hfacility_drugs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hfacility_id` INT NOT NULL,

  `ivm_opening` INT DEFAULT 0,
  `alb_opening` INT DEFAULT 0,
  `pzq_opening` INT DEFAULT 0,

  `ivm_received` INT DEFAULT 0,
  `alb_received` INT DEFAULT 0,
  `pzq_received` INT DEFAULT 0,

  `ivm_used` INT DEFAULT 0,
  `alb_used` INT DEFAULT 0,
  `pzq_used` INT DEFAULT 0,

  `ivm_damaged` INT DEFAULT 0,
  `alb_damaged` INT DEFAULT 0,
  `pzq_damaged` INT DEFAULT 0,

  `ivm_batch` VARCHAR(100),
  `alb_batch` VARCHAR(100),
  `pzq_batch` VARCHAR(100),

  `ivm_expiry` TEXT,
  `alb_expiry` TEXT,
  `pzq_expiry` TEXT,

  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hfacility_id`) REFERENCES `hfacility_general_data`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
