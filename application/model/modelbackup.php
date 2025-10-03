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

    
    /**
     ** For user navigation, see sections based on whether your council is treating 
     */

     public function is_council_treating_ifa($district){
        $sql = "SELECT ivm_treat FROM microplan_2025 WHERE district =:district";
        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district); 
        $query->execute($parameters);
        return $query->fetch();
    }
    public function get_dtw_protocols_treating($council){
        $sql = "SELECT pzq_treat,abz_treat FROM microplan_2025 WHERE council =:council";
        $query = $this->db->prepare($sql);
        $parameters = array(':council' => $council); 
        $query->execute($parameters);
        return $query->fetch();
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
    
    return $query->fetchAll();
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
        
        return $query->fetchAll();
    }


    //This is where councils are more than one for the submissions page for DTW 
    public function facilities_list($councils) {
        // Check if the input is a JSON string or a regular string
        $isJson = json_decode($councils, true);

        // If it's a valid JSON string, decode it into an array
        if (json_last_error() === JSON_ERROR_NONE && is_array($isJson)) {
            $councilsArray = $isJson;
        } else {
            // Otherwise, treat it as a single string and convert it to an array
            $councilsArray = [$councils];
        }

        // Convert array into a comma-separated string of quoted values
        $councils_string = implode(",", array_map(function($item) {
            return "'" . htmlspecialchars($item, ENT_QUOTES) . "'";
        }, $councilsArray));

        $sql = "SELECT g.council, hfacility_name, abz_treat, pzq_treat 
                FROM geographies g
                JOIN microplan_2025 y ON g.council = y.council
                WHERE g.council IN ($councils_string) AND g.user_removed = 0
                ORDER BY hfacility_name ASC";

        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    public function getAllHFs($district){
        $sql = "SELECT g.hfacility_name, y.district 
                FROM geographies g
                JOIN microplan_2024 y ON g.district = y.district 
                WHERE g.district = :district AND g.user_removed = 0
                ORDER BY g.hfacility_name ASC;";

        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district); 
        $query->execute($parameters);

        return $query->fetchAll();
    }

    //need to pass the month and year as the parameters for    
    public function getAllUnsubmittedHFs($district, $month, $year){
        $sql = "SELECT g.hfacility_name, s.reporting_month, s.reporting_year
                FROM 
                    geographies g 
                LEFT JOIN 
                    submissions_ifa s 
                ON 
                    g.hfacility_name = s.health_facility_name 
                    AND s.reporting_month = :month 
                    AND s.reporting_year = :year
                WHERE 
                    g.district = :district
                    AND g.user_removed = 0
                    AND s.health_facility_name IS NULL
                ORDER BY 
                    g.hfacility_name";

        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district,':month' => $month,':year' => $year); 
        $query->execute($parameters);

        return $query->fetchAll();
    }

    // Get all HFs with unsubmitted commodity stock reports for a particular month   
    public function getAllUnsubmittedStockHFs($district, $month, $year){
        $sql = "SELECT g.hfacility_name, s.reporting_month, s.reporting_year
                FROM 
                    geographies g 
                LEFT JOIN 
                    submissions_stock s 
                ON 
                    g.hfacility_name = s.health_facility_name 
                    AND s.reporting_month = :month 
                    AND s.reporting_year = :year
                WHERE 
                    g.district = :district
                    AND g.user_removed = 0
                    AND s.health_facility_name IS NULL
                ORDER BY 
                    g.hfacility_name";

        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district,':month' => $month,':year' => $year); 
        $query->execute($parameters);

        return $query->fetchAll();
    }   

  /** ---------------- EDITING HF LIST -------------------- **/

    public function districts_list_all($region){
        $sql = "SELECT DISTINCT(district) 
                FROM geographies g 
                WHERE g.region  = :region 
                ORDER BY district ASC";
        
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region); 
        $query->execute($parameters);
        
        return $query->fetchAll();
    }

    public function facilities_list_all($district){
        $sql = "SELECT no, hfacility_name, hsector_type, ta_name
                FROM geographies g 
                WHERE g.district = :district AND user_removed = 0
                ORDER BY hfacility_name ASC";
        
        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district); 
        $query->execute($parameters);
        
        return $query->fetchAll();
    }

    public function update_health_facility($data) {
        $sql = "UPDATE geographies 
                SET hfacility_name = :hfacility_name, hsector_type = :hsector_type, ta_name = :ta_name
                WHERE no = :no";
     
        $parameters = array(
            ':hfacility_name' => $data['hfacility_name'],
            ':hsector_type' => $data['hsector_type'],
            ':ta_name' => $data['ta_name'],
            ':no' => $data['no']
        );
        
        $query = $this->db->prepare($sql);

        // Loop through parameters and bind them dynamically. Ensures NULL ta values are passed correctly using PDO::PARAM_NULL
        foreach ($parameters as $key => $value) {
            $query->bindValue($key, $value, is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        }

        return $query->execute();
    }

    public function delete_health_facility($facilityId) {
        // Set user_removed to 1 to indicate the facility is removed
        $sql = "UPDATE geographies
                SET user_removed = 1 
                WHERE no = :no";

        $query = $this->db->prepare($sql);
        $parameters = array(':no' => $facilityId);
        return $query->execute($parameters);
    }

    public function insert_health_facility($data) {
        try {
            // Generate the placeholders and column names for the $data array
            $placeholders = rtrim(str_repeat('?, ', count($data)), ', ');
            $columns = implode(", ", array_keys($data));
            
            $sql = "INSERT INTO geographies ($columns) VALUES ($placeholders)";
            $query = $this->db->prepare($sql);
            
            $data_values = array_values($data); // Retrieve values of the data array
            return $query->execute($data_values); // Execute the query with the values of the data array

        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

  /** ---------------- FORMS SUBMISSION LOGIC -------------------- **/

   /** ------ DTW ----**/

    public function insert_submission($data) {
        try {
            // Generate the placeholders and column names
            $placeholders = rtrim(str_repeat('?, ', count($data[0])), ', ');
            $columns = implode(", ", array_keys($data[0]));

            // Prepare the SQL query
            $sql = "INSERT INTO submissions_dtw ($columns) VALUES ($placeholders) 
                    ON DUPLICATE KEY UPDATE " . implode(", ", array_map(function($col) { 
                        return "$col = VALUES($col)"; 
                    }, array_keys($data[0])));
        
            $query = $this->db->prepare($sql);
        
            // Execute the query with the modified data
            foreach ($data as $row) {
                $success = $query->execute(array_values($row));
                if (!$success) {
                    return false;
                }
            }
        
            return true;

        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

    public function get_past_dtw_submissions($hf) {
        $sql = "SELECT * FROM submissions_dtw WHERE health_facility = :health_facility";
        $query = $this->db->prepare($sql);
        $parameters = array(':health_facility' => $hf);
        $query->execute($parameters);
        return $query->fetchAll();
    }

   /** ------ IFA ----**/
   
    public function get_total_hfs_in_dist($district){
        $sql = "SELECT count(hfacility_name) as hf_no 
            FROM geographies 
            WHERE district=:district
                AND user_removed = 0";
        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district); 
        $query->execute($parameters);
        return $query->fetch();
    }

    public function insert_hf_submission($data, $region) {

        try {
            // Generate the placeholders and column names for the $data array
            $placeholders = rtrim(str_repeat('?, ', count($data)), ', ');
            $columns = implode(", ", array_keys($data));
            
            // Add the region to the columns and placeholders
            $columns .= ", region";
            $placeholders .= ", ?";
            
            // Prepare the SQL statement
            $sql = "INSERT INTO submissions_ifa ($columns) VALUES ($placeholders)";
            
            // Prepare the query
            $query = $this->db->prepare($sql);
            
            // Append the region value to the array of data values
            $data_values = array_values($data);
            $data_values[] = $region;
            
            // Execute the query with the combined data and region
            $success = $query->execute($data_values);
            
            // Return the success state
            if (!$success) {
                return false;
            }

            return true;
        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }
    
    public function edit_hf_submission($data) {
        
        try {
            $sql = "UPDATE submissions_ifa SET 
                health_facility_incharge = :health_facility_incharge,
                schools_no_tot = :schools_no_tot,
                schools_submitting_tot = :schools_submitting_tot,
                schools_submitting_percentage = :schools_submitting_percentage,
                hsa_tot = :hsa_tot,
                hsa_submitting_tot = :hsa_submitting_tot,
                hsa_submitting_percentage = :hsa_submitting_percentage,
                sch_girls_tot = :sch_girls_tot,
                comm_girls_tot = :comm_girls_tot,
                sch_girls_reg_tot = :sch_girls_reg_tot,
                comm_girls_reg_tot = :comm_girls_reg_tot,
                sch_girls_cov_tot = :sch_girls_cov_tot,
                comm_girls_cov_tot = :comm_girls_cov_tot,
                sch_girls_comp_tot = :sch_girls_comp_tot,
                comm_girls_comp_tot = :comm_girls_comp_tot,
                sch_girls_cov_perc = :sch_girls_cov_perc,
                comm_girls_cov_perc = :comm_girls_cov_perc,
                sch_girls_comp_perc = :sch_girls_comp_perc,
                comm_girls_comp_perc = :comm_girls_comp_perc,
                sch_edu_sessions_planned = :sch_edu_sessions_planned,
                comm_edu_sessions_planned = :comm_edu_sessions_planned,
                sch_edu_sessions_conducted = :sch_edu_sessions_conducted,
                comm_edu_sessions_conducted = :comm_edu_sessions_conducted,
                sch_side_effects_tot = :sch_side_effects_tot,
                comm_side_effects_tot = :comm_side_effects_tot,
                sch_side_effects_perc = :sch_side_effects_perc,
                comm_side_effects_perc = :comm_side_effects_perc,
                health_facility_incharge_name = :health_facility_incharge_name,
                reporting_date = :reporting_date,
                hf_edited_date = :hf_edited_date,
                hf_edited_count = hf_edited_count + 1
                WHERE id = :id";

            // Bind parameters
            $parameters = array(
                ':health_facility_incharge' => $data['health_facility_incharge'],
                ':schools_no_tot' => $data['schools_no_tot'],
                ':schools_submitting_tot' => $data['schools_submitting_tot'],
                ':schools_submitting_percentage' => $data['schools_submitting_percentage'],
                ':hsa_tot' => $data['hsa_tot'],
                ':hsa_submitting_tot' => $data['hsa_submitting_tot'],
                ':hsa_submitting_percentage' => $data['hsa_submitting_percentage'],
                ':sch_girls_tot' => $data['sch_girls_tot'],
                ':comm_girls_tot' => $data['comm_girls_tot'],
                ':sch_girls_reg_tot' => $data['sch_girls_reg_tot'],
                ':comm_girls_reg_tot' => $data['comm_girls_reg_tot'],
                ':sch_girls_cov_tot' => $data['sch_girls_cov_tot'],
                ':comm_girls_cov_tot' => $data['comm_girls_cov_tot'],
                ':sch_girls_comp_tot' => $data['sch_girls_comp_tot'],
                ':comm_girls_comp_tot' => $data['comm_girls_comp_tot'],
                ':sch_girls_cov_perc' => $data['sch_girls_cov_perc'],
                ':comm_girls_cov_perc' => $data['comm_girls_cov_perc'],
                ':sch_girls_comp_perc' => $data['sch_girls_comp_perc'],
                ':comm_girls_comp_perc' => $data['comm_girls_comp_perc'],
                ':sch_edu_sessions_planned' => $data['sch_edu_sessions_planned'],
                ':comm_edu_sessions_planned' => $data['comm_edu_sessions_planned'],
                ':sch_edu_sessions_conducted' => $data['sch_edu_sessions_conducted'],
                ':comm_edu_sessions_conducted' => $data['comm_edu_sessions_conducted'],
                ':sch_side_effects_tot' => $data['sch_side_effects_tot'],
                ':comm_side_effects_tot' => $data['comm_side_effects_tot'],
                ':sch_side_effects_perc' => $data['sch_side_effects_perc'],
                ':comm_side_effects_perc' => $data['comm_side_effects_perc'],
                ':health_facility_incharge_name' => $data['health_facility_incharge_name'],
                ':reporting_date' => $data['reporting_date'],
                ':hf_edited_date'=> date('Y-m-d H:i:s'),
                ':id'=>$data['id'],
            );

            // Prepare and execute the query
            $query = $this->db->prepare($sql);
            $success = $query->execute($parameters);
            //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 

            return $success;

        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

    public function get_past_hf_submission($month, $year,$hf){
        $sql = "SELECT * FROM submissions_ifa WHERE reporting_month = :month AND reporting_year =:year AND health_facility_name=:hf";

        $query = $this->db->prepare($sql);
        $parameters = array(':month' => $month,':year' => $year,':hf' => $hf); 
       // echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 
        $query->execute($parameters);

        return $query->fetchAll();
    }

    public function getDistrictHfData($district, $year, $month) {
        $sql = "SELECT COUNT(health_facility_name) AS hf_submitted_no,
                    SUM(schools_no_tot) AS d_schools_tot, 
                    SUM(sch_girls_tot) AS d_sch_girls_tot,         
                    SUM(comm_girls_tot) AS d_comm_girls_tot,
                    SUM(sch_girls_reg_tot) AS d_sch_girls_reg_tot,  
                    SUM(comm_girls_reg_tot) AS d_comm_girls_reg_tot,
                    SUM(sch_girls_cov_tot) AS d_sch_girls_cov_tot,  
                    SUM(comm_girls_cov_tot) AS d_comm_girls_cov_tot,
                    SUM(sch_girls_comp_tot) AS d_sch_girls_comp_tot,  
                    SUM(comm_girls_comp_tot) AS d_comm_girls_comp_tot,
                    SUM(sch_edu_sessions_planned) AS d_sch_edu_sessions_planned,  
                    SUM(comm_edu_sessions_planned) AS d_comm_edu_sessions_planned,
                    SUM(sch_edu_sessions_conducted) AS d_sch_edu_sessions_conducted,  
                    SUM(comm_edu_sessions_conducted) AS d_comm_edu_sessions_conducted,
                    SUM(sch_side_effects_tot) AS d_sch_side_effects_tot,  
                    SUM(comm_side_effects_tot) AS d_comm_side_effects_tot
                FROM submissions_ifa 
                WHERE district_name = :district 
                AND reporting_month = :month 
                AND reporting_year = :year";

        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district, ':month' => $month, ':year' => $year); 
        $query->execute($parameters);
        
        return $query->fetchAll();
    }

    public function insert_district_submission($data,$year, $month, $district) {
        try {
            // Prepare the SQL query with individual SET clauses
            $sql = "UPDATE submissions_ifa SET 
                dist_dno_name = :dist_dno_name,
                dist_sch_cov_perc = :dist_sch_cov_perc,
                dist_comm_cov_perc = :dist_comm_cov_perc,
                dist_sch_comp_perc = :dist_sch_comp_perc,
                dist_comm_comp_perc = :dist_comm_comp_perc,
                dist_sch_side_eff_perc = :dist_sch_side_eff_perc,
                dist_comm_side_eff_perc = :dist_comm_side_eff_perc,
                dist_dn_name = :dist_dn_name,
                dist_dn_phone = :dist_dn_phone,
                dist_dn_date = :dist_dn_date,
                dist_dho_name = :dist_dho_name,
                dist_dho_phone = :dist_dho_phone,
                dist_dho_date = :dist_dho_date,
                dist_date_submitted = :dist_date_submitted
                WHERE reporting_month = :reporting_month 
                AND reporting_year = :reporting_year 
                AND district_name = :district_name";

                // Bind parameters
                $parameters = array(
                ':dist_dno_name' => $data['dist_dno_name'],
                ':dist_sch_cov_perc' => $data['dist_sch_cov_perc'],
                ':dist_comm_cov_perc' => $data['dist_comm_cov_perc'],
                ':dist_sch_comp_perc' => $data['dist_sch_comp_perc'],
                ':dist_comm_comp_perc' => $data['dist_comm_comp_perc'],
                ':dist_sch_side_eff_perc' => $data['dist_sch_side_eff_perc'],
                ':dist_comm_side_eff_perc' => $data['dist_comm_side_eff_perc'],
                ':dist_dn_name' => $data['dist_dn_name'],
                ':dist_dn_phone' => $data['dist_dn_phone'],
                ':dist_dn_date' => $data['dist_dn_date'],
                ':dist_dho_name' => $data['dist_dho_name'],
                ':dist_dho_phone' => $data['dist_dho_phone'],
                ':dist_dho_date' => $data['dist_dho_date'],
                ':reporting_month' => $month,
                ':reporting_year' => $year,
                ':district_name' => $district,
                ':dist_date_submitted' => date('Y-m-d H:i:s')
                );

            $query = $this->db->prepare($sql);
            $success = $query->execute($parameters);
            //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 

            return $success;
        } catch (PDOException $e) {
            
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

    public function update_district_submission($data,$year, $month, $district) {
        try {
            // Prepare the SQL query with individual SET clauses
            $sql = "UPDATE submissions_ifa SET 
                dist_dno_name = :dist_dno_name,
                dist_sch_cov_perc = :dist_sch_cov_perc,
                dist_comm_cov_perc = :dist_comm_cov_perc,
                dist_sch_comp_perc = :dist_sch_comp_perc,
                dist_comm_comp_perc = :dist_comm_comp_perc,
                dist_sch_side_eff_perc = :dist_sch_side_eff_perc,
                dist_comm_side_eff_perc = :dist_comm_side_eff_perc,
                dist_dn_name = :dist_dn_name,
                dist_dn_phone = :dist_dn_phone,
                dist_dn_date = :dist_dn_date,
                dist_dho_name = :dist_dho_name,
                dist_dho_phone = :dist_dho_phone,
                dist_dho_date = :dist_dho_date,
                dist_edited_date = :dist_edited_date,
                dist_edited_count = dist_edited_count + 1
                WHERE reporting_month = :reporting_month 
                AND reporting_year = :reporting_year 
                AND district_name = :district_name";

                // Bind parameters
                $parameters = array(
                ':dist_dno_name' => $data['dist_dno_name'],
                ':dist_sch_cov_perc' => $data['dist_sch_cov_perc'],
                ':dist_comm_cov_perc' => $data['dist_comm_cov_perc'],
                ':dist_sch_comp_perc' => $data['dist_sch_comp_perc'],
                ':dist_comm_comp_perc' => $data['dist_comm_comp_perc'],
                ':dist_sch_side_eff_perc' => $data['dist_sch_side_eff_perc'],
                ':dist_comm_side_eff_perc' => $data['dist_comm_side_eff_perc'],
                ':dist_dn_name' => $data['dist_dn_name'],
                ':dist_dn_phone' => $data['dist_dn_phone'],
                ':dist_dn_date' => $data['dist_dn_date'],
                ':dist_dho_name' => $data['dist_dho_name'],
                ':dist_dho_phone' => $data['dist_dho_phone'],
                ':dist_dho_date' => $data['dist_dho_date'],
                ':reporting_month' => $month,
                ':reporting_year' => $year,
                ':district_name' => $district,
                ':dist_edited_date' => date('Y-m-d H:i:s')
                );

            $query = $this->db->prepare($sql);
            $success = $query->execute($parameters);
            //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 

            return $success;
        } catch (PDOException $e) {
            
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

    public function getDistrictPastSubmissions($district, $year, $month) {
        $sql = 'SELECT COUNT(health_facility_name) AS hf_submitted_no,
            SUM(schools_no_tot) AS dist_schools_tot, 
            SUM(sch_girls_tot) AS sch_girls_tot,       
            SUM(comm_girls_tot) AS comm_girls_tot,
            SUM(sch_girls_reg_tot) AS sch_girls_reg_tot,  
            SUM(comm_girls_reg_tot) AS comm_girls_reg_tot,
            SUM(sch_girls_cov_tot) AS sch_girls_cov_tot,  
            SUM(comm_girls_cov_tot) AS comm_girls_cov_tot,
            SUM(sch_girls_comp_tot) AS sch_girls_comp_tot,  
            SUM(comm_girls_comp_tot) AS comm_girls_comp_tot,
            SUM(sch_side_effects_tot) AS sch_side_eff_tot,  
            SUM(comm_side_effects_tot) AS comm_side_eff_tot,
            SUM(sch_edu_sessions_planned) AS dist_sch_edu_sessions_planned,  
            SUM(comm_edu_sessions_planned) AS dist_comm_edu_sessions_planned,
            SUM(sch_edu_sessions_conducted) AS dist_sch_edu_sessions_conducted,  
            SUM(comm_edu_sessions_conducted) AS dist_comm_edu_sessions_conducted,
            dist_sch_cov_perc,
            dist_comm_cov_perc,
            dist_sch_comp_perc,
            dist_comm_comp_perc,
            dist_dn_name,
            dist_dn_phone,
            dist_dn_date,
            dist_dho_name,
            dist_dho_phone,
            dist_dho_date,
            dist_dno_name,
            reporting_year as dist_reporting_year,
            reporting_month as dist_reporting_month
            FROM submissions_ifa 
            WHERE district_name = :district 
            AND reporting_month = :month 
            AND reporting_year = :year 
            GROUP BY dist_sch_cov_perc,
            dist_comm_cov_perc,
            dist_sch_comp_perc,
            dist_comm_comp_perc,
            dist_dn_name,
            dist_dn_phone,
            dist_dn_date,
            dist_dho_name,
            dist_dho_phone,
            dist_dho_date,
            dist_dno_name 
            LIMIT 1';

        $query = $this->db->prepare($sql);
        $parameters = array(':district' => $district, ':month' => $month, ':year' => $year); 
        $query->execute($parameters);

        return $query->fetchAll();
    }

   /** ------ COMMODITY STOCK REPORT ----**/
    public function get_past_stock_submission($month, $year, $healthFacility){
        $sql = "SELECT * FROM submissions_stock WHERE reporting_month = :month AND reporting_year =:year AND health_facility_name =:healthFacility";

        $query = $this->db->prepare($sql);
        $parameters = array(':month' => $month,':year' => $year,':healthFacility' => $healthFacility); 
       // echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters); 
        $query->execute($parameters);

        return $query->fetchAll();
    }

    public function insert_stock_submission($data) {
        try {
            // Generate the placeholders and column names for the $data array
            $placeholders = rtrim(str_repeat('?, ', count($data)), ', ');
            $columns = implode(", ", array_keys($data));
            
            // Prepare the SQL statement
            $sql = "INSERT INTO submissions_stock ($columns) VALUES ($placeholders)";
            
            // Prepare the query
            $query = $this->db->prepare($sql);
            
            // Retrieve values of the data array
            $data_values = array_values($data);
            
            // Execute the query with the values of the data array
            $success = $query->execute($data_values);
            
            // Return the success state
            return $success;

        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

    public function edit_stock_submission($data) {
        try {
            // Prepare the SQL statement
            $sql = "UPDATE submissions_stock SET
                health_facility_name = :health_facility_name,
                reporting_date = :reporting_date,
                reporting_month = :reporting_month,
                reporting_year = :reporting_year,
                prepared_by = :prepared_by,
                prepared_by_position = :prepared_by_position,
                checked_by = :checked_by,
                checked_by_position = :checked_by_position,
                packaging_unit = :packaging_unit,
                first_day_stock = :first_day_stock,
                quantity_received_in_month = :quantity_received_in_month,
                quantity_distributed = :quantity_distributed,
                quantity_damaged = :quantity_damaged,
                last_day_stock = :last_day_stock,
                stock_out_within_month = :stock_out_within_month,
                following_month_request = :following_month_request,
                total_hsas = :total_hsas,
                hsa_for_non_school_going_girls = :hsa_for_non_school_going_girls,
                percentage_hsa_for_non_school_going_girls = :percentage_hsa_for_non_school_going_girls,
                total_schools = :total_schools,
                schools_receiving_ifa = :schools_receiving_ifa,
                percentage_schools_receiving_ifa = :percentage_schools_receiving_ifa,
                edited_date = :edited_date,
                edited_count = edited_count + 1
                WHERE id = :id";
            
            // Bind parameters
            $parameters = array(
                ':health_facility_name' => $data['health_facility_name'],
                ':reporting_date'=> $data['reporting_date'],
                ':reporting_month'=> $data['reporting_month'],
                ':reporting_year'=> $data['reporting_year'],
                ':prepared_by'=> $data['prepared_by'],
                ':prepared_by_position'=> $data['prepared_by_position'],
                ':checked_by'=> $data['checked_by'],
                ':checked_by_position'=> $data['checked_by_position'],
                ':packaging_unit'=> $data['packaging_unit'],
                ':first_day_stock'=> $data['first_day_stock'],
                ':quantity_received_in_month'=> $data['quantity_received_in_month'],
                ':quantity_distributed'=> $data['quantity_distributed'],
                ':quantity_damaged'=> $data['quantity_damaged'],
                ':last_day_stock'=> $data['last_day_stock'],
                ':stock_out_within_month'=> $data['stock_out_within_month'],
                ':following_month_request'=> $data['following_month_request'],
                ':total_hsas'=> $data['total_hsas'],
                ':hsa_for_non_school_going_girls'=> $data['hsa_for_non_school_going_girls'],
                ':percentage_hsa_for_non_school_going_girls'=> $data['percentage_hsa_for_non_school_going_girls'],
                ':total_schools'=> $data['total_schools'],
                ':schools_receiving_ifa'=> $data['schools_receiving_ifa'],
                ':percentage_schools_receiving_ifa'=> $data['percentage_schools_receiving_ifa'],
                ':edited_date'=> date('Y-m-d H:i:s'),
                ':id'=> $data['id']
            );

            // Prepare and execute the query
            $query = $this->db->prepare($sql);
            $success = $query->execute($parameters);
            //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters);

            return $success;

        } catch (PDOException $e) {
            // Return the SQL error message
            return "Error: " . $e->getMessage();
        }
    }

  /** ---------------- Summaries Pages-------------------- **/

   /** ------ DTW ----**/

   public function get_summariesData($region) {
    $sql = "SELECT 
                subm.district,
                MAX(subm.max_date_submitted) AS date_submitted_utc,  -- MAX to get the latest date per district
                MAX(COALESCE(subm.reporting_tas, 0)) AS reporting_tas,
                MAX(COALESCE(subm.num_health_facilities, 0)) AS num_health_facilities,  -- MAX to avoid grouping error
                MAX(COALESCE(subm.sth_facilities, 0)) AS sth_facilities,
                MAX(COALESCE(subm.sch_facilities, 0)) AS sch_facilities,
                MAX(COALESCE(subm.total_registered, 0)) AS total_registered,
                MAX(COALESCE(subm.abz_children_treated, 0)) AS abz_children_treated,
                MAX(COALESCE(subm.abz_adult_treated, 0)) AS abz_adult_treated,
                MAX(COALESCE(subm.abz_treated, 0)) AS abz_treated,
                MAX(COALESCE(subm.pzq_children_treated, 0)) AS pzq_children_treated,
                MAX(COALESCE(subm.pzq_adult_treated, 0)) AS pzq_adult_treated,
                MAX(COALESCE(subm.pzq_treated, 0)) AS pzq_treated,
                COALESCE(targets.target_sac_sth, 0) AS target_sac_sth,
                COALESCE(targets.target_sac_sch, 0) AS target_sac_sch,
                COALESCE(targets.target_adult, 0) AS target_adult
            FROM (
                SELECT 
                    region,
                    district,
                    MAX(date_submitted) AS max_date_submitted,
                    COUNT(DISTINCT ta) AS reporting_tas,
                    COUNT(DISTINCT health_facility) AS num_health_facilities,
                    SUM(CASE WHEN abz_tot > 0 AND site_type = 'healthFacility-school' THEN 1 ELSE 0 END) +
                    SUM(CASE WHEN abz_tot > 0 AND site_type = 'healthFacility-village' THEN 1 ELSE 0 END) AS sth_facilities,
                    SUM(CASE WHEN pzq_tot > 0 AND site_type = 'healthFacility-school' THEN 1 ELSE 0 END) +
                    SUM(CASE WHEN pzq_tot > 0 AND site_type = 'healthFacility-village' THEN 1 ELSE 0 END) AS sch_facilities,
                    SUM(COALESCE(reg_tot, 0)) AS total_registered,
                    SUM(COALESCE(abz_5to14_m, 0) + COALESCE(abz_5to14_f, 0)) AS abz_children_treated,    
                    SUM(COALESCE(abz_15plus_m, 0) + COALESCE(abz_15plus_f, 0)) AS abz_adult_treated,     
                    SUM(COALESCE(abz_tot, 0)) AS abz_treated,
                    SUM(COALESCE(pzq_5to14_m, 0) + COALESCE(pzq_5to14_f, 0)) AS pzq_children_treated,   
                    SUM(COALESCE(pzq_15plus_m, 0) + COALESCE(pzq_15plus_f, 0)) AS pzq_adult_treated,    
                    SUM(COALESCE(pzq_tot, 0)) AS pzq_treated
                FROM (
                    SELECT 
                        date_submitted,
                        region, 
                        district, 
                        ta,
                        health_facility, 
                        site_type,
                        facility_name, 
                        COALESCE(reg_tot, 0) AS reg_tot, 
                        COALESCE(abz_tot, 0) AS abz_tot, 
                        COALESCE(pzq_tot, 0) AS pzq_tot,
                        COALESCE(reg_5to14_m, 0) AS reg_5to14_m, 
                        COALESCE(reg_5to14_f, 0) AS reg_5to14_f, 
                        COALESCE(reg_15plus_m, 0) AS reg_15plus_m, 
                        COALESCE(reg_15plus_f, 0) AS reg_15plus_f,
                        COALESCE(pzq_5to14_m, 0) AS pzq_5to14_m, 
                        COALESCE(pzq_5to14_f, 0) AS pzq_5to14_f, 
                        COALESCE(pzq_15plus_m, 0) AS pzq_15plus_m, 
                        COALESCE(pzq_15plus_f, 0) AS pzq_15plus_f,
                        COALESCE(abz_5to14_m, 0) AS abz_5to14_m, 
                        COALESCE(abz_5to14_f, 0) AS abz_5to14_f, 
                        COALESCE(abz_15plus_m, 0) AS abz_15plus_m, 
                        COALESCE(abz_15plus_f, 0) AS abz_15plus_f,
                        ROW_NUMBER() OVER (
                            PARTITION BY 
                                region, district, health_facility, site_type, facility_name, reg_tot, abz_tot, pzq_tot
                            ORDER BY 
                                date_submitted
                        ) AS rn
                    FROM 
                        submissions_dtw
                    WHERE 
                        facility_name IS NOT NULL
                ) AS filtered_data
                WHERE 
                    rn = 1 AND region = :region
                GROUP BY 
                    region, district
            ) AS subm
            LEFT JOIN (
                SELECT 
                    district,
                    SUM(CASE WHEN `sch(sac)` != '' THEN targetted_sac_children ELSE 0 END) AS target_sac_sch,
                    SUM(CASE WHEN `sth(sac)` != '' THEN targetted_sac_children ELSE 0 END) AS target_sac_sth,
                    SUM(targetted_adult_15plus_sch) AS target_adult
                FROM 
                    targetted_2024
                GROUP BY 
                    district
            ) AS targets ON subm.district = targets.district
            RIGHT JOIN (
                SELECT * FROM geographies WHERE user_removed = 0
            ) AS g ON subm.district = g.district
            GROUP BY
                subm.district
            ORDER BY 
                subm.district";
        $query = $this->db->prepare($sql);

        // Bind the :region parameter
        $parameters = array(':region' => $region);
        $query->execute($parameters);

        return $query->fetchAll();
    }

   
    public function check_submission($region, $district){
        $sql = "SELECT DISTINCT region,district FROM submissions_dtw WHERE region = :region AND district =:district ORDER BY district ASC";
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region,':district' => $district); 
    
        $query->execute($parameters);
        return $query->fetchAll();
    }
      
    public function download_region($region) {
    $sql = "SELECT *
            FROM submissions_dtw AS main
            WHERE facility_name IS NOT NULL
              AND region = :region
              AND id = (
                  SELECT MAX(id)
                  FROM submissions_dtw AS sub
                  WHERE sub.district = main.district
                    AND sub.facility_name = main.facility_name
                    AND sub.region = main.region
              )
            ORDER BY district ASC";
            
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region); 

        $query->execute($parameters);
        return $query->fetchAll();
    }

    //get all for download per district
    public function download_district($region, $district) {
    $sql = "SELECT *
            FROM submissions_dtw AS main
            WHERE facility_name IS NOT NULL
              AND region = :region
              AND district = :district
              AND id = (
                  SELECT MAX(id)
                  FROM submissions_dtw AS sub
                  WHERE sub.district = main.district
                    AND sub.facility_name = main.facility_name
                    AND sub.region = main.region
              )
            ORDER BY district ASC";
            
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region, ':district' => $district); 

        $query->execute($parameters);
        return $query->fetchAll();
    }

   /** ------ IFA ----**/

    public function download_district_ifa($region, $district,$year,$month){
        $sql = "SELECT *
                FROM submissions_ifa
                WHERE region = :region
                    AND district_name = :district
                    AND reporting_year = :year
                    AND reporting_month = :month
                ORDER BY district_name ASC";
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region,':district' => $district,':year' => $year, ':month' => $month); 
        //echo '[ PDO DEBUG ]: ' . Helper::debugPDO($sql, $parameters);
        $query->execute($parameters);
        
        return $query->fetchAll();
    }

    public function download_region_ifa($region,$year,$month){
        $sql = "SELECT * FROM submissions_ifa WHERE region = :region AND reporting_year =:year AND reporting_month =:month ORDER BY district_name ASC";
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region,':year' => $year, ':month' => $month); 

        $query->execute($parameters);
        return $query->fetchAll();
    }

    public function ifa_summaries_populate_districts($region,$year,$month){
        $sql = "SELECT 
                    m.district AS district_name,
                    MAX(s.dist_date_submitted) AS dist_date_submitted,
                    COUNT(DISTINCT g.hfacility_name) AS num_facilities_due,
                    COALESCE(s.health_facility_count, 0) AS num_facilities,  
                    COALESCE(s.total_girls, 0) AS total_girls,
                    COALESCE(s.total_registered, 0) AS total_registered,
                    COALESCE(s.total_coverage, 0) AS total_coverage,
                    ROUND(COALESCE(AVG(s.hf_coverage_perc), 0), 2) AS avg_coverage_perc, -- District-level average (rounded)
                    COALESCE(s.total_compliance, 0) AS total_compliance,
                    ROUND(COALESCE(AVG(s.hf_compliance_perc), 0), 2) AS avg_compliance_perc -- District-level average (rounded)
                FROM 
                    microplan_2024 m
                LEFT JOIN 
                    (
                        -- Subquery to compute health facility-level percentages before aggregating
                        SELECT 
                            region, 
                            district_name, 
                            MAX(dist_date_submitted) AS dist_date_submitted,
                            COUNT(DISTINCT health_facility_name) AS health_facility_count,  
                            SUM(sch_girls_tot + comm_girls_tot) AS total_girls,
                            SUM(sch_girls_reg_tot + comm_girls_reg_tot) AS total_registered,
                            SUM(sch_girls_cov_tot + comm_girls_cov_tot) AS total_coverage,
                            SUM(sch_girls_comp_tot + comm_girls_comp_tot) AS total_compliance,
                            
                            -- Calculate HF-level coverage %
                            AVG(
                                ((sch_girls_cov_tot + comm_girls_cov_tot) * 100.0) / (sch_girls_tot + comm_girls_tot)
                            ) AS hf_coverage_perc,
                            
                            -- Calculate HF-level compliance %
                            AVG(
                                ((sch_girls_comp_tot + comm_girls_comp_tot) * 100.0) / (sch_girls_tot + comm_girls_tot)
                            ) AS hf_compliance_perc

                        FROM submissions_ifa 
                        WHERE reporting_month = :month
                          AND reporting_year = :year
                        GROUP BY region, district_name
                    ) s 
                    ON m.district = s.district_name 
                    AND s.region = m.region
                LEFT JOIN (
                    SELECT * FROM geographies WHERE user_removed = 0
                ) AS g ON g.district = m.district
                WHERE 
                    m.region = :region
                    AND m.ifa_treat = 1
                GROUP BY 
                    m.district, s.health_facility_count, s.total_girls, s.total_registered, s.total_coverage, s.total_compliance";
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region,':month' => $month,':year' => $year); 
        $query->execute($parameters);

        return $query->fetchAll();
    }
    
    public function ifa_summaries_populate_districts_annual($region,$year){  
        $sql = "SELECT 
                    m.district AS district_name,
                    MAX(s.dist_date_submitted) AS dist_date_submitted,
                    COUNT(DISTINCT g.hfacility_name) AS num_facilities_due,
                    COALESCE(s.health_facility_count, 0) AS num_facilities,  
                    COALESCE(s.total_girls, 0) AS total_girls,
                    COALESCE(s.total_registered, 0) AS total_registered,
                    COALESCE(s.total_coverage, 0) AS total_coverage,
                    ROUND(COALESCE(AVG(s.hf_coverage_perc), 0), 2) AS avg_coverage_perc, -- District-level average (rounded)
                    COALESCE(s.total_compliance, 0) AS total_compliance,
                    ROUND(COALESCE(AVG(s.hf_compliance_perc), 0), 2) AS avg_compliance_perc -- District-level average (rounded)
                FROM 
                    microplan_2024 m
                LEFT JOIN 
                    (
                        -- Subquery to compute health facility-level percentages before aggregating
                        SELECT 
                            region, 
                            district_name, 
                            MAX(dist_date_submitted) AS dist_date_submitted,
                            COUNT(DISTINCT health_facility_name) AS health_facility_count,  
                            SUM(sch_girls_tot + comm_girls_tot) AS total_girls,
                            SUM(sch_girls_reg_tot + comm_girls_reg_tot) AS total_registered,
                            SUM(sch_girls_cov_tot + comm_girls_cov_tot) AS total_coverage,
                            SUM(sch_girls_comp_tot + comm_girls_comp_tot) AS total_compliance,
                            
                            -- Calculate HF-level coverage %
                            AVG(
                                ((sch_girls_cov_tot + comm_girls_cov_tot) * 100.0) / (sch_girls_tot + comm_girls_tot)
                            ) AS hf_coverage_perc,
                            
                            -- Calculate HF-level compliance %
                            AVG(
                                ((sch_girls_comp_tot + comm_girls_comp_tot) * 100.0) / (sch_girls_tot + comm_girls_tot)
                            ) AS hf_compliance_perc

                        FROM submissions_ifa 
                        WHERE reporting_year = :year
                        GROUP BY region, district_name
                    ) s 
                    ON m.district = s.district_name 
                    AND s.region = m.region
                LEFT JOIN 
                    geographies g 
                    ON g.district = m.district
                WHERE 
                    m.region = :region
                    AND m.ifa_treat = 1
                GROUP BY 
                    m.district, s.health_facility_count, s.total_girls, s.total_registered, s.total_coverage, s.total_compliance";        
        $query = $this->db->prepare($sql);
        $parameters = array(':region' => $region,':year' => $year); 
        $query->execute($parameters);
        return $query->fetchAll();
    }

    /* public function ifa_get_regional_summaries($month,$year){
        $sql = "SELECT s.region,
                    COUNT(DISTINCT(g.hfacility_name)) AS num_facilities_due,
                    COUNT(DISTINCT(s.health_facility_name)) AS num_facilities,
                    COALESCE(SUM(s.sch_girls_reg_tot) + SUM(s.comm_girls_reg_tot), 0) AS tot_registered,
                    COALESCE(SUM(s.sch_girls_cov_tot) + SUM(s.comm_girls_cov_tot), 0) AS tot_coverage,
                    COALESCE(SUM(s.sch_girls_cov_tot) + SUM(s.comm_girls_cov_tot), 0) AS tot_regional_covered
                FROM 
                    submissions_ifa s
                LEFT JOIN
                    geographies g 
                    on g.district=s.district_name
                WHERE s.reporting_month=:month
                AND s.reporting_year=:year
                GROUP BY s.region";
        $query = $this->db->prepare($sql);
        $parameters = array(':month' => $month,':year' => $year); 
        $query->execute($parameters);
        return $query->fetchAll();
    }

    public function ifa_get_regional_summaries_annual($year){
        $sql = "SELECT region,
                    COALESCE(SUM(sch_girls_cov_tot) + SUM(comm_girls_cov_tot), 0) AS tot_regional_covered
                FROM 
                    submissions_ifa
                WHERE reporting_year=:year
                GROUP BY region";
        $query = $this->db->prepare($sql);
        $parameters = array(':year' => $year); 
        $query->execute($parameters);
        return $query->fetchAll();
    } */

}
