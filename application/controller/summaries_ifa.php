<?php

class summaries_ifa extends Controller
{
    public function getRole(){
        if (session_status() === PHP_SESSION_NONE) {
           session_start();
        }
        return  $_SESSION['role'];
    }
    
    public function index(){
        // Get the role of the user
        $getRole = $this->getRole();
        $role = isset($getRole) ? $getRole : null;
        
        require APP . 'view/_templates/ifa_headers/summaries_header.php';
        require APP . 'view/summaries/ifa_summaries.php';
        require APP . 'view/_templates/footer.php';
    }

    public function populate_Districts(){
 
        $region = $_POST['selectedRegion'];
        $month = $_POST['month'];
        $year = $_POST['year'];

        if ($month == 'Whole Year'){
            $districts = $this->model->ifa_summaries_populate_districts_annual($region,$year);
        } else{
            $districts = $this->model->ifa_summaries_populate_districts($region,$year,$month);
        }

        header('Content-Type: application/json'); 
        echo json_encode($districts);
        exit;
    }

    public function download_region(){
        
        $region = $_GET['region'];
        $year = $_GET['year'];
        $month = $_GET['month'];
        
        $data =  $this->model->download_region_ifa($region,$year,$month);
        
        //TODO figure out how to change the dates to local time
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$region.'_IFA_submitted_data.csv"');
        
        $output = fopen('php://output', 'w');
        
        if (!empty($data)) {
           // Write grouped headers for visual organization
           fputcsv($output, [
               '', '', '', '','Facility Name', 
               'Total # of adolescent girl(s) targeted', '', 
               '# of adolescent girls enrolled in program', '',
               '# of girls consuming 1-5 IFA tablets in a month', '',  
               '# of girls consuming 4-5 IFA tablets in a month', '', 
               'Coverage %ge', '', 
               'Compliance %ge', '', 
               '# of Nutrition & Health Edu lessons planned', '', 
               '# of Nutrition & Health Edu lessons conducted', '', 
               '# of girls who experienced adverse effects', ''
           ]);

           fputcsv($output, [
               '#', 'Reporting Year', 'Reporting Month', 'District','', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community',
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community'
           ]);

           $customHeaders = [
               '#' => '', // Auto-generated row number
               'Reporting Year' => 'reporting_year',
               'Reporting Month' => 'reporting_month',
               'District' => 'district_name',
               'Facility Name' => 'health_facility_name',
               'School Total Girls' => 'sch_girls_tot',
               'Community Total Girls' => 'comm_girls_tot',
               'School Enrolled Girls' => 'sch_girls_reg_tot',
               'Community Enrolled Girls' => 'comm_girls_reg_tot',
               'School Consuming Girls 1+' => 'sch_girls_cov_tot',
               'Community Consuming Girls 1+' => 'comm_girls_cov_tot',
               'School Consuming Girls 4+' => 'sch_girls_comp_tot',
               'Community Consuming Girls 4+' => 'comm_girls_comp_tot',
               'School Coverage %' => 'sch_girls_cov_perc',
               'Community Coverage %' => 'comm_girls_cov_perc',
               'School Compliance %' => 'sch_girls_comp_perc',
               'Community Compliance %' => 'comm_girls_comp_perc',
               'School Lessons Planned' => 'sch_edu_sessions_planned',
               'Community Lessons Planned' => 'comm_edu_sessions_planned',
               'School Lessons Conducted' => 'sch_edu_sessions_conducted',
               'Community Lessons Conducted' => 'comm_edu_sessions_conducted',
               'School Adverse Effects' => 'sch_side_effects_tot',
               'Community Adverse Effects' => 'comm_side_effects_tot',
           ];

           // Initialize row counter
           $rowCount = 1;

           foreach ($data as $object) {
               $row = [$rowCount++]; // Add row number as the first column
               foreach ($customHeaders as $header => $property) {
                   if ($property === '') {
                       continue; // Skip blank header placeholders
                   }
                   $row[] = isset($object->$property) ? $object->$property : ''; // Map data or leave blank
               }
               fputcsv($output, $row);
           }
        }
        
