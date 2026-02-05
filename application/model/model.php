<?php

class Model
{
    /**
     * @param object $db A PDO database connection
     */
    function __construct($db)
    {
        try {
            $this->db = $db;
        } catch (PDOException $e) {
            exit('Database connection could not be established.');
        }
    }

  /** ---------------- Login and User Functions-------------------- **/

    /**
     ** For Login 
     */
    public function getStaff($email) {
        $sql = "SELECT * FROM staff_login WHERE email = :email";
        $query = $this->db->prepare($sql);
        $parameters = [':email' => trim(strtolower($email))];
        $query->execute($parameters);

        return $query->fetch(PDO::FETCH_OBJ); 
    }

    public function reset_password($email, $password) {
        $cleanPassword = trim($password); 
        $hashedPassword = password_hash($cleanPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE staff_login SET password = :password WHERE email = :email";
        $query = $this->db->prepare($sql);
        $parameters = [':email' => $email, ':password' => $hashedPassword];

        return $query->execute($parameters) && $query->rowCount() > 0;
    }


    /**
     ** For user management 
     */
    public function get_users(){
        $sql = "SELECT id, email, ou_province, ou_district, role FROM staff_login ";

        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    public function insert_user($email,$province, $district, $role){
        $sql = "INSERT INTO staff_login ( email, ou_province, ou_district, role) VALUES (:email, :ou_province, :ou_district, :role)";

        $query = $this->db->prepare($sql);
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->bindValue(':ou_province', $province !== null ? $province : null, PDO::PARAM_STR);
        $query->bindValue(':ou_district', $district !== null ? $district : null, PDO::PARAM_STR);
        $query->bindValue(':role', $role, PDO::PARAM_STR);
        
        return $query->execute();
    }

    public function edit_user($id, $email, $province, $district, $role) {
        $sql = "UPDATE staff_login SET 
                    email = :email, 
                    ou_province = :ou_province, 
                    ou_district = :ou_district, 
                    role = :role
                WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->bindValue(':email', $email);
        $query->bindValue(':ou_province', $province ?: null);
        $query->bindValue(':ou_district', $district ?: null);
        $query->bindValue(':role', $role);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        return $query->execute();
    }


    public function delete_user($id){
        
        $sql = "DELETE FROM staff_login where id=:id";
        $query = $this->db->prepare($sql);
        $parameters = array(':id'=>$id); 
        //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 
       
        return  $query->execute($parameters);
    }

      /** ---------------- Geographies Listing-------------------- **/
    public function province_list() 
    {
        $sql = "SELECT DISTINCT(province) 
                FROM microplan_2025 
                WHERE province IS NOT NULL 
                ORDER BY province ASC";
        
        $query = $this->db->prepare($sql);
        $query->execute();
        
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }


    public function districts_list($province) 
    {
        $sql = "SELECT DISTINCT district 
                FROM microplan_2025 
                WHERE province = :province 
                ORDER BY district ASC";
        
        $query = $this->db->prepare($sql);
        $parameters = array(':province' => $province); 
        $query->execute($parameters);
        
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllHFs($district = null)
    {
        if ($district) {
            $sql = "SELECT 
                        g.no AS id, 
                        g.hfacility_name, 
                        g.district, 
                        g.province
                    FROM geographies g
                    JOIN microplan_2025 y ON g.district = y.district
                    WHERE g.district = :district
                    AND g.user_removed = 0
                    ORDER BY g.hfacility_name ASC";
            $query = $this->db->prepare($sql);
            $query->execute([':district' => $district]);
        } else {
            // Fallback: show all facilities if no district is set
            $sql = "SELECT 
                        no AS id, 
                        hfacility_name, 
                        district, 
                        province
                    FROM geographies
                    WHERE user_removed = 0
                    ORDER BY hfacility_name ASC";
            $query = $this->db->query($sql);
        }

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }


      /** ---------------- DISTRICT AND WHAT THEY ARE TREATING-------------------- **/
          // Check if a district is treating SCHISTO (PZQ)
    public function isSchisto($district) 
    {
        $sql = "SELECT pzq_treat FROM microplan_2025 WHERE district = :district LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute([':district' => $district]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        return $result && $result['pzq_treat'] == 1;
    }

    // Check if a district is treating ONCHO (IVM)
    public function isOncho($district) 
    {
        $sql = "SELECT ivm_treat FROM microplan_2025 WHERE district = :district LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute([':district' => $district]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        return $result && $result['ivm_treat'] == 1;
    }

    // Check if a district is treating STH (ALB)
    public function isSTH($district) 
    {
        $sql = "SELECT alb_treat FROM microplan_2025 WHERE district = :district LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute([':district' => $district]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        return $result && $result['alb_treat'] == 1;
    }

    // Optional: get all treatments for a district
    public function getTreatmentsByDistrict($district) 
    {
        $sql = "SELECT ivm_treat, alb_treat, pzq_treat FROM microplan_2025 WHERE district = :district LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute([':district' => $district]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if (!$result) return null;

        return [
            'ONCHO'   => (bool)$result['ivm_treat'],
            'STH'     => (bool)$result['alb_treat'],
            'SCHISTO' => (bool)$result['pzq_treat']
        ];
    }

     /** ---------------- DISTRICT SUMMARY FORM SUBMITTING DATA MODULARY-------------------- **/
     //adding data to district summary form
     //General details
    public function addGeneralDetail($data)
    {
        $sql = "INSERT INTO dtw_district_submissions
                (disease, council_name, council_number, region, mda_start_date, mda_end_date, created)
                VALUES
                (:disease, :council_name, :council_number, :region, :mda_start_date, :mda_end_date, NOW())";

        $query = $this->db->prepare($sql);
        $parameters = [
            ':disease'        => $data['disease'],
            ':council_name'   => $data['council_name'],
            ':council_number' => $data['council_number'],
            ':region'         => $data['region'],
            ':mda_start_date' => $data['mda_start_date'],
            ':mda_end_date'   => $data['mda_end_date'],
        ];

        return $query->execute($parameters);
    }
     //general statistics
    public function addGeneralStatistics($data) {
        $sql = "INSERT INTO dtw_district_submissions 
                (num_hospitals, num_health_centers, num_dispensaries, num_zones, num_wards, 
                num_mitaa, num_hamlets, num_posts, num_primary_schools) 
                VALUES 
                (:num_hospitals, :num_health_centers, :num_dispensaries, :num_zones, :num_wards, 
                :num_mitaa, :num_hamlets, :num_posts, :num_primary_schools)";
        
        $query = $this->db->prepare($sql);
        $parameters = [
            ':num_hospitals'       => $data['num_hospitals'],
            ':num_health_centers'  => $data['num_health_centers'],
            ':num_dispensaries'    => $data['num_dispensaries'],
            ':num_zones'           => $data['num_zones'],
            ':num_wards'           => $data['num_wards'],
            ':num_mitaa'           => $data['num_mitaa'],
            ':num_hamlets'         => $data['num_hamlets'],
            ':num_posts'           => $data['num_posts'],
            ':num_primary_schools' => $data['num_primary_schools'],
        ];

        return $query->execute($parameters);
    }
     //advocacy & social mobilization
    public function addAdvocacySocialMobilization($data) {
        $sql = "INSERT INTO dtw_district_submissions 
                (people_reached_cmt_fem, people_reached_cmt_male, people_reached_cmt_total,
                people_reached_phc_fem, people_reached_phc_male, people_reached_phc_total,
                people_reached_wdc_fem, people_reached_wdc_male, people_reached_wdc_total,
                people_reached_other_fem, people_reached_other_male, people_reached_other_total,
                people_reached_total_fem, people_reached_total_male, people_reached_total_total,
                meetings_cmt, meetings_phc, meetings_wdc, meetings_other, meetings_total,
                other_advocacy_activities) 
                VALUES 
                (:people_reached_cmt_fem, :people_reached_cmt_male, :people_reached_cmt_total,
                :people_reached_phc_fem, :people_reached_phc_male, :people_reached_phc_total,
                :people_reached_wdc_fem, :people_reached_wdc_male, :people_reached_wdc_total,
                :people_reached_other_fem, :people_reached_other_male, :people_reached_other_total,
                :people_reached_total_fem, :people_reached_total_male, :people_reached_total_total,
                :meetings_cmt, :meetings_phc, :meetings_wdc, :meetings_other, :meetings_total,
                :other_advocacy_activities)";

        $query = $this->db->prepare($sql);
        $parameters = [
            ':people_reached_cmt_fem'   => $data['people_reached_cmt_fem'],
            ':people_reached_cmt_male'  => $data['people_reached_cmt_male'],
            ':people_reached_cmt_total' => $data['people_reached_cmt_total'],
            ':people_reached_phc_fem'   => $data['people_reached_phc_fem'],
            ':people_reached_phc_male'  => $data['people_reached_phc_male'],
            ':people_reached_phc_total' => $data['people_reached_phc_total'],
            ':people_reached_wdc_fem'   => $data['people_reached_wdc_fem'],
            ':people_reached_wdc_male'  => $data['people_reached_wdc_male'],
            ':people_reached_wdc_total' => $data['people_reached_wdc_total'],
            ':people_reached_other_fem'   => $data['people_reached_other_fem'],
            ':people_reached_other_male'  => $data['people_reached_other_male'],
            ':people_reached_other_total' => $data['people_reached_other_total'],
            ':people_reached_total_fem'   => $data['people_reached_total_fem'],
            ':people_reached_total_male'  => $data['people_reached_total_male'],
            ':people_reached_total_total' => $data['people_reached_total_total'],
            ':meetings_cmt'    => $data['meetings_cmt'],
            ':meetings_phc'    => $data['meetings_phc'],
            ':meetings_wdc'    => $data['meetings_wdc'],
            ':meetings_other'  => $data['meetings_other'],
            ':meetings_total'  => $data['meetings_total'],
            ':other_advocacy_activities' => $data['other_advocacy_activities'],
        ];

        return $query->execute($parameters);
    }
     //training
    public function addTraining($data) {
        $sql = "INSERT INTO dtw_district_submissions 
                (ntd_staff_fem, ntd_staff_male, ntd_staff_total,
                district_tot_new_fem, district_tot_new_male, district_tot_new_total,
                district_tot_retrained_fem, district_tot_retrained_male, district_tot_retrained_total,
                frontline_hw_new_fem, frontline_hw_new_male, frontline_hw_new_total,
                frontline_hw_retrained_fem, frontline_hw_retrained_male, frontline_hw_retrained_total,
                cdd_new_fem, cdd_new_male, cdd_new_total,
                cdd_retrained_fem, cdd_retrained_male, cdd_retrained_total,
                teachers_new_fem, teachers_new_male, teachers_new_total,
                teachers_retrained_fem, teachers_retrained_male, teachers_retrained_total,
                iec_fem, iec_male, iec_total) 
                VALUES 
                (:ntd_staff_fem, :ntd_staff_male, :ntd_staff_total,
                :district_tot_new_fem, :district_tot_new_male, :district_tot_new_total,
                :district_tot_retrained_fem, :district_tot_retrained_male, :district_tot_retrained_total,
                :frontline_hw_new_fem, :frontline_hw_new_male, :frontline_hw_new_total,
                :frontline_hw_retrained_fem, :frontline_hw_retrained_male, :frontline_hw_retrained_total,
                :cdd_new_fem, :cdd_new_male, :cdd_new_total,
                :cdd_retrained_fem, :cdd_retrained_male, :cdd_retrained_total,
                :teachers_new_fem, :teachers_new_male, :teachers_new_total,
                :teachers_retrained_fem, :teachers_retrained_male, :teachers_retrained_total,
                :iec_fem, :iec_male, :iec_total)";

        $query = $this->db->prepare($sql);
        $parameters = [
            ':ntd_staff_fem' => $data['ntd_staff_fem'],
            ':ntd_staff_male' => $data['ntd_staff_male'],
            ':ntd_staff_total' => $data['ntd_staff_total'],

            ':district_tot_new_fem' => $data['district_tot_new_fem'],
            ':district_tot_new_male' => $data['district_tot_new_male'],
            ':district_tot_new_total' => $data['district_tot_new_total'],

            ':district_tot_retrained_fem' => $data['district_tot_retrained_fem'],
            ':district_tot_retrained_male' => $data['district_tot_retrained_male'],
            ':district_tot_retrained_total' => $data['district_tot_retrained_total'],

            ':frontline_hw_new_fem' => $data['frontline_hw_new_fem'],
            ':frontline_hw_new_male' => $data['frontline_hw_new_male'],
            ':frontline_hw_new_total' => $data['frontline_hw_new_total'],

            ':frontline_hw_retrained_fem' => $data['frontline_hw_retrained_fem'],
            ':frontline_hw_retrained_male' => $data['frontline_hw_retrained_male'],
            ':frontline_hw_retrained_total' => $data['frontline_hw_retrained_total'],

            ':cdd_new_fem' => $data['cdd_new_fem'],
            ':cdd_new_male' => $data['cdd_new_male'],
            ':cdd_new_total' => $data['cdd_new_total'],

            ':cdd_retrained_fem' => $data['cdd_retrained_fem'],
            ':cdd_retrained_male' => $data['cdd_retrained_male'],
            ':cdd_retrained_total' => $data['cdd_retrained_total'],

            ':teachers_new_fem' => $data['teachers_new_fem'],
            ':teachers_new_male' => $data['teachers_new_male'],
            ':teachers_new_total' => $data['teachers_new_total'],

            ':teachers_retrained_fem' => $data['teachers_retrained_fem'],
            ':teachers_retrained_male' => $data['teachers_retrained_male'],
            ':teachers_retrained_total' => $data['teachers_retrained_total'],

            ':iec_fem' => $data['iec_fem'],
            ':iec_male' => $data['iec_male'],
            ':iec_total' => $data['iec_total'],
        ];

        return $query->execute($parameters);
    }
     //population data
    public function addPopulation($data) 
    {
        $sql = "INSERT INTO dtw_district_submissions 
                (total_population_female, total_population_male, total_population_total,
                children_0_5_female, children_0_5_male, children_0_5_total,
                enrolled_children_female, enrolled_children_male, enrolled_children_total,
                non_enrolled_children_female, non_enrolled_children_male, non_enrolled_children_total,
                total_school_children_female, total_school_children_male, total_school_children_total)
                VALUES
                (:total_population_female, :total_population_male, :total_population_total,
                :children_0_5_female, :children_0_5_male, :children_0_5_total,
                :enrolled_children_female, :enrolled_children_male, :enrolled_children_total,
                :non_enrolled_children_female, :non_enrolled_children_male, :non_enrolled_children_total,
                :total_school_children_female, :total_school_children_male, :total_school_children_total)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':total_population_female'       => $data['total_population_female'],
            ':total_population_male'         => $data['total_population_male'],
            ':total_population_total'        => $data['total_population_total'],

            ':children_0_5_female'           => $data['children_0_5_female'],
            ':children_0_5_male'             => $data['children_0_5_male'],
            ':children_0_5_total'            => $data['children_0_5_total'],

            ':enrolled_children_female'      => $data['enrolled_children_female'],
            ':enrolled_children_male'        => $data['enrolled_children_male'],
            ':enrolled_children_total'       => $data['enrolled_children_total'],

            ':non_enrolled_children_female'  => $data['non_enrolled_children_female'],
            ':non_enrolled_children_male'    => $data['non_enrolled_children_male'],
            ':non_enrolled_children_total'   => $data['non_enrolled_children_total'],

            ':total_school_children_female'  => $data['total_school_children_female'],
            ':total_school_children_male'    => $data['total_school_children_male'],
            ':total_school_children_total'   => $data['total_school_children_total'],
        ];

        return $query->execute($parameters);
    }
     //coverage
    public function addCoverage($data) {
        $sql = "INSERT INTO dtw_district_submissions
                (treated_fem_ivm, treated_male_ivm, treated_total_ivm,
                treated_fem_alb, treated_male_alb, treated_total_alb,
                treated_fem_pzq, treated_male_pzq, treated_total_pzq,
                
                coverage_percent_ivm, coverage_percent_alb, coverage_percent_pzq,
                
                sae_fem_ivm, sae_male_ivm, sae_total_ivm,
                sae_fem_alb, sae_male_alb, sae_total_alb,
                sae_fem_pzq, sae_male_pzq, sae_total_pzq,
                
                sae_percent_ivm, sae_percent_alb, sae_percent_pzq,
                
                inked_fem_ivm, inked_male_ivm, inked_total_ivm,
                inked_fem_alb, inked_male_alb, inked_total_alb,
                inked_fem_pzq, inked_male_pzq, inked_total_pzq,
                
                inked_percent_ivm, inked_percent_alb, inked_percent_pzq)
                VALUES
                (:treated_fem_ivm, :treated_male_ivm, :treated_total_ivm,
                :treated_fem_alb, :treated_male_alb, :treated_total_alb,
                :treated_fem_pzq, :treated_male_pzq, :treated_total_pzq,
                
                :coverage_percent_ivm, :coverage_percent_alb, :coverage_percent_pzq,
                
                :sae_fem_ivm, :sae_male_ivm, :sae_total_ivm,
                :sae_fem_alb, :sae_male_alb, :sae_total_alb,
                :sae_fem_pzq, :sae_male_pzq, :sae_total_pzq,
                
                :sae_percent_ivm, :sae_percent_alb, :sae_percent_pzq,
                
                :inked_fem_ivm, :inked_male_ivm, :inked_total_ivm,
                :inked_fem_alb, :inked_male_alb, :inked_total_alb,
                :inked_fem_pzq, :inked_male_pzq, :inked_total_pzq,
                
                :inked_percent_ivm, :inked_percent_alb, :inked_percent_pzq)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':treated_fem_ivm' => $data['treated_fem_ivm'],
            ':treated_male_ivm' => $data['treated_male_ivm'],
            ':treated_total_ivm' => $data['treated_total_ivm'],

            ':treated_fem_alb' => $data['treated_fem_alb'],
            ':treated_male_alb' => $data['treated_male_alb'],
            ':treated_total_alb' => $data['treated_total_alb'],

            ':treated_fem_pzq' => $data['treated_fem_pzq'],
            ':treated_male_pzq' => $data['treated_male_pzq'],
            ':treated_total_pzq' => $data['treated_total_pzq'],

            ':coverage_percent_ivm' => $data['coverage_percent_ivm'],
            ':coverage_percent_alb' => $data['coverage_percent_alb'],
            ':coverage_percent_pzq' => $data['coverage_percent_pzq'],

            ':sae_fem_ivm' => $data['sae_fem_ivm'],
            ':sae_male_ivm' => $data['sae_male_ivm'],
            ':sae_total_ivm' => $data['sae_total_ivm'],

            ':sae_fem_alb' => $data['sae_fem_alb'],
            ':sae_male_alb' => $data['sae_male_alb'],
            ':sae_total_alb' => $data['sae_total_alb'],

            ':sae_fem_pzq' => $data['sae_fem_pzq'],
            ':sae_male_pzq' => $data['sae_male_pzq'],
            ':sae_total_pzq' => $data['sae_total_pzq'],

            ':sae_percent_ivm' => $data['sae_percent_ivm'],
            ':sae_percent_alb' => $data['sae_percent_alb'],
            ':sae_percent_pzq' => $data['sae_percent_pzq'],

            ':inked_fem_ivm' => $data['inked_fem_ivm'],
            ':inked_male_ivm' => $data['inked_male_ivm'],
            ':inked_total_ivm' => $data['inked_total_ivm'],

            ':inked_fem_alb' => $data['inked_fem_alb'],
            ':inked_male_alb' => $data['inked_male_alb'],
            ':inked_total_alb' => $data['inked_total_alb'],

            ':inked_fem_pzq' => $data['inked_fem_pzq'],
            ':inked_male_pzq' => $data['inked_male_pzq'],
            ':inked_total_pzq' => $data['inked_total_pzq'],

            ':inked_percent_ivm' => $data['inked_percent_ivm'],
            ':inked_percent_alb' => $data['inked_percent_alb'],
            ':inked_percent_pzq' => $data['inked_percent_pzq'],
        ];

        return $query->execute($parameters);
    }
     //medicines
    public function addMedicines($data) {
        $sql = "INSERT INTO dtw_district_submissions
                (ivm_opening_balance, alb_opening_balance, pzq_opening_balance,
                ivm_received, alb_received, pzq_received,
                ivm_total, alb_total, pzq_total,
                ivm_used, alb_used, pzq_used,
                ivm_damaged_lost, alb_damaged_lost, pzq_damaged_lost,
                ivm_remaining, alb_remaining, pzq_remaining,
                ivm_batch_number, alb_batch_number, pzq_batch_number,
                ivm_expiry_date, alb_expiry_date, pzq_expiry_date)
                VALUES
                (:ivm_opening_balance, :alb_opening_balance, :pzq_opening_balance,
                :ivm_received, :alb_received, :pzq_received,
                :ivm_total, :alb_total, :pzq_total,
                :ivm_used, :alb_used, :pzq_used,
                :ivm_damaged_lost, :alb_damaged_lost, :pzq_damaged_lost,
                :ivm_remaining, :alb_remaining, :pzq_remaining,
                :ivm_batch_number, :alb_batch_number, :pzq_batch_number,
                :ivm_expiry_date, :alb_expiry_date, :pzq_expiry_date)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':ivm_opening_balance' => $data['ivm_opening_balance'],
            ':alb_opening_balance' => $data['alb_opening_balance'],
            ':pzq_opening_balance' => $data['pzq_opening_balance'],

            ':ivm_received'        => $data['ivm_received'],
            ':alb_received'        => $data['alb_received'],
            ':pzq_received'        => $data['pzq_received'],

            ':ivm_total'           => $data['ivm_total'],
            ':alb_total'           => $data['alb_total'],
            ':pzq_total'           => $data['pzq_total'],

            ':ivm_used'            => $data['ivm_used'],
            ':alb_used'            => $data['alb_used'],
            ':pzq_used'            => $data['pzq_used'],

            ':ivm_damaged_lost'    => $data['ivm_damaged_lost'],
            ':alb_damaged_lost'    => $data['alb_damaged_lost'],
            ':pzq_damaged_lost'    => $data['pzq_damaged_lost'],

            ':ivm_remaining'       => $data['ivm_remaining'],
            ':alb_remaining'       => $data['alb_remaining'],
            ':pzq_remaining'       => $data['pzq_remaining'],

            ':ivm_batch_number'    => $data['ivm_batch_number'],
            ':alb_batch_number'    => $data['alb_batch_number'],
            ':pzq_batch_number'    => $data['pzq_batch_number'],

            ':ivm_expiry_date'     => $data['ivm_expiry_date'],
            ':alb_expiry_date'     => $data['alb_expiry_date'],
            ':pzq_expiry_date'     => $data['pzq_expiry_date'],
        ];

        return $query->execute($parameters);
    }
     //financial status
    public function addFinancialStatus($data) {
        $sql = "INSERT INTO dtw_district_submissions
                (balance_brought_forward_rti, balance_brought_forward_crown, balance_brought_forward_sci,
                balance_brought_forward_council, balance_brought_forward_other, balance_brought_forward_total,
                cash_received_rti, cash_received_crown, cash_received_sci,
                cash_received_council, cash_received_other, cash_received_total,
                sub_total_rti, sub_total_crown, sub_total_sci,
                sub_total_council, sub_total_other, sub_total_total,
                advocacy_rti, advocacy_crown, advocacy_sci,
                advocacy_council, advocacy_other, advocacy_total,
                training_rti, training_crown, training_sci,
                training_council, training_other, training_total,
                mda_rti, mda_crown, mda_sci,
                mda_council, mda_other, mda_total,
                me_supervision_rti, me_supervision_crown, me_supervision_sci,
                me_supervision_council, me_supervision_other, me_supervision_total,
                other_rti, other_crown, other_sci,
                other_council, other_other, other_total,
                total_cost_rti, total_cost_crown, total_cost_sci,
                total_cost_council, total_cost_other, total_cost_total,
                balance_remaining_rti, balance_remaining_crown, balance_remaining_sci,
                balance_remaining_council, balance_remaining_other, balance_remaining_total)
                VALUES
                (:balance_brought_forward_rti, :balance_brought_forward_crown, :balance_brought_forward_sci,
                :balance_brought_forward_council, :balance_brought_forward_other, :balance_brought_forward_total,
                :cash_received_rti, :cash_received_crown, :cash_received_sci,
                :cash_received_council, :cash_received_other, :cash_received_total,
                :sub_total_rti, :sub_total_crown, :sub_total_sci,
                :sub_total_council, :sub_total_other, :sub_total_total,
                :advocacy_rti, :advocacy_crown, :advocacy_sci,
                :advocacy_council, :advocacy_other, :advocacy_total,
                :training_rti, :training_crown, :training_sci,
                :training_council, :training_other, :training_total,
                :mda_rti, :mda_crown, :mda_sci,
                :mda_council, :mda_other, :mda_total,
                :me_supervision_rti, :me_supervision_crown, :me_supervision_sci,
                :me_supervision_council, :me_supervision_other, :me_supervision_total,
                :other_rti, :other_crown, :other_sci,
                :other_council, :other_other, :other_total,
                :total_cost_rti, :total_cost_crown, :total_cost_sci,
                :total_cost_council, :total_cost_other, :total_cost_total,
                :balance_remaining_rti, :balance_remaining_crown, :balance_remaining_sci,
                :balance_remaining_council, :balance_remaining_other, :balance_remaining_total)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':balance_brought_forward_rti'       => $data['balance_brought_forward_rti'],
            ':balance_brought_forward_crown'     => $data['balance_brought_forward_crown'],
            ':balance_brought_forward_sci'       => $data['balance_brought_forward_sci'],
            ':balance_brought_forward_council'   => $data['balance_brought_forward_council'],
            ':balance_brought_forward_other'     => $data['balance_brought_forward_other'],
            ':balance_brought_forward_total'     => $data['balance_brought_forward_total'],

            ':cash_received_rti'                 => $data['cash_received_rti'],
            ':cash_received_crown'               => $data['cash_received_crown'],
            ':cash_received_sci'                 => $data['cash_received_sci'],
            ':cash_received_council'             => $data['cash_received_council'],
            ':cash_received_other'               => $data['cash_received_other'],
            ':cash_received_total'               => $data['cash_received_total'],

            ':sub_total_rti'                     => $data['sub_total_rti'],
            ':sub_total_crown'                   => $data['sub_total_crown'],
            ':sub_total_sci'                     => $data['sub_total_sci'],
            ':sub_total_council'                 => $data['sub_total_council'],
            ':sub_total_other'                   => $data['sub_total_other'],
            ':sub_total_total'                   => $data['sub_total_total'],

            ':activity_rti'                      => $data['activity_rti'],
            ':activity_crown'                    => $data['activity_crown'],
            ':activity_sci'                      => $data['activity_sci'],
            ':activity_council'                  => $data['activity_council'],
            ':activity_other'                    => $data['activity_other'],
            ':activity_total'                    => $data['activity_total'],

            ':advocacy_rti'                      => $data['advocacy_rti'],
            ':advocacy_crown'                    => $data['advocacy_crown'],
            ':advocacy_sci'                      => $data['advocacy_sci'],
            ':advocacy_council'                  => $data['advocacy_council'],
            ':advocacy_other'                    => $data['advocacy_other'],
            ':advocacy_total'                    => $data['advocacy_total'],

            ':training_rti'                      => $data['training_rti'],
            ':training_crown'                    => $data['training_crown'],
            ':training_sci'                      => $data['training_sci'],
            ':training_council'                  => $data['training_council'],
            ':training_other'                    => $data['training_other'],
            ':training_total'                    => $data['training_total'],

            ':mda_rti'                            => $data['mda_rti'],
            ':mda_crown'                          => $data['mda_crown'],
            ':mda_sci'                            => $data['mda_sci'],
            ':mda_council'                        => $data['mda_council'],
            ':mda_other'                          => $data['mda_other'],
            ':mda_total'                          => $data['mda_total'],

            ':me_supervision_rti'                 => $data['me_supervision_rti'],
            ':me_supervision_crown'               => $data['me_supervision_crown'],
            ':me_supervision_sci'                 => $data['me_supervision_sci'],
            ':me_supervision_council'             => $data['me_supervision_council'],
            ':me_supervision_other'               => $data['me_supervision_other'],
            ':me_supervision_total'               => $data['me_supervision_total'],

            ':other_rti'                          => $data['other_rti'],
            ':other_crown'                        => $data['other_crown'],
            ':other_sci'                          => $data['other_sci'],
            ':other_council'                      => $data['other_council'],
            ':other_other'                        => $data['other_other'],
            ':other_total'                        => $data['other_total'],

            ':total_cost_rti'                      => $data['total_cost_rti'],
            ':total_cost_crown'                    => $data['total_cost_crown'],
            ':total_cost_sci'                      => $data['total_cost_sci'],
            ':total_cost_council'                  => $data['total_cost_council'],
            ':total_cost_other'                    => $data['total_cost_other'],
            ':total_cost_total'                    => $data['total_cost_total'],

            ':balance_remaining_rti'               => $data['balance_remaining_rti'],
            ':balance_remaining_crown'             => $data['balance_remaining_crown'],
            ':balance_remaining_sci'               => $data['balance_remaining_sci'],
            ':balance_remaining_council'           => $data['balance_remaining_council'],
            ':balance_remaining_other'             => $data['balance_remaining_other'],
            ':balance_remaining_total'             => $data['balance_remaining_total'],
        ];

