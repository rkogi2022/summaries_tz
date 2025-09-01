CREATE TABLE IF NOT EXISTS `subm_summary` (
  `no` int(11) NOT NULL AUTO_INCREMENT,
  `submission_type` varchar(45) NOT NULL, -- this would be dtw/ifa
  `region` varchar(45) NOT NULL,
  `district` varchar(45) NOT NULL,
  `site_type` varchar(45) DEFAULT NULL, -- for dtw, this would be hf-village or hf-school... NEED TO DETERMINE FOR IFA
  `dtw_submitted` tinyint(1) DEFAULT '0', -- this would be a yes/no value, for the submissions page
  `dtw_submitted_by` varchar(45) DEFAULT NULL,
  `dtw_total_subm_due` int(11) DEFAULT NULL, -- for dtw, this would be the count of facilities in that district x2 (for villages and schools)... NEED TO DETERMINE FOR IFA
  `dtw_subm_count` int(11) DEFAULT NULL, -- this would track the number of times a successful submission has been accepted
  `dtw_date_sub` datetime DEFAULT NULL, -- this would update the last submission date of the last successful submission
  `ifa_submitted` tinyint(1) DEFAULT '0',
  `ifa_submitted_by` varchar(45) DEFAULT NULL,
  `ifa_date_sub` datetime DEFAULT NULL,
  PRIMARY KEY (`no`)
) ENGINE=InnoDB;


-- --------------------------------------------------------

--
-- Table structure for table `submissions_dtw`
--

DROP TABLE IF EXISTS `submissions_dtw`;
CREATE TABLE `submissions_dtw` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `date_submitted` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `site_type` VARCHAR(200) DEFAULT NULL,
    `region` VARCHAR(10) DEFAULT NULL,
    `district` VARCHAR(50) DEFAULT NULL,
    `health_facility` VARCHAR(255) DEFAULT NULL,
    `ta` VARCHAR(255) DEFAULT NULL,
    `reported_by` VARCHAR(255) DEFAULT NULL,
    `verified_by` VARCHAR(255) DEFAULT NULL,
    `facility_name` VARCHAR(255) DEFAULT NULL,
    `reg_5to14_m` INT DEFAULT NULL,
    `reg_5to14_f` INT DEFAULT NULL,
    `reg_15plus_m` INT DEFAULT NULL,
    `reg_15plus_f` INT DEFAULT NULL,
    `reg_tot` INT DEFAULT NULL,
    `reg_5to14_m_tot` INT DEFAULT NULL,
    `reg_5to14_f_tot` INT DEFAULT NULL,
    `reg_15plus_m_tot` INT DEFAULT NULL,
    `reg_15plus_f_tot` INT DEFAULT NULL,
    `reg_tot_total` INT DEFAULT NULL,
    `pzq_5to14_m` INT DEFAULT NULL,
    `pzq_5to14_f` INT DEFAULT NULL,
    `pzq_15plus_m` INT DEFAULT NULL,
    `pzq_15plus_f` INT DEFAULT NULL,
    `pzq_tot` INT DEFAULT NULL,
    `pzq_cov` DECIMAL(10,2) DEFAULT NULL,
    `pzq_5to14_m_tot` INT DEFAULT NULL,
    `pzq_5to14_f_tot` INT DEFAULT NULL,
    `pzq_15plus_m_tot` INT DEFAULT NULL,
    `pzq_15plus_f_tot` INT DEFAULT NULL,
    `pzq_tot_total` INT DEFAULT NULL,
    `pzq_cov_tot` DECIMAL(10,0) DEFAULT NULL,
    `abz_5to14_m` INT DEFAULT NULL,
    `abz_5to14_f` INT DEFAULT NULL,
    `abz_15plus_m` INT DEFAULT NULL,
    `abz_15plus_f` INT DEFAULT NULL,
    `abz_tot` INT DEFAULT NULL,
    `abz_cov` DECIMAL(10,2) DEFAULT NULL,
    `abz_5to14_m_tot` INT DEFAULT NULL,
    `abz_5to14_f_tot` INT DEFAULT NULL,
    `abz_15plus_m_tot` INT DEFAULT NULL,
    `abz_15plus_f_tot` INT DEFAULT NULL,
    `abz_tot_total` INT DEFAULT NULL,
    `abz_cov_tot` DECIMAL(10,0) DEFAULT NULL,
    `drugs_pzq_rec` INT DEFAULT NULL,
    `drugs_pzq_stock` INT DEFAULT NULL,
    `drugs_pzq_tot` INT DEFAULT NULL,
    `drugs_pzq_used` INT DEFAULT NULL,
    `drugs_pzq_wasted` INT DEFAULT NULL,
    `drugs_pzq_usedWasted` INT DEFAULT NULL,
    `drugs_pzq_left` INT DEFAULT NULL,
    `drugs_pzq_sideEffects` INT DEFAULT NULL,
    `drugs_pzq_vom` INT DEFAULT NULL,
    `drugs_pzq_fai` INT DEFAULT NULL,
    `drugs_pzq_ref` INT DEFAULT NULL,
    `drugs_pzq_hos` INT DEFAULT NULL,
    `drugs_pzq_other_numb` INT DEFAULT NULL,
    `drugs_pzq_other_effect` VARCHAR(50) DEFAULT NULL,
    `drugs_abz_rec` INT DEFAULT NULL,
    `drugs_abz_stock` INT DEFAULT NULL,
    `drugs_abz_tot` INT DEFAULT NULL,
    `drugs_abz_used` INT DEFAULT NULL,
    `drugs_abz_wasted` INT DEFAULT NULL,
    `drugs_abz_usedWasted` INT DEFAULT NULL,
    `drugs_abz_left` INT DEFAULT NULL,
    `drugs_abz_sideEffects` INT DEFAULT NULL,
    `drugs_abz_vom` INT DEFAULT NULL,
    `drugs_abz_fai` INT DEFAULT NULL,
    `drugs_abz_ref` INT DEFAULT NULL,
    `drugs_abz_hos` INT DEFAULT NULL,
    `drugs_abz_other_numb` INT DEFAULT NULL,
    `drugs_abz_other_effect` VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB 
