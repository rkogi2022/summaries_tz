<?php

class submissions_dtw extends Controller
{

   function getRegion(){
      if (session_status() === PHP_SESSION_NONE) {
         session_start();
      }
      return  $_SESSION['region'];
   }

   function getDistricts(){
      if (session_status() === PHP_SESSION_NONE) {
         session_start();
      }
      return  $_SESSION['districts'];
   }

   function getRole(){
      if (session_status() === PHP_SESSION_NONE) {
         session_start();
      }
      return  $_SESSION['role'];
   }
      
   public function index() {
      $region = strtoupper($this->getRegion());
      $districts = json_encode($this->getDistricts());

      //Where there are multiple districts, create array for sending data - arrange by districts and HFs in districts - link with submissions summary table.
      //TODO: Create submissions summary table with submissions type being dtw/ifa and for dtw - schools/village
      $facilities = json_decode(json_encode($this->model->facilities_list($districts)),true);

      // load views
      require APP . 'view/_templates/dtw_headers/submissions_header.php';
      require APP . 'view/submissions_dtw.php';
      require APP . 'view/_templates/footer.php';
   }

   public function open_summary_form (){

      $role_value = $this->getRole();

      $role = isset($role_value) ? $role_value : null;

      // Fetch region, district, and HF from the GET request
      $region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : null;
      $district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : null;
      $hf = isset($_GET['hf']) ? htmlspecialchars($_GET['hf']) : null;
      $villageOrSchool = isset($_GET['villageOrSchool']) ? htmlspecialchars($_GET['villageOrSchool']) : null;

      /* trying to get pzq and abz values */
      // assumption is that treatment is by district(As is in the microplan table) and district is in the session
      $getDistricts =$this->getDistricts();
      $districts = isset( $getDistricts) ?  $getDistricts : null;
      $pzq_treat=null;
      $abz_treat=null;
      if (!is_null($districts)){
          $is_treating=$this->model->get_dtw_protocols_treating($districts[0]);
          $pzq_treat = $is_treating->pzq_treat ? $is_treating->pzq_treat : 0 ;
          $abz_treat = $is_treating->abz_treat ? $is_treating->abz_treat : 0 ;
      }

      // load views
      require APP . 'view/_templates/dtw_headers/submissions_header.php';
      require APP . 'view/treatment_summary.php';
      require APP . 'view/_templates/footer.php';
   }

   public function open_submitted_form (){

      $role_value = $this->getRole();

      $role = isset($role_value) ? $role_value : null;

      // Fetch region, district, and HF from the GET request
      $region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : null;
      $district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : null;
      $hf = isset($_GET['hf']) ? htmlspecialchars($_GET['hf']) : null;
      $villageOrSchool = isset($_GET['villageOrSchool']) ? htmlspecialchars($_GET['villageOrSchool']) : null;

      /* trying to get pzq and abz values */
      // assumption is that treatment is by district(As is in the microplan table) and district is in the session
      $getDistricts =$this->getDistricts();
      $districts = isset( $getDistricts) ?  $getDistricts : null;
      $pzq_treat=null;
      $abz_treat=null;
      if (!is_null($districts)){
          $is_treating=$this->model->get_dtw_protocols_treating($districts[0]);
          $pzq_treat = $is_treating->pzq_treat ? $is_treating->pzq_treat : 0 ;
          $abz_treat = $is_treating->abz_treat ? $is_treating->abz_treat : 0 ;
      }

      // load views
      require APP . 'view/_templates/dtw_headers/submissions_header.php';
      require APP . 'view/treatment_summary_submitted.php';
      require APP . 'view/_templates/footer.php';
   }

   public function view_submissions(){
      $role_value = $this->getRole();
      $role = isset($role_value) ? $role_value : null;

      // Fetch region, district, and HF from the GET request
      $region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : null;
      $district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : null;
      $hf = isset($_GET['hf']) ? htmlspecialchars($_GET['hf']) : null;
      $villageOrSchool = isset($_GET['villageOrSchool']) ? htmlspecialchars($_GET['villageOrSchool']) : null;
      $selectedYear = isset($_GET['year']) ? htmlspecialchars($_GET['year']) : null;

      /* trying to get pzq and abz values */
      // assumption is that treatment is by district(As is in the microplan table) and district is in the session
      $getDistricts =$this->getDistricts();
      $districts = isset( $getDistricts) ?  $getDistricts : null;
      $pzq_treat=null;
      $abz_treat=null;

      if (!is_null($districts)){
         $is_treating=$this->model->get_dtw_protocols_treating($districts[0]);
         $pzq_treat = $is_treating->pzq_treat ? $is_treating->pzq_treat : 0 ;
         $abz_treat = $is_treating->abz_treat ? $is_treating->abz_treat : 0 ;
      }

      $submissions = $this->model->get_past_dtw_submissions($hf);

      if (!empty($submissions)) {
         // Filter submissions based on year
         $filteredSubmissions = $this->filter_submissions_by_year($submissions, $selectedYear);
      }

      if (!empty($filteredSubmissions)) {
         // Load views
         require APP . 'view/_templates/dtw_headers/submissions_header.php';
         require APP . 'view/treatment_summary_submitted.php';
         require APP . 'view/_templates/footer.php';      
      }
   }

   public function get_past_submissions() {
      if (isset($_GET['hf']) && isset($_GET['selectedYear'])) {
         $hf = htmlspecialchars($_GET['hf']);
         $selectedYear = htmlspecialchars($_GET['selectedYear']);
         $submissions = $this->model->get_past_dtw_submissions($hf);

         // Check if submissions are empty before filtering
         if (empty($submissions)) {
            header('Content-Type: application/json');
            echo json_encode(["message" => "No submissions found."]);
            return;
         }
         
         // Filter submissions based on year
         $filteredSubmissions = $this->filter_submissions_by_year($submissions, $selectedYear);

         // If no submissions match the year, return a message
         if (empty($filteredSubmissions)) {
            header('Content-Type: application/json');
            echo json_encode(["message" => "No submissions found for the selected year."]);
            return;
         }

         // Return filtered submissions
         header('Content-Type: application/json');
         echo json_encode($filteredSubmissions);
      }
   }

   private function filter_submissions_by_year($submissions, $selectedYear) {
      return array_filter($submissions, function ($submission) use ($selectedYear) {
         // Extract year from date submitted
         $submissionYear = date('Y', strtotime($submission->date_submitted));
         return $submissionYear == $selectedYear;
      });
   }
}