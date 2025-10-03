<?php

/**
 * Class Home
 *
 * Please note:
 * Don't use the same name for class and method, as this might trigger an (unintended) __construct of the class.
 * This is really weird behaviour, but documented here: http://php.net/manual/en/language.oop5.decon.php
 *
 */
class home extends Controller
{
    function getRole() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }

    public function get_user_council(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return !empty($_SESSION['councils']) ? $_SESSION['councils'][0] : null;

    }

    public function index()
    {
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        $role_raw = $this->getRole();
        $role = $role_raw !== null ? strtolower($role_raw) : ''; 

        // Fetch all provinces
        $provinces = $this->model->province_list();

        // Prepare array to hold districts grouped by province
        $districtsByProvince = [];

        foreach ($provinces as $province) {
            $provinceName = $province['province'];
            $districts = $this->model->districts_list($provinceName);

            // Add treatment info for each district if not admin/program
            foreach ($districts as &$district) {
                if ($role === 'program' || $role === 'admin') {
                    $district['ONCHO']   = 0;
                    $district['STH']     = 0;
                    $district['SCHISTO'] = 0;
                } else {
                    $treatments = $this->model->getTreatmentsByDistrict($district['district']);
                    $district['ONCHO']   = $treatments['ONCHO'] ?? 0;
                    $district['STH']     = $treatments['STH'] ?? 0;
                    $district['SCHISTO'] = $treatments['SCHISTO'] ?? 0;
                }
            }

            $districtsByProvince[$provinceName] = $districts;
        }

        // Load views
        require APP . 'view/_templates/header.php';
        require APP . 'view/home/index.php';
        require APP . 'view/_templates/footer.php';
    }

    public function edit_hf_list_dtw() {

        // load views
        require APP . 'view/_templates/dtw_headers/dtw_edit_hf_list_header.php';
        require APP . 'view/edit_hf_list.php';
        require APP . 'view/_templates/footer.php';
    }

    public function edit_hf_list_ifa() {
        // load views
        require APP . 'view/_templates/ifa_headers/ifa_edit_hf_list_header.php';
        require APP . 'view/edit_hf_list.php';
        require APP . 'view/_templates/footer.php';
    }

    public function populate_Councils(){

        $region = $_POST['selectedRegion'];

        $councils = $this->model->councils_list_all($region);

        header('Content-Type: application/json'); 
        echo json_encode($councils);
        exit;
    }

    public function list_Facilities(){

        $council = $_POST['selectedCouncil'];

        $facilities = $this->model->facilities_list_all($council);

        header('Content-Type: application/json'); 
        echo json_encode($facilities);
        exit;
    }

    public function update_facilities() {
        $updatedFacilities = $_POST['updatedFacilities'];
        $successCount = 0;

        // Loop through each edited facility and update the database
        foreach ($updatedFacilities as $facility) {
            $data = [
                'no' => $facility['id'],
                'hfacility_name' => $facility['hfName'],
                'hsector_type' => $facility['sectorType'],
                'ta_name' => empty($facility['taName']) ? null : $facility['taName'],
            ];

            $success = $this->model->update_health_facility($data);

            if ($success) {
                $successCount++;
            }
        }

        if ($successCount == count($updatedFacilities)) {
            $success = true;
            $msg = "Health facilities updated successfully";
        } else {
            $success = false;
            $msg = "Some health facilities failed to update successfully";
        }

        header('Content-type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg,
            'updatedCount' => $successCount
        ]);
    }

    public function delete_facilities() {
        $facilityIds = $_POST['deletedFacilities'];
        $successCount = 0;

        foreach ($facilityIds as $facilityId) {
            $success = $this->model->delete_health_facility($facilityId);

            if ($success) {
                $successCount++;
            }
        }

        if ($successCount == count($facilityIds)) {
            $success = true;
            $msg = "Health facilities deleted successfully";
        } else {
            $success = false;
            $msg = "Some health facilities failed to delete successfully";
        }

        header('Content-type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg,
            'deletedCount' => $successCount
        ]);
    }

    public function add_facilities() {
        $addedFacilities = $_POST['addedFacilities'];
        $successCount = 0;

        // Loop through each added facility and insert it into the database
        foreach ($addedFacilities as $facility) {
            $data = [
                'region' => $facility['region'],
                'council' => $facility['council'],
                'hfacility_name' => $facility['hfName'],
                'hsector_type' => $facility['sectorType'],
                'ta_name' => $facility['taName'],
            ];

            $success = $this->model->insert_health_facility($data);

            if ($success) {
                $successCount++;
            }
        }

        if ($successCount == count($addedFacilities)) {
            $success = true;
            $msg = "Health facilities added successfully";
        } else {
            $success = false;
            $msg = "Some health facilities were not added successfully";
        }

        header('Content-type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg,
            'addedCount' => $successCount
        ]);
    }
}