DEFAULT CHARSET=latin1;

-- UNIQUE KEY `unique_submission` (`region`,`district`,`health_facility`,`site_type`,`facility_name`)
-- commented out because the current table has duplicates, but this is supposed to make a unique submission and allow writing over rows on  multiple submissions.


-- --------------------------------------------------------

--
-- Table structure for table `submissions_ifa`
--

DROP TABLE IF EXISTS `submissions_ifa`;
CREATE TABLE IF NOT EXISTS `submissions_ifa` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `reporting_month` varchar(255) DEFAULT NULL,
  `reporting_year` varchar(4) DEFAULT NULL,
  `health_facility_name` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `district_name` varchar(255) DEFAULT NULL,
  `health_facility_incharge` varchar(255) DEFAULT NULL,
  `schools_no_tot` int(11) DEFAULT NULL,
  `schools_submitting_tot` int(11) DEFAULT NULL,
  `schools_submitting_percentage` decimal(5,2) DEFAULT NULL,
  `hsa_tot` int(11) DEFAULT NULL,
  `hsa_submitting_tot` int(11) DEFAULT NULL,
  `hsa_submitting_percentage` decimal(5,2) DEFAULT NULL,
  `sch_girls_tot` int(11) DEFAULT NULL,
  `comm_girls_tot` int(11) DEFAULT NULL,
  `sch_girls_reg_tot` int(11) DEFAULT NULL,
  `comm_girls_reg_tot` int(11) DEFAULT NULL,
  `sch_girls_cov_tot` int(11) DEFAULT NULL,
  `comm_girls_cov_tot` int(11) DEFAULT NULL,
  `sch_girls_comp_tot` int(11) DEFAULT NULL,
  `comm_girls_comp_tot` int(11) DEFAULT NULL,
  `sch_girls_cov_perc` decimal(5,2) DEFAULT NULL,
  `comm_girls_cov_perc` decimal(5,2) DEFAULT NULL,
  `sch_girls_comp_perc` decimal(5,2) DEFAULT NULL,
  `comm_girls_comp_perc` decimal(5,2) DEFAULT NULL,
  `sch_side_effects_tot` int(11) DEFAULT NULL,
  `comm_side_effects_tot` int(11) DEFAULT NULL,
  `sch_side_effects_perc` decimal(5,2) DEFAULT NULL,
  `comm_side_effects_perc` decimal(5,2) DEFAULT NULL,
  `health_facility_incharge_name` varchar(255) DEFAULT NULL,
  `sch_edu_sessions_planned` int(11) DEFAULT NULL,
  `sch_edu_sessions_conducted` int(11) DEFAULT NULL,
  `comm_edu_sessions_planned` int(11) DEFAULT NULL,
  `comm_edu_sessions_conducted` int(11) DEFAULT NULL,
  `reporting_date` date DEFAULT NULL,
  `hf_date_submitted` datetime DEFAULT CURRENT_TIMESTAMP,
  `dist_dno_name` varchar(255) DEFAULT NULL,
  `dist_sch_cov_perc` decimal(5,2) DEFAULT NULL,
  `dist_comm_cov_perc` decimal(5,2) DEFAULT NULL,
  `dist_sch_comp_perc` decimal(5,2) DEFAULT NULL,
  `dist_comm_comp_perc` decimal(5,2) DEFAULT NULL,
  `dist_sch_side_eff_perc` decimal(5,2) DEFAULT NULL,
  `dist_comm_side_eff_perc` decimal(5,2) DEFAULT NULL,
  `dist_dn_name` varchar(255) DEFAULT NULL,
  `dist_dn_phone` varchar(15) DEFAULT NULL,
  `dist_dn_date` date DEFAULT NULL,
  `dist_dho_name` varchar(255) DEFAULT NULL,
  `dist_dho_phone` varchar(15) DEFAULT NULL,
  `dist_dho_date` date DEFAULT NULL,
  `dist_date_submitted` TIMESTAMP NULL DEFAULT NULL;
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `subm_summary`
--

