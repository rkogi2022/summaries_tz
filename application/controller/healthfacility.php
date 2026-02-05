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

    //vieing single submissions ie per facility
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
             require APP . 'view/dtw_treatment_forms/headers.php';
            require APP . 'view/dtw_treatment_forms/edit_hfacility.php';
        }
    }

    //all submissions summaries for all health facilities
public function viewData()
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    // Get user info from session
    $userDistrict = $_SESSION['district'] ?? null;
    $userRegion = $_SESSION['region'] ?? null;
    
    // Get ALL filter parameters from GET
    $districtFilter = $_GET['district'] ?? $userDistrict ?? null;
    $regionFilter = $_GET['region'] ?? $userRegion ?? null;
    $diseaseFilter = $_GET['disease'] ?? null;
    $yearFilter = $_GET['year'] ?? null;
    $monthFilter = $_GET['month'] ?? null;
    
    // Get data based on ALL filters
    $submissions = $this->model->getAllSubmissionsView(
        $districtFilter, 
        $regionFilter, 
        $diseaseFilter,
        $yearFilter,
        $monthFilter
    );
    
    // Convert submissions from objects to arrays if needed
    if (!empty($submissions) && is_object($submissions[0])) {
        $submissions = array_map(function($item) {
            return (array)$item;
        }, $submissions);
    }
    
    // Get summary statistics
    $summary = $this->model->getSubmissionsSummary($districtFilter);
    
    // Get provinces (regions)
    $provinces = $this->model->province_list();
    // Convert provinces from objects to arrays if needed
    if (!empty($provinces) && is_object($provinces[0])) {
        $provinces = array_map(function($item) {
            return (array)$item;
        }, $provinces);
    }
    
    // Get districts by province
    $districtsByProvince = [];
    foreach ($provinces as $province) {
        $provinceName = $province['province'];
        $districts = $this->model->districts_list($provinceName);
        // Convert districts from objects to arrays if needed
        if (!empty($districts) && is_object($districts[0])) {
            $districts = array_map(function($item) {
                return (array)$item;
            }, $districts);
        }
        $districtsByProvince[$provinceName] = $districts;
    }
    
    // Flatten districts for the district dropdown
    $allDistricts = [];
    foreach ($districtsByProvince as $provinceDistricts) {
        foreach ($provinceDistricts as $district) {
            $allDistricts[] = $district['district'];
        }
    }
    
    // Get districts for selected province (for dropdown)
    $districtsForSelectedProvince = [];
    if (!empty($regionFilter) && isset($districtsByProvince[$regionFilter])) {
        $districtsForSelectedProvince = $districtsByProvince[$regionFilter];
    }
    
    // === ADD THIS: Get available months by year from data ===
    $monthsByYear = [];
    if (!empty($submissions)) {
        foreach ($submissions as $sub) {
            if (!empty($sub['submitted_by'])) {
                $year = date('Y', strtotime($sub['submitted_by']));
                $month = date('m', strtotime($sub['submitted_by']));
                if (!isset($monthsByYear[$year])) {
                    $monthsByYear[$year] = [];
                }
                if (!in_array($month, $monthsByYear[$year])) {
                    $monthsByYear[$year][] = $month;
                }
            }
        }
    }
    
    // Sort months within each year
    foreach ($monthsByYear as &$months) {
        sort($months);
    }
    // ======================================================
    
    // Prepare data for view
    $data = [
        'submissions' => $submissions,
        'summary' => $summary,
        'provinces' => $provinces,
        'districtsByProvince' => $districtsByProvince,
        'allDistricts' => $allDistricts,
        'districtsForSelectedProvince' => $districtsForSelectedProvince,
        'monthsByYear' => $monthsByYear, // ← ADD THIS
        'filters' => [
            'current_district' => $districtFilter,
            'current_region' => $regionFilter,
            'current_disease' => $diseaseFilter,
            'current_year' => $yearFilter,
            'current_month' => $monthFilter
        ]
    ];
    
    // Load the view
    require APP . 'view/dtw_treatment_forms/headers.php';
    require APP . 'view/dtw_summaries/hf_summaries_dashboard.php';
}

    //downloading excel data for health facility
    public function health_facilities_submissions()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Get user info from session
        $userDistrict = $_SESSION['district'] ?? null;
        $userRegion = $_SESSION['region'] ?? null;
        
        // Get ALL filter parameters from GET
        $districtFilter = $_GET['district'] ?? $userDistrict ?? null;
        $regionFilter = $_GET['region'] ?? $userRegion ?? null;
        $diseaseFilter = $_GET['disease'] ?? null;
        $yearFilter = $_GET['year'] ?? null;
        $monthFilter = $_GET['month'] ?? null;
        
        // Check if download is requested
        if (isset($_GET['download']) && $_GET['download'] == 'excel') {
            $this->download_excel_report([
                'region' => $regionFilter,
                'district' => $districtFilter,
                'disease' => $diseaseFilter,
                'year' => $yearFilter,
                'month' => $monthFilter
            ]);
            return;
        }
        
        // Get data based on ALL filters
        $submissions = $this->model->get_submissions_with_filters([
            'region' => $regionFilter,
            'district' => $districtFilter,
            'disease' => $diseaseFilter,
            'year' => $yearFilter,
            'month' => $monthFilter
        ]);
        
        // Get summary statistics
        $summary = $this->model->getSubmissionsSummary($districtFilter);
        
        // Get provinces (regions)
        $provinces = $this->model->province_list();
        
        // Get districts by province
        $districtsByProvince = [];
        foreach ($provinces as $province) {
            $provinceName = $province['province'];
            $districtsByProvince[$provinceName] = $this->model->districts_list($provinceName);
        }
        
        // Flatten districts for the district dropdown
        $allDistricts = [];
        foreach ($districtsByProvince as $provinceDistricts) {
            foreach ($provinceDistricts as $district) {
                $allDistricts[] = $district['district'];
            }
        }
        
        // Get districts for selected province (for dropdown)
        $districtsForSelectedProvince = [];
        if (!empty($regionFilter) && isset($districtsByProvince[$regionFilter])) {
            $districtsForSelectedProvince = $districtsByProvince[$regionFilter];
        }
        
        // Get available months by year from data
        $monthsByYear = [];
        foreach ($submissions as $sub) {
            if (!empty($sub['submitted_by'])) {
                $year = date('Y', strtotime($sub['submitted_by']));
                $month = date('m', strtotime($sub['submitted_by']));
                if (!isset($monthsByYear[$year])) {
                    $monthsByYear[$year] = [];
                }
                if (!in_array($month, $monthsByYear[$year])) {
                    $monthsByYear[$year][] = $month;
                }
            }
        }
        
        // Sort months within each year
        foreach ($monthsByYear as &$months) {
            sort($months);
        }
        
        // Prepare data for view
        $data = [
            'submissions' => $submissions,
            'summary' => $summary,
            'provinces' => $provinces,
            'districtsByProvince' => $districtsByProvince,
            'allDistricts' => $allDistricts,
            'districtsForSelectedProvince' => $districtsForSelectedProvince,
            'monthsByYear' => $monthsByYear,
            'filters' => [
                'current_district' => $districtFilter,
                'current_region' => $regionFilter,
                'current_disease' => $diseaseFilter,
                'current_year' => $yearFilter,
                'current_month' => $monthFilter
            ]
        ];
        
        // Load the view
        $this->load->view('health_facilities_submissions', $data);
    }

    private function download_excel_report($filters)
    {
        // Get filtered data
        $submissions = $this->model->get_submissions_with_filters($filters);
        
        if (empty($submissions)) {
            $_SESSION['error'] = 'No data found for the selected filters.';
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
        
        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Set document properties
            $spreadsheet->getProperties()
                ->setCreator("Summaries Tz")
                ->setTitle("Health Facilities Submissions Report")
                ->setSubject("Program Data")
                ->setDescription("Report generated from Summaries TZ system");
            
            // Set headers with grouping and column spans
            $this->set_excel_headers($sheet);
            
            // Add data rows
            $this->add_excel_data($sheet, $submissions);
            
            // Auto-size columns
            $this->auto_size_columns($sheet);
            
            // Generate filename with timestamp
            $filename = 'Health Facilities_Submissions_' . date('Y-m-d_H-i-s') . '.xlsx';
            
            // **Alternative: Save to temporary file first**
            $temp_file = sys_get_temp_dir() . '/' . $filename;
            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($temp_file);
            
            // **Clear all buffers**
            if (ob_get_length()) ob_end_clean();
            
            // **Send file using readfile()**
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Content-Length: ' . filesize($temp_file));
            header('Cache-Control: max-age=0');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            readfile($temp_file);
            
            // Clean up temp file
            unlink($temp_file);
            exit;
            
        } catch (Exception $e) {
            error_log("Excel generation error: " . $e->getMessage());
            die("Error generating Excel file: " . htmlspecialchars($e->getMessage()));
        }
    }

    private function set_excel_headers(&$sheet)
    {
        // Clear all merges first
        $sheet->setMergeCells([]);
        
        // ========== ROW 1: MAIN GROUP HEADERS ==========
        
        // Basic Info (4 columns)
        $sheet->mergeCells('A1:D1')->setCellValue('A1', 'BASIC INFO');
        
        // STATISTICS (4 columns)
        $sheet->mergeCells('E1:H1')->setCellValue('E1', 'STATISTICS');
        
        // ADVOCACY - People Reached (15 columns: 5 categories × 3 genders)
        $sheet->mergeCells('I1:W1')->setCellValue('I1', 'ADVOCACY - People Reached');
        
        // ADVOCACY - Meetings (15 columns: 5 categories × 3 genders)
        $sheet->mergeCells('X1:AL1')->setCellValue('X1', 'ADVOCACY - Meetings');
        
        // TRAININGS (18 columns: 6 categories × 3 genders)
        $sheet->mergeCells('AM1:BD1')->setCellValue('AM1', 'TRAININGS');
        
        // POPULATION (15 columns: 5 categories × 3 genders)
        $sheet->mergeCells('BE1:BS1')->setCellValue('BE1', 'POPULATION');
        
        // COVERAGE (36 columns: 3 drugs × 12 columns each) - FIXED: ends at DC
        $sheet->mergeCells('BT1:DC1')->setCellValue('BT1', 'COVERAGE');
        
        // MEDICINES (15 columns: 3 drugs × 5 metrics each) - FIXED: starts at DD
        $sheet->mergeCells('DD1:DR1')->setCellValue('DD1', 'MEDICINES');
        
        // ========== ROW 2: DRUG/SUBGROUP HEADERS ==========
        
        // Basic Info & STATISTICS
        for ($col = 'A'; $col <= 'H'; $col++) {
            $sheet->setCellValue($col . '2', '');
        }
        
        // ADVOCACY - People Reached categories
        $col = 'I';
        $categories = ['Village Leaders', 'Ward Leaders', 'Councilors', 'Citizens', 'Total'];
        foreach ($categories as $category) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 2) . '2')->setCellValue($col . '2', $category);
            $col = $this->nextCol($col, 3);
        }
        
        // ADVOCACY - Meetings categories
        $categories = ['Village Leaders', 'Ward Leaders', 'Councilors', 'Citizens', 'Total'];
        foreach ($categories as $category) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 2) . '2')->setCellValue($col . '2', $category);
            $col = $this->nextCol($col, 3);
        }
        
        // TRAININGS categories
        $categories = ['New HW', 'Retained HW', 'New Teachers', 'Retained Teachers', 'New DD', 'Retained DD'];
        foreach ($categories as $category) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 2) . '2')->setCellValue($col . '2', $category);
            $col = $this->nextCol($col, 3);
        }
        
        // POPULATION categories
        $categories = ['Total Pop', 'Children <5', 'Enrolled SAC', 'Non-Enrolled SAC', 'Total SAC'];
        foreach ($categories as $category) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 2) . '2')->setCellValue($col . '2', $category);
            $col = $this->nextCol($col, 3);
        }
        
        // COVERAGE - Drug headers (12 columns each: # Treated, % Coverage, # SAE, % With SAE, # Inked, % Inked)
        $drugs = ['IVM', 'ALB', 'PZQ'];
        foreach ($drugs as $drug) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 11) . '2')->setCellValue($col . '2', $drug);
            $col = $this->nextCol($col, 12);
        }
        
        // MEDICINES - Drug headers (each drug gets 5 columns: 5 metrics × 1 column each) - FIXED
        $drugs = ['IVM', 'PZQ', 'ALB'];
        $col = 'DD'; // Start at DD (after COVERAGE ends at DC)
        foreach ($drugs as $drug) {
            $sheet->mergeCells($col . '2:' . $this->nextCol($col, 4) . '2')->setCellValue($col . '2', $drug); // 5 columns: 0-4
            $col = $this->nextCol($col, 5);
        }
        
        // ========== ROW 3: METRIC HEADERS ==========
        
        // Basic Info
        $sheet->setCellValue('A3', 'Health Facility');
        $sheet->setCellValue('B3', 'Ward');
        $sheet->setCellValue('C3', 'Disease');
        $sheet->setCellValue('D3', 'MDA Dates');
        
        // STATISTICS
        $sheet->setCellValue('E3', '# Villages');
        $sheet->setCellValue('F3', '# Hamlets');
        $sheet->setCellValue('G3', '# Households');
        $sheet->setCellValue('H3', '# Pri Schools');
        
        // COVERAGE - Metric headers
        $col = 'BT';
        $drugs = ['IVM', 'ALB', 'PZQ'];
        
        foreach ($drugs as $drug) {
            // # Treated - 3 columns (Male/Female/Total)
            $sheet->mergeCells($col . '3:' . $this->nextCol($col, 2) . '3')->setCellValue($col . '3', '# Treated');
            $col = $this->nextCol($col, 3);
            
            // % Coverage - SINGLE column
            $sheet->setCellValue($col . '3', '% Coverage');
            $col = $this->nextCol($col, 1);
            
            // # SAE - 3 columns (Male/Female/Total)
            $sheet->mergeCells($col . '3:' . $this->nextCol($col, 2) . '3')->setCellValue($col . '3', '# SAE');
            $col = $this->nextCol($col, 3);
            
            // % With SAE - SINGLE column
            $sheet->setCellValue($col . '3', '% With SAE');
            $col = $this->nextCol($col, 1);
            
            // # Inked - 3 columns (Male/Female/Total)
            $sheet->mergeCells($col . '3:' . $this->nextCol($col, 2) . '3')->setCellValue($col . '3', '# Inked');
            $col = $this->nextCol($col, 3);
            
            // % Inked - SINGLE column
            $sheet->setCellValue($col . '3', '% Inked');
            $col = $this->nextCol($col, 1);
        }
        
        // MEDICINES - Metric headers (5 metrics for each drug, 1 column each) - FIXED
        $metrics = ['Opening', 'Received', 'Total', 'Used', 'Damaged/Lost'];
        $drugs = ['IVM', 'PZQ', 'ALB'];
        $col = 'DD'; // Start at DD
        
        foreach ($drugs as $drug) {
            foreach ($metrics as $metric) {
                $sheet->setCellValue($col . '3', $metric); // SINGLE column, no merge
                $col = $this->nextCol($col, 1);
            }
        }
        
        // ========== ROW 4: GENDER/UNIT HEADERS ==========
        
        // Set gender headers for all sections that need 3 columns (Male/Female/Total)
        $this->setGenderHeadersRow($sheet, 'I', 5);  // ADVOCACY - People Reached (5 categories)
        $this->setGenderHeadersRow($sheet, 'X', 5);  // ADVOCACY - Meetings (5 categories)
        $this->setGenderHeadersRow($sheet, 'AM', 6); // TRAININGS (6 categories)
        $this->setGenderHeadersRow($sheet, 'BE', 5); // POPULATION (5 categories)
        
        // COVERAGE - Gender headers for count metrics, "%" for percentage columns
        $col = 'BT';
        for ($drug = 0; $drug < 3; $drug++) { // 3 drugs
            // # Treated - 3 gender columns
            $sheet->setCellValue($col . '4', 'Male');
            $sheet->setCellValue($this->nextCol($col, 1) . '4', 'Female');
            $sheet->setCellValue($this->nextCol($col, 2) . '4', 'Total');
            $col = $this->nextCol($col, 3);
            
            // % Coverage - SINGLE column
            $sheet->setCellValue($col . '4', '%');
            $col = $this->nextCol($col, 1);
            
            // # SAE - 3 gender columns
            $sheet->setCellValue($col . '4', 'Male');
            $sheet->setCellValue($this->nextCol($col, 1) . '4', 'Female');
            $sheet->setCellValue($this->nextCol($col, 2) . '4', 'Total');
            $col = $this->nextCol($col, 3);
            
            // % With SAE - SINGLE column
            $sheet->setCellValue($col . '4', '%');
            $col = $this->nextCol($col, 1);
            
            // # Inked - 3 gender columns
            $sheet->setCellValue($col . '4', 'Male');
            $sheet->setCellValue($this->nextCol($col, 1) . '4', 'Female');
            $sheet->setCellValue($this->nextCol($col, 2) . '4', 'Total');
            $col = $this->nextCol($col, 3);
            
            // % Inked - SINGLE column
            $sheet->setCellValue($col . '4', '%');
            $col = $this->nextCol($col, 1);
        }
        
        // MEDICINES - Unit headers (Tablets for all metrics) - FIXED: 15 columns
        $col = 'DD'; // Start at DD
        for ($i = 0; $i < 15; $i++) { // 5 metrics × 3 drugs = 15 columns
            $sheet->setCellValue($col . '4', 'Tablets');
            $col = $this->nextCol($col, 1);
        }
        
        // Apply styles
        $this->apply_excel_styles($sheet);
    }

    private function setGenderHeadersRow(&$sheet, $startCol, $categories)
    {
        $col = $startCol;
        for ($i = 0; $i < $categories; $i++) {
            $sheet->setCellValue($col . '4', 'Male');
            $sheet->setCellValue($this->nextCol($col, 1) . '4', 'Female');
            $sheet->setCellValue($this->nextCol($col, 2) . '4', 'Total');
            $col = $this->nextCol($col, 3);
        }
    }

    // Helper function to get next column
    // Helper function to get next column - USING PHPSPREADSHEET
    private function nextCol($col, $steps = 1)
    {
        $colIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($col);
        $newColIndex = $colIndex + $steps;
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($newColIndex);
    }

    private function add_excel_data(&$sheet, $submissions)
    {
        $row = 5; // Start from row 5 (after 4 header rows)
        
        foreach ($submissions as $index => $sub) {
            // Basic Info
            $sheet->setCellValue('A' . $row, $sub['hfacility_name'] ?? 'N/A');
            $sheet->setCellValue('B' . $row, $sub['ward'] ?? 'N/A');
            $sheet->setCellValue('C' . $row, $sub['disease'] ?? 'N/A');
            
            // MDA Dates
            $mda_date = '';
            if (!empty($sub['mda_start_date'])) {
                $mda_date = date('d/m/Y', strtotime($sub['mda_start_date']));
                if (!empty($sub['mda_end_date'])) {
                    $mda_date .= ' to ' . date('d/m/Y', strtotime($sub['mda_end_date']));
                }
            }
            $sheet->setCellValue('D' . $row, $mda_date);
            
            // STATISTICS (single values)
            $sheet->setCellValue('E' . $row, $sub['statistics_number_of_villages'] ?? 0);
            $sheet->setCellValue('F' . $row, $sub['statistics_number_of_hamlets'] ?? 0);
            $sheet->setCellValue('G' . $row, $sub['statistics_number_of_households'] ?? 0);
            $sheet->setCellValue('H' . $row, $sub['statistics_number_of_primary_schools'] ?? 0);
            
            // ADVOCACY - People Reached
            $this->addThreeColumnData($sheet, $row, 'I', [
                'male' => $sub['advocacy_villages_male'] ?? 0,
                'female' => $sub['advocacy_villages_fem'] ?? 0,
                'total' => $sub['advocacy_villages_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'L', [
                'male' => $sub['advocacy_ward_male'] ?? 0,
                'female' => $sub['advocacy_ward_fem'] ?? 0,
                'total' => $sub['advocacy_ward_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'O', [
                'male' => $sub['advocacy_councilors_male'] ?? 0,
                'female' => $sub['advocacy_councilors_fem'] ?? 0,
                'total' => $sub['advocacy_councilors_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'R', [
                'male' => $sub['advocacy_citizens_male'] ?? 0,
                'female' => $sub['advocacy_citizens_fem'] ?? 0,
                'total' => $sub['advocacy_citizens_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'U', [
                'male' => $sub['advocacy_total_male'] ?? 0,
                'female' => $sub['advocacy_total_fem'] ?? 0,
                'total' => $sub['advocacy_total_total'] ?? 0
            ]);
            
            // ADVOCACY - Meetings (same value for all 3 columns)
            $this->addThreeColumnData($sheet, $row, 'X', [
                'male' => $sub['advocacy_meetings_villages'] ?? 0,
                'female' => $sub['advocacy_meetings_villages'] ?? 0,
                'total' => $sub['advocacy_meetings_villages'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AA', [
                'male' => $sub['advocacy_meetings_ward'] ?? 0,
                'female' => $sub['advocacy_meetings_ward'] ?? 0,
                'total' => $sub['advocacy_meetings_ward'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AD', [
                'male' => $sub['advocacy_meetings_councilors'] ?? 0,
                'female' => $sub['advocacy_meetings_councilors'] ?? 0,
                'total' => $sub['advocacy_meetings_councilors'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AG', [
                'male' => $sub['advocacy_meetings_citizens'] ?? 0,
                'female' => $sub['advocacy_meetings_citizens'] ?? 0,
                'total' => $sub['advocacy_meetings_citizens'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AJ', [
                'male' => $sub['advocacy_meetings_total'] ?? 0,
                'female' => $sub['advocacy_meetings_total'] ?? 0,
                'total' => $sub['advocacy_meetings_total'] ?? 0
            ]);
            
            // TRAININGS
            $this->addThreeColumnData($sheet, $row, 'AM', [
                'male' => $sub['trainings_frontline_hw_new_male'] ?? 0,
                'female' => $sub['trainings_frontline_hw_new_fem'] ?? 0,
                'total' => $sub['trainings_frontline_hw_new_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AP', [
                'male' => $sub['trainings_frontline_hw_retrained_male'] ?? 0,
                'female' => $sub['trainings_frontline_hw_retrained_fem'] ?? 0,
                'total' => $sub['trainings_frontline_hw_retrained_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AS', [
                'male' => $sub['trainings_teachers_new_male'] ?? 0,
                'female' => $sub['trainings_teachers_new_fem'] ?? 0,
                'total' => $sub['trainings_teachers_new_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AV', [
                'male' => $sub['trainings_teachers_retrained_male'] ?? 0,
                'female' => $sub['trainings_teachers_retrained_fem'] ?? 0,
                'total' => $sub['trainings_teachers_retrained_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'AY', [
                'male' => $sub['trainings_drug_distributors_new_male'] ?? 0,
                'female' => $sub['trainings_drug_distributors_new_fem'] ?? 0,
                'total' => $sub['trainings_drug_distributors_new_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'BB', [
                'male' => $sub['trainings_drug_distributors_retrained_male'] ?? 0,
                'female' => $sub['trainings_drug_distributors_retrained_fem'] ?? 0,
                'total' => $sub['trainings_drug_distributors_retrained_total'] ?? 0
            ]);
            
            // POPULATION
            $this->addThreeColumnData($sheet, $row, 'BE', [
                'male' => $sub['population_total_male'] ?? 0,
                'female' => $sub['population_total_fem'] ?? 0,
                'total' => $sub['population_total_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'BH', [
                'male' => $sub['population_children_0_5_male'] ?? 0,
                'female' => $sub['population_children_0_5_fem'] ?? 0,
                'total' => $sub['population_children_0_5_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'BK', [
                'male' => $sub['population_enrolled_children_male'] ?? 0,
                'female' => $sub['population_enrolled_children_fem'] ?? 0,
                'total' => $sub['population_enrolled_children_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'BN', [
                'male' => $sub['population_non_enrolled_children_male'] ?? 0,
                'female' => $sub['population_non_enrolled_children_fem'] ?? 0,
                'total' => $sub['population_non_enrolled_children_total'] ?? 0
            ]);
            
            $this->addThreeColumnData($sheet, $row, 'BQ', [
                'male' => $sub['population_school_age_male'] ?? 0,
                'female' => $sub['population_school_age_fem'] ?? 0,
                'total' => $sub['population_school_age_total'] ?? 0
            ]);
            
            // Calculate totals for coverage percentages
            $total_pop = isset($sub['population_total_total']) ? (int)$sub['population_total_total'] : 1;
            $total_sac = isset($sub['population_school_age_total']) ? (int)$sub['population_school_age_total'] : 1;
            
            // COVERAGE data - percentages as single columns
            $this->add_coverage_data($sheet, $row, $sub, $total_pop, $total_sac);
            
            // MEDICINES data
            $this->add_medicines_data($sheet, $row, $sub);
            
            $row++;
        }
    }

    private function addThreeColumnData(&$sheet, $row, $col, $data)
    {
        $sheet->setCellValue($col . $row, $data['male']);
        $sheet->setCellValue($this->nextCol($col, 1) . $row, $data['female']);
        $sheet->setCellValue($this->nextCol($col, 2) . $row, $data['total']);
    }

    private function add_coverage_data(&$sheet, $row, $sub, $total_pop, $total_sac)
    {
        // Calculate percentages (as percentages, e.g., 85.5)
        $ivm_treated = isset($sub['coverage_ivm_total']) ? (int)$sub['coverage_ivm_total'] : 0;
        $ivm_sae_total = isset($sub['coverage_sae_ivm_total']) ? (int)$sub['coverage_sae_ivm_total'] : 0;
        $ivm_inked_total = isset($sub['coverage_inked_ivm_total']) ? (int)$sub['coverage_inked_ivm_total'] : 0;
        $ivm_coverage = $total_pop > 0 ? ($ivm_treated / $total_pop) * 100 : 0;
        $ivm_sae_percentage = $ivm_treated > 0 ? ($ivm_sae_total / $ivm_treated) * 100 : 0;
        $ivm_inked_percentage = $ivm_treated > 0 ? ($ivm_inked_total / $ivm_treated) * 100 : 0;
        
        $alb_treated = isset($sub['coverage_alb_total']) ? (int)$sub['coverage_alb_total'] : 0;
        $alb_sae_total = isset($sub['coverage_sae_alb_total']) ? (int)$sub['coverage_sae_alb_total'] : 0;
        $alb_inked_total = isset($sub['coverage_inked_alb_total']) ? (int)$sub['coverage_inked_alb_total'] : 0;
        $alb_coverage = $total_pop > 0 ? ($alb_treated / $total_pop) * 100 : 0;
        $alb_sae_percentage = $alb_treated > 0 ? ($alb_sae_total / $alb_treated) * 100 : 0;
        $alb_inked_percentage = $alb_treated > 0 ? ($alb_inked_total / $alb_treated) * 100 : 0;
        
        $pzq_treated = isset($sub['coverage_pzq_total']) ? (int)$sub['coverage_pzq_total'] : 0;
        $pzq_sae_total = isset($sub['coverage_sae_pzq_total']) ? (int)$sub['coverage_sae_pzq_total'] : 0;
        $pzq_inked_total = isset($sub['coverage_inked_pzq_total']) ? (int)$sub['coverage_inked_pzq_total'] : 0;
        $pzq_coverage = $total_sac > 0 ? ($pzq_treated / $total_sac) * 100 : 0;
        $pzq_sae_percentage = $pzq_treated > 0 ? ($pzq_sae_total / $pzq_treated) * 100 : 0;
        $pzq_inked_percentage = $pzq_treated > 0 ? ($pzq_inked_total / $pzq_treated) * 100 : 0;
        
        // IVM Section (12 columns)
        $col = 'BT';
        
        // # Treated - 3 columns
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_ivm_male'] ?? 0,
            'female' => $sub['coverage_ivm_fem'] ?? 0,
            'total' => $ivm_treated
        ]);
        
        // % Coverage - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $ivm_coverage);
        
        // # SAE - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_sae_ivm_male'] ?? 0,
            'female' => $sub['coverage_sae_ivm_fem'] ?? 0,
            'total' => $ivm_sae_total
        ]);
        
        // % With SAE - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $ivm_sae_percentage);
        
        // # Inked - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_inked_ivm_male'] ?? 0,
            'female' => $sub['coverage_inked_ivm_fem'] ?? 0,
            'total' => $ivm_inked_total
        ]);
        
        // % Inked - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $ivm_inked_percentage);
        
        // ALB Section (12 columns)
        $col = $this->nextCol($col, 1);
        
        // # Treated - 3 columns
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_alb_male'] ?? 0,
            'female' => $sub['coverage_alb_fem'] ?? 0,
            'total' => $alb_treated
        ]);
        
        // % Coverage - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $alb_coverage);
        
        // # SAE - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_sae_alb_male'] ?? 0,
            'female' => $sub['coverage_sae_alb_fem'] ?? 0,
            'total' => $alb_sae_total
        ]);
        
        // % With SAE - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $alb_sae_percentage);
        
        // # Inked - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_inked_alb_male'] ?? 0,
            'female' => $sub['coverage_inked_alb_fem'] ?? 0,
            'total' => $alb_inked_total
        ]);
        
        // % Inked - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $alb_inked_percentage);
        
        // PZQ Section (12 columns)
        $col = $this->nextCol($col, 1);
        
        // # Treated - 3 columns
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_pzq_male'] ?? 0,
            'female' => $sub['coverage_pzq_fem'] ?? 0,
            'total' => $pzq_treated
        ]);
        
        // % Coverage - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $pzq_coverage);
        
        // # SAE - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_sae_pzq_male'] ?? 0,
            'female' => $sub['coverage_sae_pzq_fem'] ?? 0,
            'total' => $pzq_sae_total
        ]);
        
        // % With SAE - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $pzq_sae_percentage);
        
        // # Inked - 3 columns
        $col = $this->nextCol($col, 1);
        $this->addThreeColumnData($sheet, $row, $col, [
            'male' => $sub['coverage_inked_pzq_male'] ?? 0,
            'female' => $sub['coverage_inked_pzq_fem'] ?? 0,
            'total' => $pzq_inked_total
        ]);
        
        // % Inked - SINGLE column (as percentage)
        $col = $this->nextCol($col, 3);
        $sheet->setCellValue($col . $row, $pzq_inked_percentage);
    }

    private function add_medicines_data(&$sheet, $row, $sub)
    {
        // MEDICINES data starts at DD (after COVERAGE ends at DC)
        $col = 'DD';
        
        // Debug: Uncomment this to see what fields are available
        /*
        error_log("=== DEBUG: Available medicine fields ===");
        foreach ($sub as $key => $value) {
            if (strpos($key, 'medicines') !== false || 
                strpos($key, 'ivm') !== false || 
                strpos($key, 'pzq') !== false || 
                strpos($key, 'alb') !== false) {
                error_log("$key => $value");
            }
        }
        */
        
        // IVM - Get values from database (adjust field names as needed)
        $ivm_opening = $sub['medicines_ivm_opening'] ?? 
                    $sub['ivm_opening'] ?? 
                    $sub['medicines_opening_ivm'] ?? 
                    0;
        
        $ivm_received = $sub['medicines_ivm_received'] ?? 
                        $sub['ivm_received'] ?? 
                        $sub['medicines_received_ivm'] ?? 
                        0;
        
        $ivm_used = $sub['medicines_ivm_used'] ?? 
                    $sub['ivm_used'] ?? 
                    $sub['medicines_used_ivm'] ?? 
                    0;
        
        $ivm_damaged = $sub['medicines_ivm_damaged'] ?? 
                    $sub['ivm_damaged'] ?? 
                    $sub['medicines_damaged_ivm'] ?? 
                    0;
        
        $ivm_total = $ivm_opening + $ivm_received;
        
        // PZQ
        $pzq_opening = $sub['medicines_pzq_opening'] ?? 
                    $sub['pzq_opening'] ?? 
                    $sub['medicines_opening_pzq'] ?? 
                    0;
        
        $pzq_received = $sub['medicines_pzq_received'] ?? 
                        $sub['pzq_received'] ?? 
                        $sub['medicines_received_pzq'] ?? 
                        0;
        
        $pzq_used = $sub['medicines_pzq_used'] ?? 
                    $sub['pzq_used'] ?? 
                    $sub['medicines_used_pzq'] ?? 
                    0;
        
        $pzq_damaged = $sub['medicines_pzq_damaged'] ?? 
                    $sub['pzq_damaged'] ?? 
                    $sub['medicines_damaged_pzq'] ?? 
                    0;
        
        $pzq_total = $pzq_opening + $pzq_received;
        
        // ALB
        $alb_opening = $sub['medicines_alb_opening'] ?? 
                    $sub['alb_opening'] ?? 
                    $sub['medicines_opening_alb'] ?? 
                    0;
        
        $alb_received = $sub['medicines_alb_received'] ?? 
                        $sub['alb_received'] ?? 
                        $sub['medicines_received_alb'] ?? 
                        0;
        
        $alb_used = $sub['medicines_alb_used'] ?? 
                    $sub['alb_used'] ?? 
                    $sub['medicines_used_alb'] ?? 
                    0;
        
        $alb_damaged = $sub['medicines_alb_damaged'] ?? 
                    $sub['alb_damaged'] ?? 
                    $sub['medicines_damaged_alb'] ?? 
                    0;
        
        $alb_total = $alb_opening + $alb_received;
        
        // IVM - 5 columns (DD, DE, DF, DG, DH)
        $sheet->setCellValue($col . $row, $ivm_opening);        // DD
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $ivm_received);       // DE
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $ivm_total);          // DF
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $ivm_used);           // DG
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $ivm_damaged);        // DH
        $col = $this->nextCol($col, 1);
        
        // PZQ - 5 columns (DI, DJ, DK, DL, DM)
        $sheet->setCellValue($col . $row, $pzq_opening);        // DI
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $pzq_received);       // DJ
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $pzq_total);          // DK
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $pzq_used);           // DL
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $pzq_damaged);        // DM
        $col = $this->nextCol($col, 1);
        
        // ALB - 5 columns (DN, DO, DP, DQ, DR)
        $sheet->setCellValue($col . $row, $alb_opening);        // DN
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $alb_received);       // DO
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $alb_total);          // DP
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $alb_used);           // DQ
        $col = $this->nextCol($col, 1);
        $sheet->setCellValue($col . $row, $alb_damaged);        // DR
    }
    private function apply_excel_styles(&$sheet)
    {
        // Clear all existing styles first
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();
        
        $defaultStyle = [
            'font' => [
                'name' => 'Arial',
                'size' => 10,
                'color' => ['rgb' => '000000']
            ]
        ];
        
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray($defaultStyle);
        
        // Style for main group headers (Row 1)
        $groupStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];
        
        // Apply to all main headers - UPDATED MEDICINES RANGE
        $sheet->getStyle('A1:D1')->applyFromArray($groupStyle);
        $sheet->getStyle('E1:H1')->applyFromArray($groupStyle);
        $sheet->getStyle('I1:W1')->applyFromArray($groupStyle);
        $sheet->getStyle('X1:AL1')->applyFromArray($groupStyle);
        $sheet->getStyle('AM1:BD1')->applyFromArray($groupStyle);
        $sheet->getStyle('BE1:BS1')->applyFromArray($groupStyle);
        $sheet->getStyle('BT1:DC1')->applyFromArray($groupStyle); // UPDATED: BT to DC (was BT to DP)
        $sheet->getStyle('DD1:DR1')->applyFromArray($groupStyle); // UPDATED: DD to DR (was DQ to ET)
        
        // Row 2 styles (sub-group headers)
        $subGroupStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size' => 11
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];
        
        // Apply to row 2 drug headers
        // COVERAGE drugs (12 columns each) - UPDATED RANGES
        $sheet->getStyle('BT2:CE2')->applyFromArray($subGroupStyle); // IVM: BT to CE (12 columns)
        $sheet->getStyle('CF2:CQ2')->applyFromArray($subGroupStyle); // ALB: CF to CQ (12 columns)
        $sheet->getStyle('CR2:DC2')->applyFromArray($subGroupStyle); // PZQ: CR to DC (12 columns)
        
        // MEDICINES drugs (5 columns each) - UPDATED RANGES
        $sheet->getStyle('DD2:DH2')->applyFromArray($subGroupStyle); // IVM: DD to DH (5 columns)
        $sheet->getStyle('DI2:DM2')->applyFromArray($subGroupStyle); // PZQ: DI to DM (5 columns)
        $sheet->getStyle('DN2:DR2')->applyFromArray($subGroupStyle); // ALB: DN to DR (5 columns)
        
        // Row 3-4 styles
        $categoryStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size' => 10
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F1F5F9']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];
        
        // Apply to rows 3-4
        for ($row = 3; $row <= 4; $row++) {
            for ($col = 'A'; $col <= $highestColumn; $col++) {
                $sheet->getStyle($col . $row)->applyFromArray($categoryStyle);
            }
        }
        
        // Add borders to all cells
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1']
                ]
            ]
        ];
        
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray($borderStyle);
        
        // Center align all cells
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        
        // Format numeric cells
        $sheet->getStyle('E5:' . $highestColumn . $highestRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0');
        
        // Format percentage cells as numbers with 1 decimal (e.g., 85.5)
        // UPDATED: These columns need to be recalculated based on new structure
        $percentageColumns = [];
        
        // For IVM: % Coverage is at column BU, % With SAE at BX, % Inked at CA
        // For ALB: % Coverage is at CF, % With SAE at CI, % Inked at CL  
        // For PZQ: % Coverage is at CR, % With SAE at CU, % Inked at CX
        
        $percentageColumns = ['BU', 'BX', 'CA', 'CF', 'CI', 'CL', 'CR', 'CU', 'CX'];
        
        foreach ($percentageColumns as $col) {
            $sheet->getStyle($col . '5:' . $col . $highestRow)
                ->getNumberFormat()
                ->setFormatCode('0.0');
        }
        
        // Freeze header rows
        $sheet->freezePane('A5');
        
        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        
        // Set width for all other columns
        foreach (range('E', $highestColumn) as $col) {
            $sheet->getColumnDimension($col)->setWidth(10);
        }
        
        // Set row heights
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(2)->setRowHeight(25);
        $sheet->getRowDimension(3)->setRowHeight(20);
        $sheet->getRowDimension(4)->setRowHeight(20);
        
        // Auto size columns for basic info
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);
    }

    private function auto_size_columns(&$sheet)
    {
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
    }
}
?>


