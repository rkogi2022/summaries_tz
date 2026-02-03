<?php

class healthfacility extends Controller
{
   
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $district = $_SESSION['district'] ?? null;

        $facilities = $this->model->getAllHFs($district);

        require APP . 'view/dtw_treatment_forms/headers.php';
        require APP . 'view/dtw_treatment_forms/add_hfacility_data.php';
    }


    public function getFacilitiesByDistrict()
    {
        if ($this->model === null) {
            echo json_encode(["error" => "Model not loaded properly!"]);
            exit();
        }

        if (!isset($_GET['district']) || empty($_GET['district'])) {
            echo json_encode([]);
            exit();
        }

        $district = $_GET['district'];
        $facilities = $this->model->getAllHFs($district);

        echo json_encode($facilities);
    }

    public function submissions()
    {
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        // Fetch all provinces
        $provinces = $this->model->province_list();

        // Prepare array to hold districts grouped by province
        $districtsByProvince = [];

        foreach ($provinces as $province) {
            $provinceName = $province['province'];
            $districtsByProvince[$provinceName] = $this->model->districts_list($provinceName);
        }

        require APP . 'view/dtw_summaries/headers.php';
        require APP . 'view/dtw_summaries/summaries.php';
    }

    public function selectFacilityAndPeriod()
    {
        if ($this->model === null) {
            die("Model not loaded properly!");
        }

        $province = $_GET['province'] ?? null;
        $district = $_GET['district'] ?? null;

        if (!$district || !$province) {
            die("No district or province selected.");
        }

        // Step 1: Get all facilities for this district
        $facilities = $this->model->getAllHFs($district);

        // Step 2: Capture selected facility/month/year if submitted
        $facility_id   = isset($_GET['facility_id']) ? (int)$_GET['facility_id'] : 0;
        $month         = isset($_GET['month']) ? (int)$_GET['month'] : null;
        $year          = isset($_GET['year']) ? (int)$_GET['year'] : null;
        $facility      = null;
        $months        = [];
        $years         = [];
        $noSubmissions = false;

        $monthNames = [
            1 => "January", 2 => "February", 3 => "March",
            4 => "April", 5 => "May", 6 => "June",
            7 => "July", 8 => "August", 9 => "September",
            10 => "October", 11 => "November", 12 => "December"
        ];

        if ($facility_id) {
            // Get facility info
            $facility = $this->model->getFacilityById($facility_id);
            if (!$facility) {
                die("No valid facility selected.");
            }

            $facilityName = $facility['hfacility_name'];

            // Fetch available periods for this facility
            $periods = $this->model->getFacilityPeriods($facilityName);

            if (!empty($periods)) {
                foreach ($periods as $p) {
                    if (!in_array($p['month'], $months)) $months[] = $p['month'];
                    if (!in_array($p['year'], $years)) $years[] = $p['year'];
                }
                sort($months); // ascending
                rsort($years); // descending
            } else {
                $noSubmissions = true; // show message in view
            }
        }

        // Step 3: If facility + month + year are selected, show data
        if ($facility_id && $month && $year) {
            $_GET['facility_id'] = $facility_id;
            $_GET['month']       = $month;
            $_GET['year']        = $year;

            $this->viewHealthFacilityDetails();
            return;
        }

        // Step 4: Load view for selecting facility and period
        require APP . 'view/dtw_summaries/headers.php';
        require APP . 'view/dtw_summaries/hf_period_selection.php';
    }

    public function viewHealthFacilityDetails()
    {
        if ($this->model === null) {
            // Instead of die(), redirect with error
            $_SESSION['error'] = "Model not loaded properly!";
            header('Location: ' . URL . 'healthfacility/selectFacilityAndPeriod');
            exit();
        }

        // Get inputs
        $facility_id = isset($_GET['facility_id']) ? (int)$_GET['facility_id'] : 0;
        $month = isset($_GET['month']) ? (int)$_GET['month'] : null;
        $year = isset($_GET['year']) ? (int)$_GET['year'] : null;

        if (!$facility_id) {
            $_SESSION['error'] = "No valid facility selected.";
            header('Location: ' . URL . 'healthfacility/selectFacilityAndPeriod');
            exit();
        }

        // Get facility info from geographies
        $facility = $this->model->getFacilityById($facility_id);
        if (!$facility) {
            $_SESSION['error'] = "No valid facility selected.";
            header('Location: ' . URL . 'healthfacility/selectFacilityAndPeriod');
            exit();
        }

        $hfacility_name = $facility['hfacility_name'];

        // Get corresponding record ID in hfacility_general_data
        $records = [];
        if ($month && $year) {
            $records = $this->model->getFacilityDataByMonthYear($hfacility_name, $month, $year);
        } else {
            // If no month/year selected, take the latest submission
            $allPeriods = $this->model->getFacilityPeriods($hfacility_name);
            if (!empty($allPeriods)) {
                // Latest period
                $latest = $allPeriods[0]; // periods are ordered DESC in getFacilityPeriods
                $records = $this->model->getFacilityDataByMonthYear(
                    $hfacility_name,
                    $latest['month'],
                    $latest['year']
                );
            }
        }

        if (empty($records)) {
            // Store error in session and redirect back to wizard
            $_SESSION['error'] = "No detailed data found for " . htmlspecialchars($hfacility_name) . 
                                ($month && $year ? " for " . date('F Y', mktime(0, 0, 0, $month, 1, $year)) : "");
            header('Location: ' . URL . 'healthfacility/selectFacilityAndPeriod?province=' . urlencode($_GET['province'] ?? '') . 
                '&district=' . urlencode($_GET['district'] ?? '') . 
                '&facility_id=' . $facility_id . 
                ($year ? '&year=' . $year : ''));
            exit();
        }

        // Take the first record's ID
        $hfacility_id = $records[0]['id'];

        // Fetch full detailed data
        $fullData = $this->model->getHealthFacilityFullData($hfacility_id);

        // Ensure all variables exist to avoid undefined variable warnings
        $generalDetails = $fullData['generalDetails'] ?? [];
        $generalStats   = $fullData['generalStats'] ?? [];
        $advocacy       = $fullData['advocacy'] ?? [];
        $training       = $fullData['training'] ?? [];
        $population     = $fullData['population'] ?? [];
        $mda            = $fullData['mda'] ?? [];
        $meds           = $fullData['meds'] ?? [];

        // Pass to the view
        require APP . 'view/dtw_summaries/headers.php';
        require APP . 'view/dtw_summaries/view_health_facility.php';
    }

    public function add()
    {
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Save general details
                $generalDetails = [
                    'disease'             => $_POST['disease'],
                    'hfacility_name'      => $_POST['hfacility_name'],
                    'ward'                => $_POST['ward'],
                    'district'            => $_POST['district'],
                    'region'              => $_POST['region'],
                    'facility_level'      => $_POST['facility_level'],
                    'registration_number' => $_POST['registration_number'],
                    'mda_start_date'      => $_POST['mda_start_date'],
                    'mda_end_date'        => $_POST['mda_end_date'],
                ];

                $this->model->hfAddGeneralDetails($generalDetails);

                // Get last inserted facility_id
                $hfacility_id = $this->model->db->lastInsertId();

                // Save general statistics
                $generalStats = [
                    'hfacility_id'            => $hfacility_id,
                    'number_of_villages'      => $_POST['number_of_villages'],
                    'number_of_hamlets'       => $_POST['number_of_hamlets'],
                    'number_of_households'    => $_POST['number_of_households'],
                    'number_of_primary_schools'=> $_POST['number_of_primary_schools'],
                ];
                $this->model->hfAddGeneralStatistics($generalStats);

                // Save advocacy
                $advocacy = [
                    'hfacility_id' => $hfacility_id,

                    'villages_fem'     => (int)($_POST['villages_fem'] ?? 0),
                    'villages_male'    => (int)($_POST['villages_male'] ?? 0),
                    'villages_total'   => (int)($_POST['villages_total'] ?? 0),

                    'ward_fem'         => (int)($_POST['ward_fem'] ?? 0),
                    'ward_male'        => (int)($_POST['ward_male'] ?? 0),
                    'ward_total'       => (int)($_POST['ward_total'] ?? 0),

                    'councilors_fem'   => (int)($_POST['councilors_fem'] ?? 0),
                    'councilors_male'  => (int)($_POST['councilors_male'] ?? 0),
                    'councilors_total' => (int)($_POST['councilors_total'] ?? 0),

                    'citizens_fem'     => (int)($_POST['citizens_fem'] ?? 0),
                    'citizens_male'    => (int)($_POST['citizens_male'] ?? 0),
                    'citizens_total'   => (int)($_POST['citizens_total'] ?? 0),

                    'total_fem'        => (int)($_POST['total_fem'] ?? 0),
                    'total_male'       => (int)($_POST['total_male'] ?? 0),
                    'total_total'      => (int)($_POST['total_total'] ?? 0),

                    'meetings_villages'   => (int)($_POST['meetings_villages'] ?? 0),
                    'meetings_ward'       => (int)($_POST['meetings_ward'] ?? 0),
                    'meetings_councilors' => (int)($_POST['meetings_councilors'] ?? 0),
                    'meetings_citizens'   => (int)($_POST['meetings_citizens'] ?? 0),
                    'meetings_total'      => (int)($_POST['meetings_total'] ?? 0),

                    'other_advocacy_activities' => $_POST['other_advocacy_activities'] ?? null, // text field
                ];
                $this->model->hfAddAdvocacy($advocacy);

                //Save training
                $training = [
                    'hfacility_id' => $hfacility_id,
                    'frontline_hw_new_fem' => $_POST['frontline_hw_new_fem'],
                    'frontline_hw_new_male'=> $_POST['frontline_hw_new_male'],
                    'frontline_hw_new_total'=> $_POST['frontline_hw_new_total'],
                    'frontline_hw_retrained_fem'=> $_POST['frontline_hw_retrained_fem'],
                    'frontline_hw_retrained_male'=> $_POST['frontline_hw_retrained_male'],
                    'frontline_hw_retrained_total'=> $_POST['frontline_hw_retrained_total'],
                    'teachers_new_fem' => $_POST['teachers_new_fem'],
                    'teachers_new_male'=> $_POST['teachers_new_male'],
                    'teachers_new_total'=> $_POST['teachers_new_total'],
                    'teachers_retrained_fem'=> $_POST['teachers_retrained_fem'],
                    'teachers_retrained_male'=> $_POST['teachers_retrained_male'],
                    'teachers_retrained_total'=> $_POST['teachers_retrained_total'],
                    'drug_distributors_new_fem'=> $_POST['drug_distributors_new_fem'],
                    'drug_distributors_new_male'=> $_POST['drug_distributors_new_male'],
                    'drug_distributors_new_total'=> $_POST['drug_distributors_new_total'],
                    'drug_distributors_retrained_fem'=> $_POST['drug_distributors_retrained_fem'],
                    'drug_distributors_retrained_male'=> $_POST['drug_distributors_retrained_male'],
                    'drug_distributors_retrained_total'=> $_POST['drug_distributors_retrained_total'],
                ];
                $this->model->hfAddTraining($training);

                //Save population
                $population = [
                    'hfacility_id' => $hfacility_id,
                    'total_population_fem' => $_POST['total_population_fem'],
                    'total_population_male'=> $_POST['total_population_male'],
                    'total_population_total'=> $_POST['total_population_total'],
                    'children_0_5_fem' => $_POST['children_0_5_fem'],
                    'children_0_5_male'=> $_POST['children_0_5_male'],
                    'children_0_5_total'=> $_POST['children_0_5_total'],
                    'enrolled_children_fem'=> $_POST['enrolled_children_fem'],
                    'enrolled_children_male'=> $_POST['enrolled_children_male'],
                    'enrolled_children_total'=> $_POST['enrolled_children_total'],
                    'non_enrolled_children_fem'=> $_POST['non_enrolled_children_fem'],
                    'non_enrolled_children_male'=> $_POST['non_enrolled_children_male'],
                    'non_enrolled_children_total'=> $_POST['non_enrolled_children_total'],
                    'school_age_total_fem'=> $_POST['school_age_total_fem'],
                    'school_age_total_male'=> $_POST['school_age_total_male'],
                    'school_age_total_total'=> $_POST['school_age_total_total'],
                ];
                $this->model->hfAddPopulation($population);

                // Save MDA coverage
                $mda = [
                    'hfacility_id' => $hfacility_id,

                    'ivm_fem'=> $_POST['ivm_fem'] ?? 0,
                    'ivm_male'=> $_POST['ivm_male'] ?? 0,
                    'ivm_total'=> $_POST['ivm_total'] ?? 0,

                    'alb_fem'=> $_POST['alb_fem'] ?? 0,
                    'alb_male'=> $_POST['alb_male'] ?? 0,
                    'alb_total'=> $_POST['alb_total'] ?? 0,

                    'pzq_fem'=> $_POST['pzq_fem'] ?? 0,
                    'pzq_male'=> $_POST['pzq_male'] ?? 0,
                    'pzq_total'=> $_POST['pzq_total'] ?? 0,

                    'sae_ivm_fem'=> $_POST['sae_ivm_fem'] ?? 0,
                    'sae_ivm_male'=> $_POST['sae_ivm_male'] ?? 0,
                    'sae_ivm_total'=> $_POST['sae_ivm_total'] ?? 0,

                    'sae_alb_fem'=> $_POST['sae_alb_fem'] ?? 0,
                    'sae_alb_male'=> $_POST['sae_alb_male'] ?? 0,
                    'sae_alb_total'=> $_POST['sae_alb_total'] ?? 0,

                    'sae_pzq_fem'=> $_POST['sae_pzq_fem'] ?? 0,
                    'sae_pzq_male'=> $_POST['sae_pzq_male'] ?? 0,
                    'sae_pzq_total'=> $_POST['sae_pzq_total'] ?? 0,

                    'inked_ivm_fem'=> $_POST['inked_ivm_fem'] ?? 0,
                    'inked_ivm_male'=> $_POST['inked_ivm_male'] ?? 0,
                    'inked_ivm_total'=> $_POST['inked_ivm_total'] ?? 0,

                    'inked_alb_fem'=> $_POST['inked_alb_fem'] ?? 0,
                    'inked_alb_male'=> $_POST['inked_alb_male'] ?? 0,
                    'inked_alb_total'=> $_POST['inked_alb_total'] ?? 0,

                    'inked_pzq_fem'=> $_POST['inked_pzq_fem'] ?? 0,
                    'inked_pzq_male'=> $_POST['inked_pzq_male'] ?? 0,
                    'inked_pzq_total'=> $_POST['inked_pzq_total'] ?? 0,
                ];

                $this->model->hfAddMDA($mda);

                //Save medicines
                $meds = [
                    'hfacility_id' => $hfacility_id,
                    'ivm_opening'=> $_POST['ivm_opening'],
                    'alb_opening'=> $_POST['alb_opening'],
                    'pzq_opening'=> $_POST['pzq_opening'],
                    'ivm_received'=> $_POST['ivm_received'],
                    'alb_received'=> $_POST['alb_received'],
                    'pzq_received'=> $_POST['pzq_received'],
                    'ivm_used'=> $_POST['ivm_used'],
                    'alb_used'=> $_POST['alb_used'],
                    'pzq_used'=> $_POST['pzq_used'],
                    'ivm_damaged'=> $_POST['ivm_damaged'],
                    'alb_damaged'=> $_POST['alb_damaged'],
                    'pzq_damaged'=> $_POST['pzq_damaged'],
                    'ivm_batch'=> $_POST['ivm_batch'],
                    'alb_batch'=> $_POST['alb_batch'],
                    'pzq_batch'=> $_POST['pzq_batch'],
                    'ivm_expiry'=> $_POST['ivm_expiry'],
                    'alb_expiry'=> $_POST['alb_expiry'],
                    'pzq_expiry'=> $_POST['pzq_expiry'],
                ];
                $this->model->hfAddMeds($meds);

                //                 echo "<pre>";
                // var_dump($_POST);
                // echo "</pre>";
                // exit; // stop here so you can inspect the values


                //Redirect with success message
                header("Location: " . URL . "healthfacility/index?success=Facility Data Added Successfully!");
                exit();

            } catch (Exception $e) {
                echo "Error saving data: " . $e->getMessage();
            }
        }
    }

    public function edit($facility_id)
    {
        if ($this->model === null) {
            die("Model not loaded properly!");
        }

        $hfacility_id = (int) $facility_id;
        $month = isset($_GET['month']) ? (int)$_GET['month'] : null;
        $year  = isset($_GET['year']) ? (int)$_GET['year'] : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ====== UPDATE SECTION ======
                $data = [
                    // General Details (excluding location)
                    'disease' => $_POST['disease'],
                    'facility_level' => $_POST['facility_level'],
                    'registration_number' => $_POST['registration_number'],
                    'mda_start_date' => $_POST['mda_start_date'],
                    'mda_end_date' => $_POST['mda_end_date'],

                    // General Statistics
                    'number_of_villages' => $_POST['number_of_villages'],
                    'number_of_hamlets' => $_POST['number_of_hamlets'],
                    'number_of_households' => $_POST['number_of_households'],
                    'number_of_primary_schools' => $_POST['number_of_primary_schools'],

                    // Advocacy & Social Mobilization
                    'villages_fem' => $_POST['villages_fem'],
                    'villages_male' => $_POST['villages_male'],
                    'villages_total' => $_POST['villages_total'],
                    'ward_fem' => $_POST['ward_fem'],
                    'ward_male' => $_POST['ward_male'],
                    'ward_total' => $_POST['ward_total'],
                    'councilors_fem' => $_POST['councilors_fem'],
                    'councilors_male' => $_POST['councilors_male'],
                    'councilors_total' => $_POST['councilors_total'],
                    'citizens_fem' => $_POST['citizens_fem'],
                    'citizens_male' => $_POST['citizens_male'],
                    'citizens_total' => $_POST['citizens_total'],
                    'total_fem' => $_POST['total_fem'],
                    'total_male' => $_POST['total_male'],
                    'total_total' => $_POST['total_total'],
                    'meetings_villages' => $_POST['meetings_villages'],
                    'meetings_ward' => $_POST['meetings_ward'],
                    'meetings_councilors' => $_POST['meetings_councilors'],
                    'meetings_citizens' => $_POST['meetings_citizens'],
                    'meetings_total' => $_POST['meetings_total'],
                    'other_advocacy_activities' => $_POST['other_advocacy_activities'],

                    // Training
                    'frontline_hw_new_fem' => $_POST['frontline_hw_new_fem'],
                    'frontline_hw_new_male' => $_POST['frontline_hw_new_male'],
                    'frontline_hw_new_total' => $_POST['frontline_hw_new_total'],
                    'frontline_hw_retrained_fem' => $_POST['frontline_hw_retrained_fem'],
                    'frontline_hw_retrained_male' => $_POST['frontline_hw_retrained_male'],
                    'frontline_hw_retrained_total' => $_POST['frontline_hw_retrained_total'],
                    'teachers_new_fem' => $_POST['teachers_new_fem'],
                    'teachers_new_male' => $_POST['teachers_new_male'],
                    'teachers_new_total' => $_POST['teachers_new_total'],
                    'teachers_retrained_fem' => $_POST['teachers_retrained_fem'],
                    'teachers_retrained_male' => $_POST['teachers_retrained_male'],
                    'teachers_retrained_total' => $_POST['teachers_retrained_total'],
                    'drug_distributors_new_fem' => $_POST['drug_distributors_new_fem'],
                    'drug_distributors_new_male' => $_POST['drug_distributors_new_male'],
                    'drug_distributors_new_total' => $_POST['drug_distributors_new_total'],
                    'drug_distributors_retrained_fem' => $_POST['drug_distributors_retrained_fem'],
                    'drug_distributors_retrained_male' => $_POST['drug_distributors_retrained_male'],
                    'drug_distributors_retrained_total' => $_POST['drug_distributors_retrained_total'],

                    // Population
                    'total_population_fem' => $_POST['total_population_fem'],
                    'total_population_male' => $_POST['total_population_male'],
                    'total_population_total' => $_POST['total_population_total'],
                    'children_0_5_fem' => $_POST['children_0_5_fem'],
                    'children_0_5_male' => $_POST['children_0_5_male'],
                    'children_0_5_total' => $_POST['children_0_5_total'],
                    'enrolled_children_fem' => $_POST['enrolled_children_fem'],
                    'enrolled_children_male' => $_POST['enrolled_children_male'],
                    'enrolled_children_total' => $_POST['enrolled_children_total'],
                    'non_enrolled_children_fem' => $_POST['non_enrolled_children_fem'],
                    'non_enrolled_children_male' => $_POST['non_enrolled_children_male'],
                    'non_enrolled_children_total' => $_POST['non_enrolled_children_total'],
                    'school_age_total_fem' => $_POST['school_age_total_fem'],
                    'school_age_total_male' => $_POST['school_age_total_male'],
                    'school_age_total_total' => $_POST['school_age_total_total'],

                    // MDA Coverage
                    'ivm_fem' => $_POST['ivm_fem'],
                    'ivm_male' => $_POST['ivm_male'],
                    'ivm_total' => $_POST['ivm_total'],
                    'alb_fem' => $_POST['alb_fem'],
                    'alb_male' => $_POST['alb_male'],
                    'alb_total' => $_POST['alb_total'],
                    'pzq_fem' => $_POST['pzq_fem'],
                    'pzq_male' => $_POST['pzq_male'],
                    'pzq_total' => $_POST['pzq_total'],
                    'sae_ivm_fem' => $_POST['sae_ivm_fem'],
                    'sae_ivm_male' => $_POST['sae_ivm_male'],
                    'sae_ivm_total' => $_POST['sae_ivm_total'],
                    'sae_alb_fem' => $_POST['sae_alb_fem'],
                    'sae_alb_male' => $_POST['sae_alb_male'],
                    'sae_alb_total' => $_POST['sae_alb_total'],
                    'sae_pzq_fem' => $_POST['sae_pzq_fem'],
                    'sae_pzq_male' => $_POST['sae_pzq_male'],
                    'sae_pzq_total' => $_POST['sae_pzq_total'],
                    'inked_ivm_fem' => $_POST['inked_ivm_fem'],
                    'inked_ivm_male' => $_POST['inked_ivm_male'],
                    'inked_ivm_total' => $_POST['inked_ivm_total'],
                    'inked_alb_fem' => $_POST['inked_alb_fem'],
                    'inked_alb_male' => $_POST['inked_alb_male'],
                    'inked_alb_total' => $_POST['inked_alb_total'],
                    'inked_pzq_fem' => $_POST['inked_pzq_fem'],
                    'inked_pzq_male' => $_POST['inked_pzq_male'],
                    'inked_pzq_total' => $_POST['inked_pzq_total'],

                    // Medicines
                    'ivm_opening' => $_POST['ivm_opening'],
                    'alb_opening' => $_POST['alb_opening'],
                    'pzq_opening' => $_POST['pzq_opening'],
                    'ivm_received' => $_POST['ivm_received'],
                    'alb_received' => $_POST['alb_received'],
                    'pzq_received' => $_POST['pzq_received'],
                    'ivm_used' => $_POST['ivm_used'],
                    'alb_used' => $_POST['alb_used'],
                    'pzq_used' => $_POST['pzq_used'],
                    'ivm_damaged' => $_POST['ivm_damaged'],
                    'alb_damaged' => $_POST['alb_damaged'],
                    'pzq_damaged' => $_POST['pzq_damaged'],
                    'ivm_batch' => $_POST['ivm_batch'],
                    'alb_batch' => $_POST['alb_batch'],
                    'pzq_batch' => $_POST['pzq_batch'],
                    'ivm_expiry' => $_POST['ivm_expiry'],
                    'alb_expiry' => $_POST['alb_expiry'],
                    'pzq_expiry' => $_POST['pzq_expiry'],
                ];

            $ok1 = $this->model->hfEditGeneralDetails($hfacility_id, $data);
            $ok2 = $this->model->hfEditGeneralStatistics($hfacility_id, $data);
            $ok3 = $this->model->hfEditAdvocacy($hfacility_id, $data);
            $ok4 = $this->model->hfEditTraining($hfacility_id, $data);
            $ok5 = $this->model->hfEditPopulation($hfacility_id, $data);
            $ok6 = $this->model->hfEditMDA($hfacility_id, $data);
            $ok7 = $this->model->hfEditMeds($hfacility_id, $data);

            if ($ok1 && $ok2 && $ok3 && $ok4 && $ok5 && $ok6 && $ok7) {


                $_SESSION['success'] = "Health facility data updated successfully!";

                header("Location: " . URL . "healthfacility/edit/" . $hfacility_id);
                exit();
            }

        } else {
            // ====== DISPLAY SECTION (GET) ======
            // Get full data for pre-filling the edit form
            $existingData = $this->model->getHealthFacilityFullData($hfacility_id);
            if (!$existingData) {
                die("No data found for this facility");
            }
            $generalDetails = $existingData['generalDetails'];
            $generalStats   = $existingData['generalStats'];
            $advocacy       = $existingData['advocacy'];
            $training       = $existingData['training'];
            $population     = $existingData['population'];
            $mda            = $existingData['mda'];
            $meds           = $existingData['meds'];

            
            // Pass data to the view
            require APP . 'view/_templates/dtw_headers/dtw_edit_hf_list_header.php';
            require APP . 'view/dtw_treatment_forms/edit_hfacility.php';
        }
    }




}
?>


