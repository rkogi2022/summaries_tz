<?php

class ifa_reports extends Controller {

    public function getRole(){
        if (session_status() === PHP_SESSION_NONE) {
           session_start();
        }
        return $_SESSION['role'];
    }

    public function get_user_district(){
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['districts']) ? $_SESSION['districts'][0] : null; //TODO: Find a way to get multiple 
    }

    public function get_user_region(){
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['region']) ? $_SESSION['region']: null;  
    }

    public function populate_Districts(){

        $region = $_POST['selectedRegion'];

        $districts = $this->model->districts_list($region);

        header('Content-Type: application/json'); 
        echo json_encode($districts);
        exit;
    }

    public function health_facility(){
        // Get the role of the user
        $getRole = $this->getRole();
        $role = isset($getRole) ? $getRole : null;

        $district = $this->get_user_district();
        $health_facilities= $this->model->getAllHFs($district);

        require APP . 'view/_templates/ifa_headers/health_facility_header.php';
        require APP . 'view/ifa/health_facility_report.php';
        require APP . 'view/_templates/footer.php';
    }

    public function get_hfs_list() {
        
        $month = $_POST['month']; 
        $year = $_POST['year'];

        //If district is null, then the next SQL query returns no results, this sets the dropdown to ALL FACILITIES SUBMITTED
        // Check if district is provided (from toggle), else use user district
        $district = isset($_POST['district']) && $_POST['district'] !== 'null' ? $_POST['district'] : $this->get_user_district();
        //$district = $this->get_user_district();

        $health_facilities_unsubmitted = $this->model->getAllUnsubmittedHFs($district, $month, $year);

        header('Content-Type: application/json'); 
        echo json_encode($health_facilities_unsubmitted);
    }

    public function submit_hf_report() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $region= $this->get_user_region();

        //if region is set from the Region Data Toggle, prefer it to the one in the session (program/admin will have null values in session data)
        $post_region_name = isset($_POST['region_name']) ? $_POST['region_name'] : null;
        if (!empty($post_region_name)) {
            $region = $post_region_name; // override if region was selected manually
        }
        
        if(isset($_POST['data'])){
           
            $data = $_POST['data'];
            $pastSubmissions = $this->model->get_past_hf_submission($data["reporting_month"],$data["reporting_year"],$data["health_facility_name"]);
           
            if(count($pastSubmissions) == 0){
            
                foreach ($data as &$value) {
                    if (strpos($value, '%') !== false) {
                      // Remove the percentage symbol from the string
                        $value = str_replace('%', '', $value);
                    }
                }
                
                $success = $this->model->insert_hf_submission($data,$region);
                $msg="Data saved successfully.";
            
            } else {
                $success=false;
                $msg="Health Facility data for the reporting period already submitted";
            }
             
        } else {
            $success=false;
            $msg="Failed to save data.";
        }
    
        header('Content-Type: application/json'); 
        echo json_encode([
            'success' => $success,
            'message' => $msg
        ]);
       
        exit; 
    }

    public function get_past_hf_reports() {
        
        $month = $_POST['month'];
        $year = $_POST['year'];
        $hf = $_POST['hf'];
        
        $report = $this->model->get_past_hf_submission($month,$year,$hf);
        
        header('Content-Type: application/json'); 
        echo json_encode($report);
        exit;
    }

    public function district(){
        // Get the role of the user
        $getRole = $this->getRole();
        $role = isset($getRole) ? $getRole : null;
        
        $district = $this->get_user_district() ;
        
        // $default_month=date('F');
        // $default_year=date('Y');
        
        // $district_data= $this->model->getDistrictHfData($district,$default_year,$default_month);

        $no_of_hf_in_district_stdClass =  $this->model->get_total_hfs_in_dist($district);
        $no_of_hf_in_district =  $no_of_hf_in_district_stdClass->hf_no;
        //$health_facilities_unsubmitted= $this->model->getAllUnsubmittedHFs($district);
        
        require APP . 'view/_templates/ifa_headers/community_header.php';
        require APP . 'view/ifa/district_report.php';
        require APP . 'view/_templates/footer.php';
    }

    public function get_district_data() {
        $district = $this->get_user_district();

        $selectedYear = isset($_POST['year']) ? $_POST['year'] : null;
        $selectedMonth = isset($_POST['month']) ? $_POST['month'] : null;

        if ($selectedYear && $selectedMonth) {

            $district_data = $this->model->getDistrictHfData($district, $selectedYear, $selectedMonth);
            
            header('Content-Type: application/json'); 
            echo json_encode($district_data);
        } else {

            header('Content-Type: application/json'); 
            echo json_encode(['error' => 'Invalid year or month']);
        }
    }
    
    public function submit_district_report(){
        if (isset($_POST['data'])) {
            $data = $_POST['data'];
            $district = $this->get_user_district() ;

            $past_reports = $this->model->getDistrictPastSubmissions($district, $_POST['year'], $_POST['month']);
            var_dump($past_reports);

            if (count($past_reports) < 1) {
                foreach ($data as &$value) {
                    if (strpos($value, '%') !== false) {
                        $value = str_replace('%', '', $value);  // Remove the percentage symbol from the string
                    }
                }

                $success = $this->model->insert_district_submission($data,$_POST['year'], $_POST['month'], $district);
                $msg="Data saved successfully.";
            } else {
                foreach ($data as &$value) {
                    if (strpos($value, '%') !== false) {
                        $value = str_replace('%', '', $value); // Remove the percentage symbol from the string
                    }
                }

                $success = $this->model->update_district_submission($data,$_POST['year'], $_POST['month'], $district);
                $msg= $success ? "Data updated successfully." : "Failed to update data.";
           }   
        } else {
            $success=false;
            $msg="Failed to save data.";
        }
    
        header('Content-Type: application/json'); 
        echo json_encode([
            'success' => $success,
            'message' => $msg
        ]);
        exit; 
    }

    public function get_past_district_reports(){
        $month = $_POST['month'];
        $year = $_POST['year'];
        $district = $this->get_user_district() ;
        $district_data= $this->model->getDistrictPastSubmissions($district,$year,$month);
        header('Content-Type: application/json'); 
        echo json_encode($district_data);
        exit;
    }

    public function edit_form() {
        if(isset($_POST['data'])){
            $data = $_POST['data'];
            foreach ($data as &$value) {
                if (strpos($value, '%') !== false) {
                  // Remove the percentage symbol from the string
                    $value = str_replace('%', '', $value);
                    }
              }
            $success = $this->model->edit_hf_submission($data);
            $msg="Form details edited successfully.";
         }else{
            $success=false;
            $msg="Failed to edit form details.";
         }
     
         header('Content-Type: application/json'); 
         echo json_encode([
             'success' => $success,
             'message' => $msg
         ]);
        
         exit; 
    }
}