        return $query->execute($parameters);
    }
          /** ---------------- HEALTH FACILITY SUMMARY FORM SUBMITTING DATA MODULARY-------------------- **/
    // adding data to the database
     //General details
    public function hfAddGeneralDetails($data) 
    {
        $sql = "INSERT INTO hfacility_general_data
                (disease, hfacility_name, ward, district, region,
                facility_level, registration_number, mda_start_date, mda_end_date)
                VALUES
                (:disease, :hfacility_name, :ward, :district, :region,
                :facility_level, :registration_number, :mda_start_date, :mda_end_date)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':disease'             => $data['disease'],
            ':hfacility_name'      => $data['hfacility_name'],
            ':ward'                => $data['ward'],
            ':district'            => $data['district'],
            ':region'              => $data['region'],
            ':facility_level'      => $data['facility_level'],
            ':registration_number' => $data['registration_number'],
            ':mda_start_date'      => $data['mda_start_date'],
            ':mda_end_date'        => $data['mda_end_date'],
        ];

        return $query->execute($parameters);
    }

     //general statistics
    public function hfAddGeneralStatistics($data)
    {
        $sql = "INSERT INTO hfacility_general_statistics
                (hfacility_id, number_of_villages, number_of_hamlets, number_of_households, number_of_primary_schools)
                VALUES
                (:hfacility_id, :number_of_villages, :number_of_hamlets, :number_of_households, :number_of_primary_schools)";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id'          => $data['hfacility_id'], // comes from hfAddGeneralDetails insert ID
            ':number_of_villages'    => $data['number_of_villages'],
            ':number_of_hamlets'     => $data['number_of_hamlets'],
            ':number_of_households'  => $data['number_of_households'],
            ':number_of_primary_schools' => $data['number_of_primary_schools'],
        ];

        return $query->execute($parameters);
    }

     //advocacy & social mobilization
    public function hfAddAdvocacy($data)
    {
        $sql = "INSERT INTO hfacility_advocacy (
            hfacility_id,
            villages_fem, villages_male, villages_total,
            ward_fem, ward_male, ward_total,
            councilors_fem, councilors_male, councilors_total,
            citizens_fem, citizens_male, citizens_total,
            total_fem, total_male, total_total,
            meetings_villages, meetings_ward, meetings_councilors, meetings_citizens, meetings_total,
            other_advocacy_activities
        ) VALUES (
            :hfacility_id,
            :villages_fem, :villages_male, :villages_total,
            :ward_fem, :ward_male, :ward_total,
            :councilors_fem, :councilors_male, :councilors_total,
            :citizens_fem, :citizens_male, :citizens_total,
            :total_fem, :total_male, :total_total,
            :meetings_villages, :meetings_ward, :meetings_councilors, :meetings_citizens, :meetings_total,
            :other_advocacy_activities
        )";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id' => $data['hfacility_id'],

            ':villages_fem' => $data['villages_fem'],
            ':villages_male' => $data['villages_male'],
            ':villages_total' => $data['villages_total'],

            ':ward_fem' => $data['ward_fem'],
            ':ward_male' => $data['ward_male'],
            ':ward_total' => $data['ward_total'],

            ':councilors_fem' => $data['councilors_fem'],
            ':councilors_male' => $data['councilors_male'],
            ':councilors_total' => $data['councilors_total'],

            ':citizens_fem' => $data['citizens_fem'],
            ':citizens_male' => $data['citizens_male'],
            ':citizens_total' => $data['citizens_total'],

            ':total_fem' => $data['total_fem'],
            ':total_male' => $data['total_male'],
            ':total_total' => $data['total_total'],

            ':meetings_villages' => $data['meetings_villages'],
            ':meetings_ward' => $data['meetings_ward'],
            ':meetings_councilors' => $data['meetings_councilors'],
            ':meetings_citizens' => $data['meetings_citizens'],
            ':meetings_total' => $data['meetings_total'],

            ':other_advocacy_activities' => $data['other_advocacy_activities'],
        ];

        return $query->execute($parameters);
    }

     //training
    public function hfAddTraining($data)
    {
        $sql = "INSERT INTO `hfacility_training` (
            `hfacility_id`,
            `frontline_hw_new_fem`, `frontline_hw_new_male`, `frontline_hw_new_total`,
            `frontline_hw_retrained_fem`, `frontline_hw_retrained_male`, `frontline_hw_retrained_total`,
            `teachers_new_fem`, `teachers_new_male`, `teachers_new_total`,
            `teachers_retrained_fem`, `teachers_retrained_male`, `teachers_retrained_total`,
            `drug_distributors_new_fem`, `drug_distributors_new_male`, `drug_distributors_new_total`,
            `drug_distributors_retrained_fem`, `drug_distributors_retrained_male`, `drug_distributors_retrained_total`
        ) VALUES (
            :hfacility_id,
            :frontline_hw_new_fem, :frontline_hw_new_male, :frontline_hw_new_total,
            :frontline_hw_retrained_fem, :frontline_hw_retrained_male, :frontline_hw_retrained_total,
            :teachers_new_fem, :teachers_new_male, :teachers_new_total,
            :teachers_retrained_fem, :teachers_retrained_male, :teachers_retrained_total,
            :drug_distributors_new_fem, :drug_distributors_new_male, :drug_distributors_new_total,
            :drug_distributors_retrained_fem, :drug_distributors_retrained_male, :drug_distributors_retrained_total
        )";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id' => $data['hfacility_id'],

            ':frontline_hw_new_fem' => $data['frontline_hw_new_fem'],
            ':frontline_hw_new_male' => $data['frontline_hw_new_male'],
            ':frontline_hw_new_total' => $data['frontline_hw_new_total'],

            ':frontline_hw_retrained_fem' => $data['frontline_hw_retrained_fem'],
            ':frontline_hw_retrained_male' => $data['frontline_hw_retrained_male'],
            ':frontline_hw_retrained_total' => $data['frontline_hw_retrained_total'],

            ':teachers_new_fem' => $data['teachers_new_fem'],
            ':teachers_new_male' => $data['teachers_new_male'],
            ':teachers_new_total' => $data['teachers_new_total'],

            ':teachers_retrained_fem' => $data['teachers_retrained_fem'],
            ':teachers_retrained_male' => $data['teachers_retrained_male'],
            ':teachers_retrained_total' => $data['teachers_retrained_total'],

            ':drug_distributors_new_fem' => $data['drug_distributors_new_fem'],
            ':drug_distributors_new_male' => $data['drug_distributors_new_male'],
            ':drug_distributors_new_total' => $data['drug_distributors_new_total'],

            ':drug_distributors_retrained_fem' => $data['drug_distributors_retrained_fem'],
            ':drug_distributors_retrained_male' => $data['drug_distributors_retrained_male'],
            ':drug_distributors_retrained_total' => $data['drug_distributors_retrained_total'],
        ];

        return $query->execute($parameters);
    }

     //population data
    public function hfAddPopulation($data)
    {
        $sql = "INSERT INTO hfacility_population (
            hfacility_id,
            total_population_fem, total_population_male, total_population_total,
            children_0_5_fem, children_0_5_male, children_0_5_total,
            enrolled_children_fem, enrolled_children_male, enrolled_children_total,
            non_enrolled_children_fem, non_enrolled_children_male, non_enrolled_children_total,
            school_age_total_fem, school_age_total_male, school_age_total_total
        ) VALUES (
            :hfacility_id,
            :total_population_fem, :total_population_male, :total_population_total,
            :children_0_5_fem, :children_0_5_male, :children_0_5_total,
            :enrolled_children_fem, :enrolled_children_male, :enrolled_children_total,
            :non_enrolled_children_fem, :non_enrolled_children_male, :non_enrolled_children_total,
            :school_age_total_fem, :school_age_total_male, :school_age_total_total
        )";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id' => $data['hfacility_id'],

            ':total_population_fem' => $data['total_population_fem'],
            ':total_population_male' => $data['total_population_male'],
            ':total_population_total' => $data['total_population_total'],

            ':children_0_5_fem' => $data['children_0_5_fem'],
            ':children_0_5_male' => $data['children_0_5_male'],
            ':children_0_5_total' => $data['children_0_5_total'],

            ':enrolled_children_fem' => $data['enrolled_children_fem'],
            ':enrolled_children_male' => $data['enrolled_children_male'],
            ':enrolled_children_total' => $data['enrolled_children_total'],

            ':non_enrolled_children_fem' => $data['non_enrolled_children_fem'],
            ':non_enrolled_children_male' => $data['non_enrolled_children_male'],
            ':non_enrolled_children_total' => $data['non_enrolled_children_total'],

            ':school_age_total_fem' => $data['school_age_total_fem'],
            ':school_age_total_male' => $data['school_age_total_male'],
            ':school_age_total_total' => $data['school_age_total_total'],
        ];

        return $query->execute($parameters);
    }

     //coverage
    public function hfAddMDA($data)
    {
        $sql = "INSERT INTO `hfacility_mda` (
            `hfacility_id`,
            `ivm_fem`, `ivm_male`, `ivm_total`,
            `alb_fem`, `alb_male`, `alb_total`,
            `pzq_fem`, `pzq_male`, `pzq_total`,
            `sae_ivm_fem`, `sae_ivm_male`, `sae_ivm_total`,
            `sae_alb_fem`, `sae_alb_male`, `sae_alb_total`,
            `sae_pzq_fem`, `sae_pzq_male`, `sae_pzq_total`,
            `inked_ivm_fem`, `inked_ivm_male`, `inked_ivm_total`,
            `inked_alb_fem`, `inked_alb_male`, `inked_alb_total`,
            `inked_pzq_fem`, `inked_pzq_male`, `inked_pzq_total`
        ) VALUES (
            :hfacility_id,
            :ivm_fem, :ivm_male, :ivm_total,
            :alb_fem, :alb_male, :alb_total,
            :pzq_fem, :pzq_male, :pzq_total,
            :sae_ivm_fem, :sae_ivm_male, :sae_ivm_total,
            :sae_alb_fem, :sae_alb_male, :sae_alb_total,
            :sae_pzq_fem, :sae_pzq_male, :sae_pzq_total,
            :inked_ivm_fem, :inked_ivm_male, :inked_ivm_total,
            :inked_alb_fem, :inked_alb_male, :inked_alb_total,
            :inked_pzq_fem, :inked_pzq_male, :inked_pzq_total
        )";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id' => $data['hfacility_id'],

            ':ivm_fem' => $data['ivm_fem'],
            ':ivm_male' => $data['ivm_male'],
            ':ivm_total' => $data['ivm_total'],

            ':alb_fem' => $data['alb_fem'],
            ':alb_male' => $data['alb_male'],
            ':alb_total' => $data['alb_total'],

            ':pzq_fem' => $data['pzq_fem'],
            ':pzq_male' => $data['pzq_male'],
            ':pzq_total' => $data['pzq_total'],

            ':sae_ivm_fem' => $data['sae_ivm_fem'],
            ':sae_ivm_male' => $data['sae_ivm_male'],
            ':sae_ivm_total' => $data['sae_ivm_total'],

            ':sae_alb_fem' => $data['sae_alb_fem'],
            ':sae_alb_male' => $data['sae_alb_male'],
            ':sae_alb_total' => $data['sae_alb_total'],

            ':sae_pzq_fem' => $data['sae_pzq_fem'],
            ':sae_pzq_male' => $data['sae_pzq_male'],
            ':sae_pzq_total' => $data['sae_pzq_total'],

            ':inked_ivm_fem' => $data['inked_ivm_fem'],
            ':inked_ivm_male' => $data['inked_ivm_male'],
            ':inked_ivm_total' => $data['inked_ivm_total'],

            ':inked_alb_fem' => $data['inked_alb_fem'],
            ':inked_alb_male' => $data['inked_alb_male'],
            ':inked_alb_total' => $data['inked_alb_total'],

            ':inked_pzq_fem' => $data['inked_pzq_fem'],
            ':inked_pzq_male' => $data['inked_pzq_male'],
            ':inked_pzq_total' => $data['inked_pzq_total'],
        ];

        return $query->execute($parameters);
    }

     //medicines
    public function hfAddMeds($data)
    {
        $sql = "INSERT INTO `hfacility_drugs` (
            `hfacility_id`,

            `ivm_opening`, `alb_opening`, `pzq_opening`,
            `ivm_received`, `alb_received`, `pzq_received`,
            `ivm_used`, `alb_used`, `pzq_used`,
            `ivm_damaged`, `alb_damaged`, `pzq_damaged`,

            `ivm_batch`, `alb_batch`, `pzq_batch`,
            `ivm_expiry`, `alb_expiry`, `pzq_expiry`
        ) VALUES (
            :hfacility_id,

            :ivm_opening, :alb_opening, :pzq_opening,
            :ivm_received, :alb_received, :pzq_received,
            :ivm_used, :alb_used, :pzq_used,
            :ivm_damaged, :alb_damaged, :pzq_damaged,

            :ivm_batch, :alb_batch, :pzq_batch,
            :ivm_expiry, :alb_expiry, :pzq_expiry
        )";

        $query = $this->db->prepare($sql);

        $parameters = [
            ':hfacility_id' => $data['hfacility_id'],

            ':ivm_opening' => $data['ivm_opening'],
            ':alb_opening' => $data['alb_opening'],
            ':pzq_opening' => $data['pzq_opening'],

            ':ivm_received' => $data['ivm_received'],
            ':alb_received' => $data['alb_received'],
            ':pzq_received' => $data['pzq_received'],

            ':ivm_used' => $data['ivm_used'],
            ':alb_used' => $data['alb_used'],
            ':pzq_used' => $data['pzq_used'],

            ':ivm_damaged' => $data['ivm_damaged'],
            ':alb_damaged' => $data['alb_damaged'],
            ':pzq_damaged' => $data['pzq_damaged'],

            ':ivm_batch' => $data['ivm_batch'],
            ':alb_batch' => $data['alb_batch'],
            ':pzq_batch' => $data['pzq_batch'],

            ':ivm_expiry' => $data['ivm_expiry'],
            ':alb_expiry' => $data['alb_expiry'],
            ':pzq_expiry' => $data['pzq_expiry'],
        ];

        return $query->execute($parameters);
    }

    //fetching the data from the database for viewing
    public function getFacilityById($facility_id) 
    {
        $sql = "SELECT g.no AS id, g.hfacility_name, g.district 
                FROM geographies g
                WHERE g.no = :id 
                AND g.user_removed = 0
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $facility_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC); 
    }

    public function getFacilityPeriods($hfacility_name)
    {
        $sql = "SELECT DISTINCT 
                    MONTH(created_at) AS month, 
                    YEAR(created_at) AS year
                FROM hfacility_general_data
                WHERE hfacility_name = :hfacility_name
                ORDER BY year DESC, month DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':hfacility_name', $hfacility_name, PDO::PARAM_STR);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Convert to integers
        foreach ($results as &$row) {
            $row['month'] = (int)$row['month'];
            $row['year'] = (int)$row['year'];
        }

        return $results;
    }
    public function getFacilityDataByMonthYear($hfacility_name, $month, $year)
    {
        $sql = "SELECT * 
                FROM hfacility_general_data
                WHERE hfacility_name = :hfacility_name
                AND MONTH(created_at) = :month
                AND YEAR(created_at) = :year";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':hfacility_name', $hfacility_name, PDO::PARAM_STR);
        $stmt->bindParam(':month', $month, PDO::PARAM_INT);
        $stmt->bindParam(':year', $year, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHealthFacilityFullData($hfacility_id)
    {
        // General Details
        $sql = "SELECT * FROM hfacility_general_data WHERE id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $generalDetails = $query->fetch(PDO::FETCH_ASSOC);

        // General Statistics
        $sql = "SELECT * FROM hfacility_general_statistics WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $generalStats = $query->fetch(PDO::FETCH_ASSOC);

        // Advocacy
        $sql = "SELECT * FROM hfacility_advocacy WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $advocacy = $query->fetch(PDO::FETCH_ASSOC);

        // Training
        $sql = "SELECT * FROM hfacility_training WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $training = $query->fetch(PDO::FETCH_ASSOC);

        // Population
        $sql = "SELECT * FROM hfacility_population WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $population = $query->fetch(PDO::FETCH_ASSOC);

        // MDA
        $sql = "SELECT * FROM hfacility_mda WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $mda = $query->fetch(PDO::FETCH_ASSOC);

        // Medicines
        $sql = "SELECT * FROM hfacility_drugs WHERE hfacility_id = :hfacility_id";
        $query = $this->db->prepare($sql);
        $query->execute([':hfacility_id' => $hfacility_id]);
        $meds = $query->fetch(PDO::FETCH_ASSOC);

        // Return everything as one structured array
        return [
            'generalDetails' => $generalDetails,
            'generalStats'   => $generalStats,
            'advocacy'       => $advocacy,
            'training'       => $training,
            'population'     => $population,
            'mda'            => $mda,
            'meds'           => $meds
        ];
    }

    //updating data in the database
    // === General Details (location fields are NOT editable) ===
    public function hfEditGeneralDetails($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_general_data SET
                    disease = :disease,
                    facility_level = :facility_level,
                    registration_number = :registration_number,
                    mda_start_date = :mda_start_date,
                    mda_end_date = :mda_end_date
                WHERE id = :hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':disease', $data['disease']);
        $stmt->bindParam(':facility_level', $data['facility_level']);
        $stmt->bindParam(':registration_number', $data['registration_number']);
        $stmt->bindParam(':mda_start_date', $data['mda_start_date']);
        $stmt->bindParam(':mda_end_date', $data['mda_end_date']);
        $stmt->bindParam(':hfacility_id', $hfacility_id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // === General Statistics ===
    public function hfEditGeneralStatistics($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_general_statistics SET
                    number_of_villages = :number_of_villages,
                    number_of_hamlets = :number_of_hamlets,
                    number_of_households = :number_of_households,
                    number_of_primary_schools = :number_of_primary_schools
                WHERE hfacility_id = :hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':number_of_villages',       $data['number_of_villages']);
        $stmt->bindParam(':number_of_hamlets',        $data['number_of_hamlets']);
        $stmt->bindParam(':number_of_households',     $data['number_of_households']);
        $stmt->bindParam(':number_of_primary_schools',$data['number_of_primary_schools']);
        $stmt->bindParam(':hfacility_id',             $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // === Advocacy ===
    public function hfEditAdvocacy($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_advocacy SET
                    villages_fem=:villages_fem, villages_male=:villages_male, villages_total=:villages_total,
                    ward_fem=:ward_fem, ward_male=:ward_male, ward_total=:ward_total,
                    councilors_fem=:councilors_fem, councilors_male=:councilors_male, councilors_total=:councilors_total,
                    citizens_fem=:citizens_fem, citizens_male=:citizens_male, citizens_total=:citizens_total,
                    total_fem=:total_fem, total_male=:total_male, total_total=:total_total,
                    meetings_villages=:meetings_villages, meetings_ward=:meetings_ward,
                    meetings_councilors=:meetings_councilors, meetings_citizens=:meetings_citizens, meetings_total=:meetings_total,
                    other_advocacy_activities=:other_advocacy_activities
                WHERE hfacility_id=:hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':villages_fem', $data['villages_fem']);
        $stmt->bindParam(':villages_male', $data['villages_male']);
        $stmt->bindParam(':villages_total', $data['villages_total']);
        $stmt->bindParam(':ward_fem', $data['ward_fem']);
        $stmt->bindParam(':ward_male', $data['ward_male']);
        $stmt->bindParam(':ward_total', $data['ward_total']);
        $stmt->bindParam(':councilors_fem', $data['councilors_fem']);
        $stmt->bindParam(':councilors_male', $data['councilors_male']);
        $stmt->bindParam(':councilors_total', $data['councilors_total']);
        $stmt->bindParam(':citizens_fem', $data['citizens_fem']);
        $stmt->bindParam(':citizens_male', $data['citizens_male']);
        $stmt->bindParam(':citizens_total', $data['citizens_total']);
        $stmt->bindParam(':total_fem', $data['total_fem']);
        $stmt->bindParam(':total_male', $data['total_male']);
        $stmt->bindParam(':total_total', $data['total_total']);
        $stmt->bindParam(':meetings_villages', $data['meetings_villages']);
        $stmt->bindParam(':meetings_ward', $data['meetings_ward']);
        $stmt->bindParam(':meetings_councilors', $data['meetings_councilors']);
        $stmt->bindParam(':meetings_citizens', $data['meetings_citizens']);
        $stmt->bindParam(':meetings_total', $data['meetings_total']);
        $stmt->bindParam(':other_advocacy_activities', $data['other_advocacy_activities']);
        $stmt->bindParam(':hfacility_id', $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // === Training ===
    public function hfEditTraining($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_training SET
                    frontline_hw_new_fem=:frontline_hw_new_fem, frontline_hw_new_male=:frontline_hw_new_male, frontline_hw_new_total=:frontline_hw_new_total,
                    frontline_hw_retrained_fem=:frontline_hw_retrained_fem, frontline_hw_retrained_male=:frontline_hw_retrained_male, frontline_hw_retrained_total=:frontline_hw_retrained_total,
                    teachers_new_fem=:teachers_new_fem, teachers_new_male=:teachers_new_male, teachers_new_total=:teachers_new_total,
                    teachers_retrained_fem=:teachers_retrained_fem, teachers_retrained_male=:teachers_retrained_male, teachers_retrained_total=:teachers_retrained_total,
                    drug_distributors_new_fem=:drug_distributors_new_fem, drug_distributors_new_male=:drug_distributors_new_male, drug_distributors_new_total=:drug_distributors_new_total,
                    drug_distributors_retrained_fem=:drug_distributors_retrained_fem, drug_distributors_retrained_male=:drug_distributors_retrained_male, drug_distributors_retrained_total=:drug_distributors_retrained_total
                WHERE hfacility_id=:hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':frontline_hw_new_fem',            $data['frontline_hw_new_fem']);
        $stmt->bindParam(':frontline_hw_new_male',           $data['frontline_hw_new_male']);
        $stmt->bindParam(':frontline_hw_new_total',          $data['frontline_hw_new_total']);
        $stmt->bindParam(':frontline_hw_retrained_fem',      $data['frontline_hw_retrained_fem']);
        $stmt->bindParam(':frontline_hw_retrained_male',     $data['frontline_hw_retrained_male']);
        $stmt->bindParam(':frontline_hw_retrained_total',    $data['frontline_hw_retrained_total']);
        $stmt->bindParam(':teachers_new_fem',               $data['teachers_new_fem']);
        $stmt->bindParam(':teachers_new_male',              $data['teachers_new_male']);
        $stmt->bindParam(':teachers_new_total',             $data['teachers_new_total']);
        $stmt->bindParam(':teachers_retrained_fem',         $data['teachers_retrained_fem']);
        $stmt->bindParam(':teachers_retrained_male',        $data['teachers_retrained_male']);
        $stmt->bindParam(':teachers_retrained_total',       $data['teachers_retrained_total']);
        $stmt->bindParam(':drug_distributors_new_fem',      $data['drug_distributors_new_fem']);
        $stmt->bindParam(':drug_distributors_new_male',     $data['drug_distributors_new_male']);
        $stmt->bindParam(':drug_distributors_new_total',    $data['drug_distributors_new_total']);
        $stmt->bindParam(':drug_distributors_retrained_fem',$data['drug_distributors_retrained_fem']);
        $stmt->bindParam(':drug_distributors_retrained_male',$data['drug_distributors_retrained_male']);
        $stmt->bindParam(':drug_distributors_retrained_total',$data['drug_distributors_retrained_total']);
        $stmt->bindParam(':hfacility_id', $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // === Population ===
    public function hfEditPopulation($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_population SET
                    total_population_fem=:total_population_fem, total_population_male=:total_population_male, total_population_total=:total_population_total,
                    children_0_5_fem=:children_0_5_fem, children_0_5_male=:children_0_5_male, children_0_5_total=:children_0_5_total,
                    enrolled_children_fem=:enrolled_children_fem, enrolled_children_male=:enrolled_children_male, enrolled_children_total=:enrolled_children_total,
                    non_enrolled_children_fem=:non_enrolled_children_fem, non_enrolled_children_male=:non_enrolled_children_male, non_enrolled_children_total=:non_enrolled_children_total,
                    school_age_total_fem=:school_age_total_fem, school_age_total_male=:school_age_total_male, school_age_total_total=:school_age_total_total
                WHERE hfacility_id=:hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':total_population_fem',        $data['total_population_fem']);
        $stmt->bindParam(':total_population_male',       $data['total_population_male']);
        $stmt->bindParam(':total_population_total',      $data['total_population_total']);
        $stmt->bindParam(':children_0_5_fem',            $data['children_0_5_fem']);
        $stmt->bindParam(':children_0_5_male',           $data['children_0_5_male']);
        $stmt->bindParam(':children_0_5_total',          $data['children_0_5_total']);
        $stmt->bindParam(':enrolled_children_fem',       $data['enrolled_children_fem']);
        $stmt->bindParam(':enrolled_children_male',      $data['enrolled_children_male']);
        $stmt->bindParam(':enrolled_children_total',     $data['enrolled_children_total']);
        $stmt->bindParam(':non_enrolled_children_fem',   $data['non_enrolled_children_fem']);
        $stmt->bindParam(':non_enrolled_children_male',  $data['non_enrolled_children_male']);
        $stmt->bindParam(':non_enrolled_children_total', $data['non_enrolled_children_total']);
        $stmt->bindParam(':school_age_total_fem',        $data['school_age_total_fem']);
        $stmt->bindParam(':school_age_total_male',       $data['school_age_total_male']);
        $stmt->bindParam(':school_age_total_total',      $data['school_age_total_total']);
        $stmt->bindParam(':hfacility_id', $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // === MDA Coverage ===
    public function hfEditMDA($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_mda SET
                    ivm_fem=:ivm_fem, ivm_male=:ivm_male, ivm_total=:ivm_total,
                    alb_fem=:alb_fem, alb_male=:alb_male, alb_total=:alb_total,
                    pzq_fem=:pzq_fem, pzq_male=:pzq_male, pzq_total=:pzq_total,
                    sae_ivm_fem=:sae_ivm_fem, sae_ivm_male=:sae_ivm_male, sae_ivm_total=:sae_ivm_total,
                    sae_alb_fem=:sae_alb_fem, sae_alb_male=:sae_alb_male, sae_alb_total=:sae_alb_total,
                    sae_pzq_fem=:sae_pzq_fem, sae_pzq_male=:sae_pzq_male, sae_pzq_total=:sae_pzq_total,
                    inked_ivm_fem=:inked_ivm_fem, inked_ivm_male=:inked_ivm_male, inked_ivm_total=:inked_ivm_total,
                    inked_alb_fem=:inked_alb_fem, inked_alb_male=:inked_alb_male, inked_alb_total=:inked_alb_total,
                    inked_pzq_fem=:inked_pzq_fem, inked_pzq_male=:inked_pzq_male, inked_pzq_total=:inked_pzq_total
                WHERE hfacility_id=:hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':ivm_fem',          $data['ivm_fem']);
        $stmt->bindParam(':ivm_male',         $data['ivm_male']);
        $stmt->bindParam(':ivm_total',        $data['ivm_total']);
        $stmt->bindParam(':alb_fem',          $data['alb_fem']);
        $stmt->bindParam(':alb_male',         $data['alb_male']);
        $stmt->bindParam(':alb_total',        $data['alb_total']);
        $stmt->bindParam(':pzq_fem',          $data['pzq_fem']);
        $stmt->bindParam(':pzq_male',         $data['pzq_male']);
        $stmt->bindParam(':pzq_total',        $data['pzq_total']);
        $stmt->bindParam(':sae_ivm_fem',      $data['sae_ivm_fem']);
        $stmt->bindParam(':sae_ivm_male',     $data['sae_ivm_male']);
        $stmt->bindParam(':sae_ivm_total',    $data['sae_ivm_total']);
        $stmt->bindParam(':sae_alb_fem',      $data['sae_alb_fem']);
        $stmt->bindParam(':sae_alb_male',     $data['sae_alb_male']);
        $stmt->bindParam(':sae_alb_total',    $data['sae_alb_total']);
        $stmt->bindParam(':sae_pzq_fem',      $data['sae_pzq_fem']);
        $stmt->bindParam(':sae_pzq_male',     $data['sae_pzq_male']);
        $stmt->bindParam(':sae_pzq_total',    $data['sae_pzq_total']);
        $stmt->bindParam(':inked_ivm_fem',    $data['inked_ivm_fem']);
        $stmt->bindParam(':inked_ivm_male',   $data['inked_ivm_male']);
        $stmt->bindParam(':inked_ivm_total',  $data['inked_ivm_total']);
        $stmt->bindParam(':inked_alb_fem',    $data['inked_alb_fem']);
        $stmt->bindParam(':inked_alb_male',   $data['inked_alb_male']);
        $stmt->bindParam(':inked_alb_total',  $data['inked_alb_total']);
        $stmt->bindParam(':inked_pzq_fem',    $data['inked_pzq_fem']);
        $stmt->bindParam(':inked_pzq_male',   $data['inked_pzq_male']);
        $stmt->bindParam(':inked_pzq_total',  $data['inked_pzq_total']);
        $stmt->bindParam(':hfacility_id', $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // === Medicines ===
    public function hfEditMeds($hfacility_id, $data)
    {
        $sql = "UPDATE hfacility_drugs SET
                    ivm_opening=:ivm_opening, alb_opening=:alb_opening, pzq_opening=:pzq_opening,
                    ivm_received=:ivm_received, alb_received=:alb_received, pzq_received=:pzq_received,
                    ivm_used=:ivm_used, alb_used=:alb_used, pzq_used=:pzq_used,
                    ivm_damaged=:ivm_damaged, alb_damaged=:alb_damaged, pzq_damaged=:pzq_damaged,
                    ivm_batch=:ivm_batch, alb_batch=:alb_batch, pzq_batch=:pzq_batch,
                    ivm_expiry=:ivm_expiry, alb_expiry=:alb_expiry, pzq_expiry=:pzq_expiry
                WHERE hfacility_id=:hfacility_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':ivm_opening',   $data['ivm_opening']);
        $stmt->bindParam(':alb_opening',   $data['alb_opening']);
        $stmt->bindParam(':pzq_opening',   $data['pzq_opening']);
        $stmt->bindParam(':ivm_received',  $data['ivm_received']);
        $stmt->bindParam(':alb_received',  $data['alb_received']);
        $stmt->bindParam(':pzq_received',  $data['pzq_received']);
        $stmt->bindParam(':ivm_used',      $data['ivm_used']);
        $stmt->bindParam(':alb_used',      $data['alb_used']);
        $stmt->bindParam(':pzq_used',      $data['pzq_used']);
        $stmt->bindParam(':ivm_damaged',   $data['ivm_damaged']);
        $stmt->bindParam(':alb_damaged',   $data['alb_damaged']);
        $stmt->bindParam(':pzq_damaged',   $data['pzq_damaged']);
        $stmt->bindParam(':ivm_batch',     $data['ivm_batch']);
        $stmt->bindParam(':alb_batch',     $data['alb_batch']);
        $stmt->bindParam(':pzq_batch',     $data['pzq_batch']);
        $stmt->bindParam(':ivm_expiry',    $data['ivm_expiry']);
        $stmt->bindParam(':alb_expiry',    $data['alb_expiry']);
        $stmt->bindParam(':pzq_expiry',    $data['pzq_expiry']);
        $stmt->bindParam(':hfacility_id',  $hfacility_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    //getting all health facilities submissions

        /**
     * Get all health facility submissions from the view
     * 
     * @param string|null $district Filter by district (optional)
     * @param string|null $region Filter by region (optional)
     * @param string|null $disease Filter by disease (optional)
     * @return array Array of submission records
     */
    public function getAllSubmissionsView($district = null, $region = null, $disease = null, $year = null, $month = null)
    {
        $sql = "SELECT 
                    hv.*,
                    YEAR(hv.submitted_by) as submission_year,
                    MONTH(hv.submitted_by) as submission_month
                FROM hf_submissions_view hv
                WHERE 1=1";
        
        $params = [];
        
        // Filter by district
        if (!empty($district)) {
            $sql .= " AND hv.district = ?";
            $params[] = $district;
        }
        
        // Filter by region (province)
        if (!empty($region)) {
            $sql .= " AND hv.region = ?";
            $params[] = $region;
        }
        
        // Filter by disease
        if (!empty($disease)) {
            $sql .= " AND hv.disease = ?";
            $params[] = $disease;
        }
        
        // Filter by year (using submitted_by which is created_at from general_data)
        if (!empty($year)) {
            $sql .= " AND YEAR(hv.submitted_by) = ?";
            $params[] = $year;
        }
        
        // Filter by month (using submitted_by which is created_at from general_data)
        if (!empty($month)) {
            $sql .= " AND MONTH(hv.submitted_by) = ?";
            $params[] = $month;
        }
        
        $sql .= " ORDER BY hv.submitted_by DESC";
        
        $query = $this->db->prepare($sql);
        $query->execute($params);
        
        return $query->fetchAll();
    }

    public function getSubmissionsSummary($district = null)
    {
        try {
            $sql = "
                SELECT 
                    COUNT(*) as total_facilities,
                    COALESCE(SUM(population_total_total), 0) as total_population,
                    COALESCE(SUM(coverage_ivm_total + coverage_alb_total + coverage_pzq_total), 0) as total_treated
                FROM hf_submissions_view
                WHERE 1=1
            ";
            
            $params = [];
            
            if ($district) {
                $sql .= " AND district = :district";
                $params[':district'] = $district;
            }
            
            $query = $this->db->prepare($sql);
            
            if (!empty($params)) {
                $query->execute($params);
            } else {
                $query->execute();
            }
            
            $result = $query->fetch(PDO::FETCH_ASSOC);
            
            // Calculate trained people
            $sqlTrained = "
                SELECT 
                    COALESCE(SUM(
                        trainings_frontline_hw_new_total +
                        trainings_frontline_hw_retrained_total +
                        trainings_teachers_new_total +
                        trainings_teachers_retrained_total +
                        trainings_drug_distributors_new_total +
                        trainings_drug_distributors_retrained_total
                    ), 0) as total_trained
                FROM hf_submissions_view
                WHERE 1=1
            ";
            
            if ($district) {
                $sqlTrained .= " AND district = :district";
            }
            
            $queryTrained = $this->db->prepare($sqlTrained);
            
            if ($district) {
                $queryTrained->execute([':district' => $district]);
            } else {
                $queryTrained->execute();
            }
            
            $trainedResult = $queryTrained->fetch(PDO::FETCH_ASSOC);
            
            // Calculate coverage percentage
            $sqlCoverage = "
                SELECT 
                    COALESCE(SUM(population_school_age_total), 0) as school_age_total,
                    COALESCE(SUM(coverage_ivm_total + coverage_alb_total + coverage_pzq_total), 0) as treated_total
                FROM hf_submissions_view
                WHERE 1=1
            ";
            
            if ($district) {
                $sqlCoverage .= " AND district = :district";
            }
            
            $queryCoverage = $this->db->prepare($sqlCoverage);
            
            if ($district) {
                $queryCoverage->execute([':district' => $district]);
            } else {
                $queryCoverage->execute();
            }
            
            $coverageResult = $queryCoverage->fetch(PDO::FETCH_ASSOC);
            
            $coveragePercentage = ($coverageResult['school_age_total'] > 0) ? 
                round(($coverageResult['treated_total'] / ($coverageResult['school_age_total'] * 3)) * 100, 1) : 0;
            
            // Merge results
            $result['total_trained'] = $trainedResult['total_trained'] ?? 0;
            $result['coverage_percentage'] = $coveragePercentage;
            
            return $result;
            
        } catch (PDOException $e) {
            error_log("Error fetching summary: " . $e->getMessage());
            return [
                'total_facilities' => 0,
                'total_population' => 0,
                'total_treated' => 0,
                'total_trained' => 0,
                'coverage_percentage' => 0
            ];
        }
    }

    //downloading health facility summary data
    // In your Health_facility_model.php
    public function get_submissions_with_filters($filters = [])
    {
        try {
            $sql = "SELECT * FROM hf_submissions_view WHERE 1=1";
            $params = [];
            
            // Apply region filter
            if (!empty($filters['region'])) {
                $sql .= " AND province = :region";
                $params[':region'] = $filters['region'];
            }
            
            // Apply district filter
            if (!empty($filters['district'])) {
                $sql .= " AND district = :district";
                $params[':district'] = $filters['district'];
            }
            
            // Apply disease filter
            if (!empty($filters['disease'])) {
                $sql .= " AND disease = :disease";
                $params[':disease'] = $filters['disease'];
            }
            
            // Apply year filter
            if (!empty($filters['year'])) {
                $sql .= " AND YEAR(submitted_by) = :year";
                $params[':year'] = $filters['year'];
            }
            
            // Apply month filter
            if (!empty($filters['month'])) {
                $sql .= " AND MONTH(submitted_by) = :month";
                $params[':month'] = $filters['month'];
            }
            
            // Order by submission date (most recent first)
            $sql .= " ORDER BY submitted_by DESC";
            
            // Prepare and execute query
            $query = $this->db->prepare($sql);
            
            if (!empty($params)) {
                $query->execute($params);
            } else {
                $query->execute();
            }
            
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            
            return $result;
            
        } catch (PDOException $e) {
            error_log("Error fetching filtered submissions: " . $e->getMessage());
            return [];
        }
    }
}