        fclose($output);
    }

    public function download_district() {
        $region = $_GET['region'];
        $district = $_GET['district'];
        $year = $_GET['year'];
        $month = $_GET['month'];
        
        $data = $this->model->download_district_ifa($region, $district, $year, $month);

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $region . '_' . $district . '_IFA_submitted_data.csv"');

        $output = fopen('php://output', 'w');

        if (!empty($data)) {
           // Write grouped headers for visual organization
           fputcsv($output, [
               '', '', '', 'Facility Name', 
               'Total # of adolescent girl(s) targeted', '', 
               '# of adolescent girls enrolled in program', '',
               '# of girls consuming 1-5 IFA tablets in a month', '',  
               '# of girls consuming 4-5 IFA tablets in a month', '', 
               'Coverage %ge', '', 
               'Compliance %ge', '', 
               '# of Nutrition & Health Edu lessons planned', '', 
               '# of Nutrition & Health Edu lessons conducted', '', 
               '# of girls who experienced adverse effects', ''
           ]);

           fputcsv($output, [
               '#', 'Reporting Year', 'Reporting Month', '', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community',
               'School', 'Community',  
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community', 
               'School', 'Community'
           ]);

           $customHeaders = [
               '#' => '', // Auto-generated row number
               'Reporting Year' => 'reporting_year',
               'Reporting Month' => 'reporting_month',
               'Facility Name' => 'health_facility_name',
               'School Total Girls' => 'sch_girls_tot',
               'Community Total Girls' => 'comm_girls_tot',
               'School Enrolled Girls' => 'sch_girls_reg_tot',
               'Community Enrolled Girls' => 'comm_girls_reg_tot',
               'School Consuming Girls 1+' => 'sch_girls_cov_tot',
               'Community Consuming Girls 1+' => 'comm_girls_cov_tot',
               'School Consuming Girls 4+' => 'sch_girls_comp_tot',
               'Community Consuming Girls 4+' => 'comm_girls_comp_tot',
               'School Coverage %' => 'sch_girls_cov_perc',
               'Community Coverage %' => 'comm_girls_cov_perc',
               'School Compliance %' => 'sch_girls_comp_perc',
               'Community Compliance %' => 'comm_girls_comp_perc',
               'School Lessons Planned' => 'sch_edu_sessions_planned',
               'Community Lessons Planned' => 'comm_edu_sessions_planned',
               'School Lessons Conducted' => 'sch_edu_sessions_conducted',
               'Community Lessons Conducted' => 'comm_edu_sessions_conducted',
               'School Adverse Effects' => 'sch_side_effects_tot',
               'Community Adverse Effects' => 'comm_side_effects_tot',
           ];

           // Initialize row counter
           $rowCount = 1;

           foreach ($data as $object) {
               $row = [$rowCount++]; // Add row number as the first column
               foreach ($customHeaders as $header => $property) {
                   if ($property === '') {
                       continue; // Skip blank header placeholders
                   }
                   $row[] = isset($object->$property) ? $object->$property : ''; // Map data or leave blank
               }
               fputcsv($output, $row);
           }
        }

        fclose($output);
    }

    /*
    public function get_regional_summaries(){
        $year = $_POST['year'];
        $month = $_POST['month'];
        $regional_summaries = $this->model->ifa_get_regional_summaries($month,$year);
        
        header('Content-Type: application/json'); 
        echo json_encode($regional_summaries);
        exit;
    }

    public function get_regional_summaries_annual(){
        $year = $_POST['year'];
        $month = $_POST['month'];
        $regional_summaries = $this->model->ifa_get_regional_summaries_annual($year);
        
        header('Content-Type: application/json'); 
        echo json_encode($regional_summaries);
        exit;
    } */
}
