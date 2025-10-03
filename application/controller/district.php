<?php

class district extends Controller
{
   
    public function index(){

        require APP . 'view/_templates/dtw_headers/dtw_edit_hf_list_header.php';
        require APP . 'view/dtw_treatment_forms/district_form.php';
    }

    public function addDistrictData()
    {
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        session_start();

        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST; // Capture all POST data

            // Call each model method and pass the same $data array
            $this->model->addGeneralDetail($data);
            $this->model->addGeneralStatistics($data);
            $this->model->addAdvocacySocialMobilization($data);
            $this->model->addTraining($data);
            $this->model->addPopulation($data);
            $this->model->addCoverage($data);
            $this->model->addMedicines($data);
            $this->model->addFinancialStatus($data);

            // Redirect after success
            header("Location: " . URL . "district/getDistricts?success=District Data Added Successfully!");
            exit();
        }
    }


}
?>