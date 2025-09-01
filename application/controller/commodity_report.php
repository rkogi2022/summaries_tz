<?php

class commodity_report extends Controller{
    public function getRole(){
        if (session_status() === PHP_SESSION_NONE) {
           session_start();
        }
        return  $_SESSION['role'];
    }

    public function get_user_district(){
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Return the first district in the user's districts array
        return  isset($_SESSION['districts']) ? $_SESSION['districts'][0] : null; //TODO: Find a way to get multiple 
    }

    public function index(){
        // Get the role of the user
        $getRole = $this->getRole();
        $role = isset($getRole) ? $getRole : null;

        $district = $this->get_user_district();
        // Get all health facilities in the district
        $health_facilities = $this->model->getAllHFs($district);
        
        // Load views
        require APP. 'view/_templates/commodity_report_headers/commodity_report_header.php';
        require APP. 'view/commodity_report/commodity_stock_report.php';
        require APP. 'view/_templates/footer.php';
    }

    public function get_hfs_list() {
        $month = $_POST['month']; 
        $year = $_POST['year'];

        $district = $this->get_user_district();

        $health_facilities_unsubmitted = $this->model->getAllUnsubmittedStockHFs($district, $month, $year);

        header('Content-Type: application/json'); 
        echo json_encode($health_facilities_unsubmitted);
    }

    public function submit_stock_report() {
        if (isset($_POST['data'])) {
            $data = $_POST['data'];
            $pastSubmissions = $this->model->get_past_stock_submission($data["reporting_month"], $data["reporting_year"], $data["health_facility_name"]);

            if (count($pastSubmissions) == 0) {
                foreach ($data as &$value) {
                    if (strpos($value, '%')!== false) {
                        // Remove the percentage symbol from the string
                        $value = str_replace('%', '', $value);
                    }
                }

                $success = $this->model->insert_stock_submission($data);
                $msg = $success ? "Data saved successfully." : "Failed to save data";
            } else {
                $success = false;
                $msg = "Health Facility data for the reporting period already submitted";
            }
        } else {
            $success = false;
            $msg = "Failed to save data.";
        }

        header('Content-Type: application/json'); 
        echo json_encode([
            'success' => $success,
            'message' => $msg
        ]);
       
        exit;
    }

    public function get_past_stock_reports() {
        $month = $_POST['month'];
        $year = $_POST['year'];
        $healthFacility = $_POST['healthFacility'];
        
        $report = $this->model->get_past_stock_submission($month, $year, $healthFacility);
        
        header('Content-Type: application/json'); 
        echo json_encode($report);
        exit;
    }

    public function edit_stock_report() {
        if (isset($_POST['data'])) {
            $data = $_POST['data'];
            
            foreach ($data as &$value) {
                if (strpos($value, '%')!== false) {
                    // Remove the percentage symbol from the string
                    $value = str_replace('%', '', $value);
                }
            }

            $success = $this->model->edit_stock_submission($data);
            $msg = $success ? "Form details edited successfully." : "Failed to edit form details.";
        } else {
            $success = false;
            $msg = "Failed to edit form details.";
        }

        header('Content-Type: application/json'); 
        echo json_encode([
            'success' => $success,
            'message' => $msg
        ]);
       
        exit;
    }
}

?>