DROP TABLE IF EXISTS `subm_summary`;
CREATE TABLE IF NOT EXISTS `subm_summary` (
  `no` int(11) NOT NULL AUTO_INCREMENT,
  `submission_type` varchar(45) NOT NULL, -- this would be dtw/ifa
  `region` varchar(45) NOT NULL,
  `district` varchar(45) NOT NULL,
  `site_type` varchar(45) DEFAULT NULL, -- for dtw, this would be hf-village or hf-school... NEED TO DETERMINE FOR IFA
  `dtw_submitted` tinyint(1) DEFAULT '0', -- this would be a yes/no value, for the submissions page
  `dtw_submitted_by` varchar(45) DEFAULT NULL,
  `dtw_total_subm_due` int(11) DEFAULT NULL, -- for dtw, this would be the count of facilities in that district x2 (for villages and schools)... NEED TO DETERMINE FOR IFA
  `dtw_subm_count` int(11) DEFAULT NULL, -- this would track the number of times a successful submission has been accepted
  `dtw_date_sub` datetime DEFAULT NULL, -- this would update the last submission date of the last successful submission
  `ifa_submitted` tinyint(1) DEFAULT '0',
  `ifa_submitted_by` varchar(45) DEFAULT NULL,
  `ifa_date_sub` datetime DEFAULT NULL,
  PRIMARY KEY (`no`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `submissions_stock`
--

DROP TABLE IF EXISTS `submissions_stock`;
CREATE TABLE IF NOT EXISTS `submissions_stock` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `health_facility_name` varchar(255) DEFAULT NULL,
  `reporting_date` date DEFAULT NULL,
  `reporting_month` varchar(255) DEFAULT NULL,
  `reporting_year` varchar(4) DEFAULT NULL,
  `prepared_by` varchar(255) DEFAULT NULL,
  `prepared_by_position` varchar(255) DEFAULT NULL,
  `checked_by` varchar(255) DEFAULT NULL,
  `checked_by_position` varchar(255) DEFAULT NULL,
  `packaging_unit` int(11) DEFAULT NULL,
  `first_day_stock` int(11) DEFAULT NULL,
  `quantity_received_in_month` int(11) DEFAULT NULL,
  `quantity_distributed` int(11) DEFAULT NULL,
  `quantity_damaged` int(11) DEFAULT NULL,
  `last_day_stock` int(11) DEFAULT NULL,
  `stock_out_within_month` varchar(3) DEFAULT NULL,
  `following_month_request` int(11) DEFAULT NULL,
  `total_hsas` int(11) DEFAULT NULL,
  `hsa_for_non_school_going_girls` int(11) DEFAULT NULL,
  `percentage_hsa_for_non_school_going_girls` decimal(5,2) DEFAULT NULL,
  `total_schools` int(11) DEFAULT NULL,
  `schools_receiving_ifa` int(11) DEFAULT NULL,
  `percentage_schools_receiving_ifa` decimal(5,2) DEFAULT NULL,
  `date_submitted` datetime DEFAULT CURRENT_TIMESTAMP,
  `edited_date` datetime DEFAULT NULL,
  `edited_count` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

