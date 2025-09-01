<?php

class summaries_dtw extends Controller
{
   

    function getRole(){
      if (session_status() === PHP_SESSION_NONE) {
         session_start();
      }
      return  $_SESSION['role'];
    }

    public function index() {

        $getRole = $this->getRole();

        $role = isset($getRole) ? $getRole : null;

        // load views
        require APP . 'view/_templates/dtw_headers/summaries_header.php';
        require APP . 'view/summaries/dtw_summaries.php';
        require APP . 'view/_templates/footer.php';
    }

    public function populate_Districts(){

        $region = $_POST['selectedRegion'];

        $districts = $this->model->get_summariesData($region);

        header('Content-Type: application/json'); 
        echo json_encode($districts);
        exit;
    }

    public function download_region(){
        
        $region = $_GET['region'];
        
        $data =  $this->model->download_region($region);
        //TODO figure out how to change the dates to local time
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$region.'_DTW_submitted_data.csv"');
        
        $output = fopen('php://output', 'w');
        
        // if (!empty($data)) { //to be put for program side
        //     $headers = array_keys(get_object_vars($data[0]));
        //     fputcsv($output, $headers);
        //     foreach ($data as $object) {
        //         fputcsv($output, get_object_vars($object));
        //     }
        //   }
        if (!empty($data)) {
            // Custom headers mapping (CSV headers => Object properties)
            fputcsv($output, ['','','', '','','REGISTRATION','','','','','TREATMENT WITH PRAZIQUANTEL','','','','','','TREATMENT WITH ALBENDAZOLE','','','','','']);
            fputcsv($output, ['','','','','','MALE','FEMALE','MALE','FEMALE','TOTAL','MALE','FEMALE','MALE','FEMALE','TOTAL','COVERAGE','MALE','FEMALE','MALE','FEMALE','TOTAL','COVERAGE']);

            $customHeaders = [
                'District' => 'district',
                'TA' => 'ta',
                'Health Facility Name' => 'health_facility',
                'Facility Type' => 'site_type',
                'School/Village Name' => 'facility_name',
                '5-14 MALE reg' => 'reg_5to14_m',
                '5-14 FEMALE reg' => 'reg_5to14_f',
                '15+ MALE reg' => 'reg_15plus_m',
                '15+ FEMALE reg' => 'reg_15plus_f',
                'TOTAL reg' => 'reg_tot',
                '5-14 MALE pzq' => 'pzq_5to14_m',
                '5-14 FEMALE pzq' => 'pzq_5to14_f',
                '15+ MALE pzq' => 'pzq_15plus_m',
                '15+ FEMALE pzq' => 'pzq_15plus_f',
                'TOTAL pzq' => 'pzq_tot',
                '% Coverage pzq' => 'pzq_cov',
                '5-14 MALE abz ' => 'abz_5to14_m',
                '5-14 FEMALE abz' => 'abz_5to14_f',
                '15+ MALE abz' => 'abz_15plus_m',
                '15+ FEMALE abz' => 'abz_15plus_f',
                'TOTAL abz' => 'abz_tot',
                '% Coverage abz' => 'abz_cov',
            ];
    
            // Write custom headers to CSV
            fputcsv($output, array_keys($customHeaders));
    
            // Write data rows to CSV
            foreach ($data as $object) {
                $row = [];
                foreach ($customHeaders as $header => $property) {

                    if ($property === 'site_type') {
                    // Process the site type to remove "healthFacility-" prefix
                    $row[] = str_replace('healthFacility-', '', $object->$property);
                    } else {
                        $row[] = isset($object->$property) ? $object->$property : ''; // Handle missing properties
                    }

                }

                fputcsv($output, $row);
            }
        }
        
        fclose($output);
    }

    public function download_district(){
        $region = $_GET['region'];
        $district = $_GET['district'];
        $data =  $this->model->download_district($region,$district);

        // Log the data to check its structure
    echo '<pre>';
    var_dump($data); // You can also use print_r($data);
    echo '</pre>';

      //TODO figure out how to change the dates to local time
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$region.'_'.$district.'_DTW_submitted_data.csv"');
        
        $output = fopen('php://output', 'w');
        
        // if (!empty($data)) {
        //     $headers = array_keys(get_object_vars($data[0]));
        //     fputcsv($output, $headers);
        //     foreach ($data as $object) {
        //         fputcsv($output, get_object_vars($object));
        //     }
        //   }

        if (!empty($data)) {
            // Custom headers mapping (CSV headers => Object properties)
          
            fputcsv($output, ['','','','REGISTRATION','','','','','TREATMENT WITH PRAZIQUANTEL','','','','','','TREATMENT WITH ALBENDAZOLE','','','','','']);
            fputcsv($output, ['','','','MALE','FEMALE','MALE','FEMALE','TOTAL','MALE','FEMALE','MALE','FEMALE','TOTAL','COVERAGE','MALE','FEMALE','MALE','FEMALE','TOTAL','COVERAGE']);

            $customHeaders = [

                'TA' => 'ta',
                'Health Facility' => 'health_facility',
                'Facility Type' => 'site_type',
                'School/Village Name' => 'facility_name',
                '5-14 MALE reg' => 'reg_5to14_m',
                '5-14 FEMALE reg' => 'reg_5to14_f',
                '15+ MALE reg' => 'reg_15plus_m',
                '15+ FEMALE reg' => 'reg_15plus_f',
                'TOTAL reg' => 'reg_tot',
                '5-14 MALE pzq' => 'pzq_5to14_m',
                '5-14 FEMALE pzq' => 'pzq_5to14_f',
                '15+ MALE pzq' => 'pzq_15plus_m',
                '15+ FEMALE pzq' => 'pzq_15plus_f',
                'TOTAL pzq' => 'pzq_tot',
                '% Coverage pzq' => 'pzq_cov',
                '5-14 MALE abz ' => 'abz_5to14_m',
                '5-14 FEMALE abz' => 'abz_5to14_f',
                '15+ MALE abz' => 'abz_15plus_m',
                '15+ FEMALE abz' => 'abz_15plus_f',
                'TOTAL abz' => 'abz_tot',
                '% Coverage abz' => 'abz_cov',
            ];
    
            // Write custom headers to CSV
            fputcsv($output, array_keys($customHeaders));
    
            // Write data rows to CSV
            foreach ($data as $object) {
                $row = [];
                foreach ($customHeaders as $header => $property) {

                   if ($property === 'site_type') {
                    // Process the site type to remove "healthFacility-" prefix
                    $row[] = str_replace('healthFacility-', '', $object->$property);
                    } else {
                        $row[] = isset($object->$property) ? $object->$property : ''; // Handle missing properties
                    }
                }

                fputcsv($output, $row);
            }
        }
        
        fclose($output);
    }
}