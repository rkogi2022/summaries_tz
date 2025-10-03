<?php

class treatment_summary extends Controller
{
    function getRegion(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return  $_SESSION['province'];
    }

    function getRole(){
      if (session_status() === PHP_SESSION_NONE) {
         session_start();
      }
      return  $_SESSION['role'];
    }
    
    public function getCouncil(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return  isset($_SESSION['councils']) ? $_SESSION['councils'][0] : null; //TODO: Find a way to get multiple 
    }
    
    public function index() {
    
        $getRegion = $this->getRegion();

        $getRole = $this->getRole();

        $role = isset($getRole) ? $getRole : null;
        $region = null;
        $council =  null;
        $hf = null;
        $pzq_treat=1;
        $abz_treat=1;
        $villageOrSchool = null;

        // load views
        require APP . 'view/_templates/dtw_headers/treatment_header.php';
        require APP . 'view/dtw_treatment_forms/district_form.php';
        require APP . 'view/_templates/footer.php';
    }

    public function populate_Provinces() {
    $provinces = $this->model->province_list();

    header('Content-Type: application/json'); 
    echo json_encode($provinces);
    exit;
   }


    public function populate_Districts() {
        $province = $_POST['selectedProvince'] ?? null;

        if (!$province) {
            echo json_encode([]);
            exit;
        }

        $districts = $this->model->districts_list($province);

        header('Content-Type: application/json'); 
        echo json_encode($districts);
        exit;
    }



    public function populate_Faciities(){

        $council = $_POST['selectedCouncil'];

        $facilities = $this->model->facilities_list($council);

        header('Content-Type: application/json'); 
        echo json_encode($facilities);
        exit;
    }

    public function submit(){

        $msg = "Failed to save data.";  // Default message
        $success = false;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if(isset($_POST['data'])){
            
            $data = $_POST['data'];
            //the data here turns every value declared as null in the js as '' . Here we try again to turn the '' into nulls
                foreach ($data as &$item) {
                    foreach ($item as &$value) {
                        if ($value === '') {
                            // Replace empty string with null
                            $value = null;
                        }
                    }
                }

                 // Insert the modified data
            $result = $this->model->insert_submission($data);

            // If the result is true, the operation succeeded; otherwise, capture the error message
            if ($result === true) {
                $success = true;
                $msg = "Data saved successfully.";
            } else {
                // The result contains the error message from the model
                $msg = $result;  // This will be the SQL error message
            }
        }

        // Return the response as JSON
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg
        ]);

        exit;
    }

}
