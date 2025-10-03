
--
-- Table structure for table `staff_login`
--

DROP TABLE IF EXISTS `staff_login`;
CREATE TABLE `staff_login` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL DEFAULT 'sumtz2025',
  `role` VARCHAR(45) NOT NULL,
  `ou_province` VARCHAR(255) DEFAULT NULL,
  `ou_district` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB 
AUTO_INCREMENT=1166 
DEFAULT CHARSET=latin1;



-- sample data: please edit it to suit your needs 
---INSERT INTO staff_login (email, role, ou_province, ou_district) VALUES ("admin@test.com", "admin", NULL, NULL);

---INSERT INTO staff_login (email, role, ou_province, ou_district) VALUES ("program@test.com", "program", NULL, NULL);

---INSERT INTO staff_login (email, role, ou_province, ou_district) VALUES ("province@test.com", "province", "Arusha", NULL);

---INSERT INTO staff_login (email, role, ou_province, ou_district) VALUES ("district@test.com", "district", "Manyara", "Babati District Council");

---INSERT INTO staff_login (email, role, ou_province, ou_district) VALUES ("arusha@test.com", "district", "Arusha", "Arusha District Council");


-- --------------------------------------------------------

--
-- Table structure for table `microplan_2025`
--
DROP TABLE IF EXISTS `microplan_2025`;
CREATE TABLE IF NOT EXISTS `microplan_2025` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `province` varchar(20) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `ivm_treat` tinyint(1) DEFAULT NULL,
  `alb_treat` tinyint(1) DEFAULT NULL,
  `pzq_treat` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `province` (`province`,`district`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;


TRUNCATE TABLE `microplan_2025`;
--
-- Dumping data for table `microplan_2025`
--

INSERT INTO `microplan_2025` (`id`, `province`, `district`, `ivm_treat`, `alb_treat`, `pzq_treat`) VALUES
  (1, 'ARUSHA', 'Arusha District Council', 0, 1, 1),
  (2, 'ARUSHA', 'Arusha City Council', 0, 1, 1),
  (3, 'ARUSHA', 'Karatu District Council', 0, 1, 1),
  (4, 'ARUSHA', 'Longido District Council', 0, 1, 1),
  (5, 'ARUSHA', 'Meru District Council', 0, 1, 1),
  (6, 'ARUSHA', 'Monduli District Council', 0, 1, 1),
  (7, 'ARUSHA', 'Ngorongoro District Council', 0, 1, 1),
  (8, 'DAR ES SALAAM', 'Dar es Salaam City Council', 0, 1, 1),
  (9, 'DAR ES SALAAM', 'Kigamboni Municipal Council', 0, 1, 1),
  (10, 'DAR ES SALAAM', 'Kinondoni Municipal Council', 0, 1, 1),
  (11, 'DAR ES SALAAM', 'Temeke Municipal Council', 0, 1, 1),
  (12, 'DAR ES SALAAM', 'Ubungo Municipal Council', 0, 1, 1),
  (13, 'DODOMA', 'Bahi District Council', 0, 1, 1),
  (14, 'DODOMA', 'Chamwino District Council', 0, 1, 1),
  (15, 'DODOMA', 'Chemba District Council', 0, 1, 1),
  (16, 'DODOMA', 'Dodoma City Council', 0, 1, 1),
  (17, 'DODOMA', 'Kondoa District Council', 0, 1, 1),
  (18, 'DODOMA', 'Kondoa Town Council', 0, 1, 1),
  (19, 'DODOMA', 'Kongwa District Council', 0, 1, 1),
  (20, 'DODOMA', 'Mpwapwa District Council', 0, 1, 1),
  (21, 'GEITA', 'Bukombe District Council', 0, 1, 1),
  (22, 'GEITA', 'Chato District Council', 0, 1, 1),
  (23, 'GEITA', 'Geita District Council', 0, 1, 1),
  (24, 'GEITA', 'Geita Town Council', 0, 1, 1),
  (25, 'GEITA', 'Mbogwe District Council', 0, 1, 1),
  (26, 'GEITA', 'Nyanghwale District Council', 0, 1, 1),
  (27, 'IRINGA', 'Iringa District Council', 0, 1, 1),
  (28, 'IRINGA', 'Iringa Municipal Council', 0, 1, 1),
  (29, 'IRINGA', 'Kilolo District Council', 0, 1, 1),
  (30, 'IRINGA', 'Mafinga Town Council', 0, 1, 1),
  (31, 'IRINGA', 'Mufindi District Council', 0, 1, 1),
  (32, 'KAGERA', 'Biharamulo District Council', 0, 1, 1),
  (33, 'KAGERA', 'Bukoba District Council', 0, 1, 1),
  (34, 'KAGERA', 'Bukoba Municipal Council', 0, 1, 1),
  (35, 'KAGERA', 'Karagwe District Council', 0, 1, 1),
  (36, 'KAGERA', 'Kyerwa District Council', 0, 1, 1),
  (37, 'KAGERA', 'Missenyi District Council', 0, 1, 1),
  (38, 'KAGERA', 'Muleba District Council', 0, 1, 1),
  (39, 'KAGERA', 'Ngara District Council', 0, 1, 1),
  (40, 'KATAVI', 'Mlele District Council', 0, 1, 1),
  (41, 'KATAVI', 'Tanganyika District Council', 0, 1, 1),
  (42, 'KATAVI', 'Mpanda Municipal Council', 0, 1, 1),
  (43, 'KATAVI', 'Mpimbwe District Council', 0, 1, 1),
  (44, 'KATAVI', 'Nsimbo District Council', 0, 1, 1),
  (45, 'KIGOMA', 'Buhigwe District Council', 0, 1, 1),
  (46, 'KIGOMA', 'Kakonko District Council', 0, 1, 1),
  (47, 'KIGOMA', 'Kasulu District Council', 0, 1, 1),
  (48, 'KIGOMA', 'Kasulu Town Council', 0, 1, 1),
  (49, 'KIGOMA', 'Kibondo District Council', 0, 1, 1),
  (50, 'KIGOMA', 'Kigoma District Council', 0, 1, 1),
  (51, 'KIGOMA', 'Kigoma-Ujiji Municipal Council', 0, 1, 1),
  (52, 'KIGOMA', 'Uvinza District Council', 0, 1, 1),
  (53, 'KILIMANJARO', 'Hai District Council', 0, 1, 1),
  (54, 'KILIMANJARO', 'Moshi District Council', 0, 1, 1),
  (55, 'KILIMANJARO', 'Moshi Municipal Council', 0, 1, 1),
  (56, 'KILIMANJARO', 'Mwanga District Council', 0, 1, 1),
  (57, 'KILIMANJARO', 'Rombo District Council', 0, 1, 1),
  (58, 'KILIMANJARO', 'Same District Council', 0, 1, 1),
  (59, 'KILIMANJARO', 'Siha District Council', 0, 1, 1),
  (60, 'LINDI', 'Kilwa District Council', 0, 1, 1),
  (61, 'LINDI', 'Mtama District Council', 0, 1, 1),
  (62, 'LINDI', 'Lindi Municipal Council', 0, 1, 1),
  (63, 'LINDI', 'Liwale District Council', 0, 1, 1),
  (64, 'LINDI', 'Nachingwea District Council', 0, 1, 1),
  (65, 'LINDI', 'Ruangwa District Council', 0, 1, 1),
  (66, 'MANYARA', 'Babati District Council', 0, 1, 1),
  (67, 'MANYARA', 'Babati Town Council', 0, 1, 1),
  (68, 'MANYARA', 'Hanang District Council', 0, 1, 1),
  (69, 'MANYARA', 'Kiteto District Council', 0, 1, 1),
  (70, 'MANYARA', 'Mbulu District Council', 0, 1, 1),
  (71, 'MANYARA', 'Mbulu Town Council', 0, 1, 1),
  (72, 'MANYARA', 'Simanjiro District Council', 0, 1, 1),
  (73, 'MARA', 'Bunda District Council', 0, 1, 1),
  (74, 'MARA', 'Bunda Town Council', 0, 1, 1),
  (75, 'MARA', 'Butiama District Council', 0, 1, 1),
  (76, 'MARA', 'Musoma District Council', 0, 1, 1),
  (77, 'MARA', 'Musoma Municipal Council', 0, 1, 1),
  (78, 'MARA', 'Rorya District Council', 0, 1, 1),
  (79, 'MARA', 'Serengeti District Council', 0, 1, 1),
  (80, 'MARA', 'Tarime District Council', 0, 1, 1),
  (81, 'MARA', 'Tarime Town Council', 0, 1, 1),
  (82, 'MBEYA', 'Busokelo District Council', 0, 1, 1),
  (83, 'MBEYA', 'Chunya District Council', 0, 1, 1),
  (84, 'MBEYA', 'Kyela District Council', 0, 1, 1),
  (85, 'MBEYA', 'Mbarali District Council', 0, 1, 1),
  (86, 'MBEYA', 'Mbeya District Council', 0, 1, 1),
  (87, 'MBEYA', 'Mbeya City Council', 0, 1, 1),
  (88, 'MBEYA', 'Rungwe District Council', 0, 1, 1),
  (89, 'MOROGORO', 'Gairo District Council', 0, 1, 1),
  (90, 'MOROGORO', 'Ifakara Town Council', 0, 1, 1),
  (91, 'MOROGORO', 'Mlimba District Council', 0, 1, 1),
  (92, 'MOROGORO', 'Kilosa District Council', 0, 1, 1),
  (93, 'MOROGORO', 'Malinyi District Council', 0, 1, 1),
  (94, 'MOROGORO', 'Morogoro District Council', 0, 1, 1),
  (95, 'MOROGORO', 'Morogoro Municipal Council', 0, 1, 1),
  (96, 'MOROGORO', 'Mvomero District Council', 0, 1, 1),
  (97, 'MOROGORO', 'Ulanga District Council', 0, 1, 1),
  (98, 'MTWARA', 'Masasi District Council', 0, 1, 1),
  (99, 'MTWARA', 'Masasi Town Council', 0, 1, 1),
  (100, 'MTWARA', 'Mtwara District Council', 0, 1, 1),
  (101, 'MTWARA', 'Mtwara-Mikindani Municipal Council', 0, 1, 1),
  (102, 'MTWARA', 'Nanyamba Town Council', 0, 1, 1),
  (103, 'MTWARA', 'Nanyumbu District Council', 0, 1, 1),
  (104, 'MTWARA', 'Newala District Council', 0, 1, 1),
  (105, 'MTWARA', 'Newala Town Council', 0, 1, 1),
  (106, 'MTWARA', 'Tandahimba District Council', 0, 1, 1),
  (107, 'MWANZA', 'Buchosa District Council', 0, 1, 1),
  (108, 'MWANZA', 'Ilemela Municipal Council', 0, 1, 1),
  (109, 'MWANZA', 'Kwimba District Council', 0, 1, 1),
  (110, 'MWANZA', 'Magu District Council', 0, 1, 1),
  (111, 'MWANZA', 'Misungwi District Council', 0, 1, 1),
  (112, 'MWANZA', 'Mwanza-Nyamagana City Council', 0, 1, 1),
  (113, 'MWANZA', 'Sengerema District Council', 0, 1, 1),
  (114, 'MWANZA', 'Ukerewe District Council', 0, 1, 1),
  (115, 'NJOMBE', 'Ludewa District Council', 0, 1, 1),
  (116, 'NJOMBE', 'Makambako Town Council', 0, 1, 1),
  (117, 'NJOMBE', 'Makete District Council', 0, 1, 1),
  (118, 'NJOMBE', 'Njombe District Council', 0, 1, 1),
  (119, 'NJOMBE', 'Njombe Town Council', 0, 1, 1),
  (120, 'NJOMBE', 'Wangingombe District Council', 0, 1, 1),
  (121, 'PWANI', 'Bagamoyo District Council', 0, 1, 1),
  (122, 'PWANI', 'Chalinze District Council', 0, 1, 1),
  (123, 'PWANI', 'Kibaha District Council', 0, 1, 1),
  (124, 'PWANI', 'Kibaha Town Council', 0, 1, 1),
  (125, 'PWANI', 'Kibiti District Council', 0, 1, 1),
  (126, 'PWANI', 'Kisarawe District Council', 0, 1, 1),
  (127, 'PWANI', 'Mafia District Council', 0, 1, 1),
  (128, 'PWANI', 'Mkuranga District Council', 0, 1, 1),
  (129, 'PWANI', 'Rufiji District Council', 0, 1, 1),
  (130, 'RUKWA', 'Kalambo District Council', 0, 1, 1),
  (131, 'RUKWA', 'Nkasi District Council', 0, 1, 1),
  (132, 'RUKWA', 'Sumbawanga District Council', 0, 1, 1),
  (133, 'RUKWA', 'Sumbawanga Municipal Council', 0, 1, 1),
  (134, 'RUVUMA', 'Madaba District Council', 0, 1, 1),
  (135, 'RUVUMA', 'Mbinga District Council', 0, 1, 1),
  (136, 'RUVUMA', 'Mbinga Town Council', 0, 1, 1),
  (137, 'RUVUMA', 'Namtumbo District Council', 0, 1, 1),
  (138, 'RUVUMA', 'Nyasa District Council', 0, 1, 1),
  (139, 'RUVUMA', 'Songea District Council', 0, 1, 1),
  (140, 'RUVUMA', 'Songea Municipal Council', 0, 1, 1),
  (141, 'RUVUMA', 'Tunduru District Council', 0, 1, 1),
  (142, 'SHINYANGA', 'Kahama Municipal Council', 0, 1, 1),
  (143, 'SHINYANGA', 'Kishapu District Council', 0, 1, 1),
  (144, 'SHINYANGA', 'Msalala District Council', 0, 1, 1),
  (145, 'SHINYANGA', 'Shinyanga District Council', 0, 1, 1),
  (146, 'SHINYANGA', 'Shinyanga Municipal Council', 0, 1, 1),
  (147, 'SHINYANGA', 'Ushetu District Council', 0, 1, 1),
  (148, 'SIMIYU', 'Bariadi District Council', 0, 1, 1),
  (149, 'SIMIYU', 'Bariadi Town Council', 0, 1, 1),
  (150, 'SIMIYU', 'Busega District Council', 0, 1, 1),
  (151, 'SIMIYU', 'Itilima District Council', 0, 1, 1),
  (152, 'SIMIYU', 'Maswa District Council', 0, 1, 1),
  (153, 'SIMIYU', 'Meatu District Council', 0, 1, 1),
  (154, 'SINGIDA', 'Ikungi District Council', 0, 1, 1),
  (155, 'SINGIDA', 'Iramba District Council', 0, 1, 1),
  (156, 'SINGIDA', 'Itigi District Council', 0, 1, 1),
  (157, 'SINGIDA', 'Manyoni District Council', 0, 1, 1),
  (158, 'SINGIDA', 'Mkalama District Council', 0, 1, 1),
  (159, 'SINGIDA', 'Singida District Council', 0, 1, 1),
  (160, 'SINGIDA', 'Singida Municipal Council', 0, 1, 1),
  (161, 'SONGWE', 'Ileje District Council', 0, 1, 1),
  (162, 'SONGWE', 'Mbozi District Council', 0, 1, 1),
  (163, 'SONGWE', 'Momba District Council', 0, 1, 1),
  (164, 'SONGWE', 'Songwe District Council', 0, 1, 1),
  (165, 'SONGWE', 'Tunduma Town Council', 0, 1, 1),
  (166, 'TABORA', 'Igunga District Council', 0, 1, 1),
  (167, 'TABORA', 'Kaliua District Council', 0, 1, 1),
  (168, 'TABORA', 'Nzega District Council', 0, 1, 1),
  (169, 'TABORA', 'Nzega Town Council', 0, 1, 1),
  (170, 'TABORA', 'Sikonge District Council', 0, 1, 1),
  (171, 'TABORA', 'Tabora Municipal Council', 0, 1, 1),
  (172, 'TABORA', 'Urambo District Council', 0, 1, 1),
  (173, 'TABORA', 'Uyui District Council', 0, 1, 1),
  (174, 'TANGA', 'Bumbuli District Council', 0, 1, 1),
  (175, 'TANGA', 'Handeni District Council', 0, 1, 1),
  (176, 'TANGA', 'Handeni Town Council', 0, 1, 1),
  (177, 'TANGA', 'Kilindi District Council', 0, 1, 1),
  (178, 'TANGA', 'Korogwe District Council', 0, 1, 1),
  (179, 'TANGA', 'Korogwe Town Council', 0, 1, 1),
  (180, 'TANGA', 'Lushoto District Council', 0, 1, 1),
  (181, 'TANGA', 'Mkinga District Council', 0, 1, 1),
  (182, 'TANGA', 'Muheza District Council', 0, 1, 1),
  (183, 'TANGA', 'Pangani District Council', 0, 1, 1),
  (184, 'TANGA', 'Tanga City Council', 0, 1, 1);
COMMIT;

-- --------------------------------------------------------

--
-- Table structure for table `geographies`
--

DROP TABLE IF EXISTS `geographies`;
CREATE TABLE IF NOT EXISTS `geographies` (
  `no` int NOT NULL AUTO_INCREMENT,
  `province` varchar(20) NOT NULL,
  `district` varchar(100) DEFAULT NULL,
  `hfacility_name` varchar(255) NOT NULL,
  `user_removed` bigint DEFAULT '0',
  PRIMARY KEY (`no`),
  UNIQUE KEY `hfacility_name` (`hfacility_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
--
-- Truncate table before insert `geographies`
--

TRUNCATE TABLE `geographies`;
--
-- Dumping data for table `geographies`
--

INSERT INTO `geographies` (`no`, `province`, `district`, `hfacility_name`, `user_removed`) VALUES
  (1, 'ARUSHA', 'Arusha District Council', 'Arusha Hospital', 0),
  (2, 'ARUSHA', 'Arusha City Council', 'Arusha Facility',0),
  (3, 'ARUSHA', 'Karatu District Council', 'Karatu Hospital', 0),
  (4, 'ARUSHA', 'Longido District Council', 'Longido Hospital', 0),
  (5, 'ARUSHA', 'Meru District Council', 'Meru Facility', 0),
  (6, 'ARUSHA', 'Monduli District Council', 'Monduli Hospital', 0),
  (7, 'ARUSHA', 'Ngorongoro District Council', 'Ngorongoro Facility' ,0),
  (8, 'DAR ES SALAAM', 'Dar es Salaam City Council', 'Dar Hospital' ,0),
  (9, 'DAR ES SALAAM', 'Kigamboni Municipal Council', 'Kigamboni Hospital', 0),
  (10, 'DAR ES SALAAM', 'Kinondoni Municipal Council','Kinondoni Hospital', 0),
  (11, 'DAR ES SALAAM', 'Temeke Municipal Council', 'Temeke Hospital' ,0),
  (12, 'DAR ES SALAAM', 'Ubungo Municipal Council', 'Ubungo Facility', 0),
  (13, 'DODOMA', 'Bahi District Council', 'Bahi Hospital' ,0),
  (14, 'DODOMA', 'Chamwino District Council','Chamwino Facility', 0),
  (15, 'DODOMA', 'Chemba District Council', 'Chemba Hospital',0),
  (16, 'DODOMA', 'Dodoma City Council', 'Dodoma Hospital', 0),
  (17, 'DODOMA', 'Kondoa District Council', 'Kondoa Hospital', 0),
  (18, 'DODOMA', 'Kondoa Town Council', 'Kondoa Facility', 0),
  (19, 'DODOMA', 'Kongwa District Council', 'Kongwa Hospital', 0),
  (20, 'DODOMA', 'Mpwapwa District Council', 'Mpwapwa Facility', 0);

  (21, 'GEITA', 'Bukombe District Council', 0, 1, 1),
  (22, 'GEITA', 'Chato District Council', 0, 1, 1),
  (23, 'GEITA', 'Geita District Council', 0, 1, 1),
  (24, 'GEITA', 'Geita Town Council', 0, 1, 1),
  (25, 'GEITA', 'Mbogwe District Council', 0, 1, 1);
  (26, 'GEITA', 'Nyanghwale District Council', 0, 1, 1);
  (27, 'IRINGA', 'Iringa District Council', 0, 1, 1);
  (28, 'IRINGA', 'Iringa Municipal Council', 0, 1, 1);
  (29, 'IRINGA', 'Kilolo District Council', 0, 1, 1);
  (30, 'IRINGA', 'Mafinga Town Council', 0, 1, 1);
  (31, 'IRINGA', 'Mufindi District Council', 0, 1, 1);
  (32, 'KAGERA', 'Biharamulo District Council', 0, 1, 1);
  (33, 'KAGERA', 'Bukoba District Council', 0, 1, 1);
  (34, 'KAGERA', 'Bukoba Municipal Council', 0, 1, 1);
  (35, 'KAGERA', 'Karagwe District Council', 0, 1, 1);
  (36, 'KAGERA', 'Kyerwa District Council', 0, 1, 1);
  (37, 'KAGERA', 'Missenyi District Council', 0, 1, 1);
  (38, 'KAGERA', 'Muleba District Council', 0, 1, 1);
  (39, 'KAGERA', 'Ngara District Council', 0, 1, 1);
  (40, 'KATAVI', 'Mlele District Council', 0, 1, 1);
  (41, 'KATAVI', 'Tanganyika District Council', 0, 1, 1);
  (42, 'KATAVI', 'Mpanda Municipal Council', 0, 1, 1);
  (43, 'KATAVI', 'Mpimbwe District Council', 0, 1, 1);
  (44, 'KATAVI', 'Nsimbo District Council', 0, 1, 1);
  (45, 'KIGOMA', 'Buhigwe District Council', 0, 1, 1);
  (46, 'KIGOMA', 'Kakonko District Council', 0, 1, 1);
  (47, 'KIGOMA', 'Kasulu District Council', 0, 1, 1);
  (48, 'KIGOMA', 'Kasulu Town Council', 0, 1, 1);
  (49, 'KIGOMA', 'Kibondo District Council', 0, 1, 1);
  (50, 'KIGOMA', 'Kigoma District Council', 0, 1, 1);
  (51, 'KIGOMA', 'Kigoma-Ujiji Municipal Council', 0, 1, 1);
  (52, 'KIGOMA', 'Uvinza District Council', 0, 1, 1);
  (53, 'KILIMANJARO', 'Hai District Council', 0, 1, 1);
  (54, 'KILIMANJARO', 'Moshi District Council', 0, 1, 1);
  (55, 'KILIMANJARO', 'Moshi Municipal Council', 0, 1, 1);
  (56, 'KILIMANJARO', 'Mwanga District Council', 0, 1, 1);
  (57, 'KILIMANJARO', 'Rombo District Council', 0, 1, 1);
  (58, 'KILIMANJARO', 'Same District Council', 0, 1, 1);
  (59, 'KILIMANJARO', 'Siha District Council', 0, 1, 1);
  (60, 'LINDI', 'Kilwa District Council', 0, 1, 1);
  (61, 'LINDI', 'Mtama District Council', 0, 1, 1);
  (62, 'LINDI', 'Lindi Municipal Council', 0, 1, 1);
  (63, 'LINDI', 'Liwale District Council', 0, 1, 1);
  (64, 'LINDI', 'Nachingwea District Council', 0, 1, 1);
  (65, 'LINDI', 'Ruangwa District Council', 0, 1, 1);
  (66, 'MANYARA', 'Babati District Council', 0, 1, 1);
  (67, 'MANYARA', 'Babati Town Council', 0, 1, 1);
  (68, 'MANYARA', 'Hanang District Council', 0, 1, 1);
  (69, 'MANYARA', 'Kiteto District Council', 0, 1, 1);
  (70, 'MANYARA', 'Mbulu District Council', 0, 1, 1);
  (71, 'MANYARA', 'Mbulu Town Council', 0, 1, 1);
  (72, 'MANYARA', 'Simanjiro District Council', 0, 1, 1);
  (73, 'MARA', 'Bunda District Council', 0, 1, 1);
  (74, 'MARA', 'Bunda Town Council', 0, 1, 1);
  (75, 'MARA', 'Butiama District Council', 0, 1, 1);
  (76, 'MARA', 'Musoma District Council', 0, 1, 1);
  (77, 'MARA', 'Musoma Municipal Council', 0, 1, 1);
  (78, 'MARA', 'Rorya District Council', 0, 1, 1);
  (79, 'MARA', 'Serengeti District Council', 0, 1, 1);
  (80, 'MARA', 'Tarime District Council', 0, 1, 1);
  (81, 'MARA', 'Tarime Town Council', 0, 1, 1);
  (82, 'MBEYA', 'Busokelo District Council', 0, 1, 1);
  (83, 'MBEYA', 'Chunya District Council', 0, 1, 1);
  (84, 'MBEYA', 'Kyela District Council', 0, 1, 1);
  (85, 'MBEYA', 'Mbarali District Council', 0, 1, 1);
  (86, 'MBEYA', 'Mbeya District Council', 0, 1, 1);
  (87, 'MBEYA', 'Mbeya City Council', 0, 1, 1);
  (88, 'MBEYA', 'Rungwe District Council', 0, 1, 1);
  (89, 'MOROGORO', 'Gairo District Council', 0, 1, 1);
  (90, 'MOROGORO', 'Ifakara Town Council', 0, 1, 1);
  (91, 'MOROGORO', 'Mlimba District Council', 0, 1, 1);
  (92, 'MOROGORO', 'Kilosa District Council', 0, 1, 1);
  (93, 'MOROGORO', 'Malinyi District Council', 0, 1, 1);
  (94, 'MOROGORO', 'Morogoro District Council', 0, 1, 1);
  (95, 'MOROGORO', 'Morogoro Municipal Council', 0, 1, 1);
  (96, 'MOROGORO', 'Mvomero District Council', 0, 1, 1);
  (97, 'MOROGORO', 'Ulanga District Council', 0, 1, 1);
  (98, 'MTWARA', 'Masasi District Council', 0, 1, 1);
  (99, 'MTWARA', 'Masasi Town Council', 0, 1, 1);
  (100, 'MTWARA', 'Mtwara District Council', 0, 1, 1);
  (101, 'MTWARA', 'Mtwara-Mikindani Municipal Council', 0, 1, 1);
  (102, 'MTWARA', 'Nanyamba Town Council', 0, 1, 1);
  (103, 'MTWARA', 'Nanyumbu District Council', 0, 1, 1);
  (104, 'MTWARA', 'Newala District Council', 0, 1, 1);
  (105, 'MTWARA', 'Newala Town Council', 0, 1, 1);
  (106, 'MTWARA', 'Tandahimba District Council', 0, 1, 1);
  (107, 'MWANZA', 'Buchosa District Council', 0, 1, 1);
  (108, 'MWANZA', 'Ilemela Municipal Council', 0, 1, 1);
  (109, 'MWANZA', 'Kwimba District Council', 0, 1, 1);
  (110, 'MWANZA', 'Magu District Council', 0, 1, 1);
  (111, 'MWANZA', 'Misungwi District Council', 0, 1, 1);
  (112, 'MWANZA', 'Mwanza-Nyamagana City Council', 0, 1, 1);
  (113, 'MWANZA', 'Sengerema District Council', 0, 1, 1);
  (114, 'MWANZA', 'Ukerewe District Council', 0, 1, 1);
  (115, 'NJOMBE', 'Ludewa District Council', 0, 1, 1);
  (116, 'NJOMBE', 'Makambako Town Council', 0, 1, 1);
  (117, 'NJOMBE', 'Makete District Council', 0, 1, 1);
  (118, 'NJOMBE', 'Njombe District Council', 0, 1, 1);
  (119, 'NJOMBE', 'Njombe Town Council', 0, 1, 1);
  (120, 'NJOMBE', 'Wangingombe District Council', 0, 1, 1);
  (121, 'PWANI', 'Bagamoyo District Council', 0, 1, 1);
  (122, 'PWANI', 'Chalinze District Council', 0, 1, 1);
  (123, 'PWANI', 'Kibaha District Council', 0, 1, 1);
  (124, 'PWANI', 'Kibaha Town Council', 0, 1, 1);
  (125, 'PWANI', 'Kibiti District Council', 0, 1, 1);
  (126, 'PWANI', 'Kisarawe District Council', 0, 1, 1);
  (127, 'PWANI', 'Mafia District Council', 0, 1, 1);
  (128, 'PWANI', 'Mkuranga District Council', 0, 1, 1);
  (129, 'PWANI', 'Rufiji District Council', 0, 1, 1);
  (130, 'RUKWA', 'Kalambo District Council', 0, 1, 1);
  (131, 'RUKWA', 'Nkasi District Council', 0, 1, 1);
  (132, 'RUKWA', 'Sumbawanga District Council', 0, 1, 1);
  (133, 'RUKWA', 'Sumbawanga Municipal Council', 0, 1, 1);
  (134, 'RUVUMA', 'Madaba District Council', 0, 1, 1);
  (135, 'RUVUMA', 'Mbinga District Council', 0, 1, 1);
  (136, 'RUVUMA', 'Mbinga Town Council', 0, 1, 1);
  (137, 'RUVUMA', 'Namtumbo District Council', 0, 1, 1);
  (138, 'RUVUMA', 'Nyasa District Council', 0, 1, 1);
  (139, 'RUVUMA', 'Songea District Council', 0, 1, 1);
  (140, 'RUVUMA', 'Songea Municipal Council', 0, 1, 1);
  (141, 'RUVUMA', 'Tunduru District Council', 0, 1, 1);
  (142, 'SHINYANGA', 'Kahama Municipal Council', 0, 1, 1);
  (143, 'SHINYANGA', 'Kishapu District Council', 0, 1, 1);
  (144, 'SHINYANGA', 'Msalala District Council', 0, 1, 1);
  (145, 'SHINYANGA', 'Shinyanga District Council', 0, 1, 1);
  (146, 'SHINYANGA', 'Shinyanga Municipal Council', 0, 1, 1);
  (147, 'SHINYANGA', 'Ushetu District Council', 0, 1, 1);
  (148, 'SIMIYU', 'Bariadi District Council', 0, 1, 1);
  (149, 'SIMIYU', 'Bariadi Town Council', 0, 1, 1);
  (150, 'SIMIYU', 'Busega District Council', 0, 1, 1);
  (151, 'SIMIYU', 'Itilima District Council', 0, 1, 1);
  (152, 'SIMIYU', 'Maswa District Council', 0, 1, 1);
  (153, 'SIMIYU', 'Meatu District Council', 0, 1, 1);
  (154, 'SINGIDA', 'Ikungi District Council', 0, 1, 1);
  (155, 'SINGIDA', 'Iramba District Council', 0, 1, 1);
  (156, 'SINGIDA', 'Itigi District Council', 0, 1, 1);
  (157, 'SINGIDA', 'Manyoni District Council', 0, 1, 1);
  (158, 'SINGIDA', 'Mkalama District Council', 0, 1, 1);
  (159, 'SINGIDA', 'Singida District Council', 0, 1, 1);
  (160, 'SINGIDA', 'Singida Municipal Council', 0, 1, 1);
  (161, 'SONGWE', 'Ileje District Council', 0, 1, 1);
  (162, 'SONGWE', 'Mbozi District Council', 0, 1, 1);
  (163, 'SONGWE', 'Momba District Council', 0, 1, 1);
  (164, 'SONGWE', 'Songwe District Council', 0, 1, 1);
  (165, 'SONGWE', 'Tunduma Town Council', 0, 1, 1);
  (166, 'TABORA', 'Igunga District Council', 0, 1, 1);
  (167, 'TABORA', 'Kaliua District Council', 0, 1, 1);
  (168, 'TABORA', 'Nzega District Council', 0, 1, 1);
  (169, 'TABORA', 'Nzega Town Council', 0, 1, 1);
  (170, 'TABORA', 'Sikonge District Council', 0, 1, 1);
  (171, 'TABORA', 'Tabora Municipal Council', 0, 1, 1);
  (172, 'TABORA', 'Urambo District Council', 0, 1, 1);
  (173, 'TABORA', 'Uyui District Council', 0, 1, 1);
  (174, 'TANGA', 'Bumbuli District Council', 0, 1, 1);
  (175, 'TANGA', 'Handeni District Council', 0, 1, 1);
  (176, 'TANGA', 'Handeni Town Council', 0, 1, 1);
  (177, 'TANGA', 'Kilindi District Council', 0, 1, 1);
  (178, 'TANGA', 'Korogwe District Council', 0, 1, 1);
  (179, 'TANGA', 'Korogwe Town Council', 0, 1, 1);
  (180, 'TANGA', 'Lushoto District Council', 0, 1, 1);
  (181, 'TANGA', 'Mkinga District Council', 0, 1, 1);
  (182, 'TANGA', 'Muheza District Council', 0, 1, 1);
  (183, 'TANGA', 'Pangani District Council', 0, 1, 1);
  (184, 'TANGA', 'Tanga City Council', 0, 1, 1);
COMMIT;





