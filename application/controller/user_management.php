<?php

class user_management extends Controller
{
    public function index() {
        $users = $this->model->get_users();

        //print_r($users);
        require APP . 'view/_templates/header.php';
        require APP . 'view/user_management/index.php';
        require APP . 'view/_templates/footer.php';
    }

    public function download_users_template() 
    {
        // Output headers
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="multiple_users_template.csv"');
        header('Cache-Control: max-age=0');

        $output = fopen('php://output', 'w');

        // Add UTF-8 BOM to fix Excel encoding issues
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // CSV header row
        fputcsv($output, array('EMAIL','PROVINCE','DISTRICT','ROLE'));

        // Optional: add example row
        fputcsv($output, array('example@email.com','Arusha','Arusha District Council','district'));

        fclose($output);
        exit; // important to stop further output
    }

    public function insert_one_user(){
        if( $_SERVER['REQUEST_METHOD'] == 'POST'){
            $email = $_POST['email'] ;
            $province =$_POST['province']  ;
            $district = $_POST['district'] ?: null;
            $role =$_POST['role'] ;

            if(is_null($role) || is_null($email) ){
                $error='Role and Email cannot be empty';

                header('Content-Type: application/json'); 
                echo json_encode($error);
                
                exit;
            
            } else{
                
                if($province=='null' || $district == 'null'){
                    $province=null;
                    $district=null;
                }

                $success= $this->model->insert_user($email,$province,$district,$role);
                
                if($success){
                    $message= "User successfully added.";

                    header('Content-Type: application/json'); 
                    echo json_encode($message);

                    exit;
                } else {
                    $error='Failed to add user.';

                    header('Content-Type: application/json'); 
                    echo json_encode($error);
                    
                    exit;
                }
            }
        
        } else{
            $error='An error occurred. Failed to add user.';

            header('Content-Type: application/json'); 
            echo json_encode($error);
            
            exit;
        }
    }

    public function upload_users()
    {
        header('Content-Type: application/json');

        if (!isset($_FILES['multiple_users_template'])) {
            echo json_encode(['status'=>'error','message'=>'No file uploaded']);
            exit();
        }

        if ($_FILES['multiple_users_template']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status'=>'error','message'=>'Upload failed: ' . $_FILES['multiple_users_template']['error']]);
            exit();
        }

        $file_handle = fopen($_FILES['multiple_users_template']['tmp_name'], "r");

        if ($file_handle === false) {
            echo json_encode(['status'=>'error','message'=>'Error opening uploaded file']);
            exit();
        }

        // Validate header
        $file_header = fgetcsv($file_handle, 1024);

        if ($file_header === false) {
            echo json_encode(['status'=>'error','message'=>'CSV file is empty']);
            fclose($file_handle);
            exit();
        }

        // Remove BOM if exists
        $file_header[0] = preg_replace('/^\x{FEFF}/u', '', $file_header[0]);

        // Trim and uppercase
        $file_header = array_map(function($h){ return strtoupper(trim($h)); }, $file_header);

        $expected_header = ['EMAIL','PROVINCE','DISTRICT','ROLE'];

        if ($file_header !== $expected_header) {
            echo json_encode([
                'status'=>'error',
                'message'=>'Incorrect CSV header. Expected: '.implode(',', $expected_header)
            ]);
            fclose($file_handle);
            exit();
        }

        $csv_data = [];
        $line_no = 1;
        $acceptable_roles = ['district','program','province','admin'];

        while (($row = fgetcsv($file_handle, 1024)) !== false) {
            $line_no++;

            // Check for blank cells
            foreach ($row as $i => $value) {
                if (empty(trim($value))) {
                    fclose($file_handle);
                    echo json_encode(['status'=>'error','message'=>"Blank cells are not allowed. Row $line_no"]);
                    exit();
                }
            }

            // Validate role
            if (!in_array(strtolower($row[3]), $acceptable_roles)) {
                fclose($file_handle);
                echo json_encode(['status'=>'error','message'=>"Invalid role '{$row[3]}' on row $line_no"]);
                exit();
            }

            $csv_data[] = $row;
        }

        fclose($file_handle);

        $added_users = [];
        $errors = [];

        foreach ($csv_data as $row) {
            $email = $row[0];
            $province = $row[1] ?: null;
            $district = $row[2] ?: null;
            $role = strtolower($row[3]);

            try {
                $success = $this->model->insert_user($email, $province, $district, $role);
                if ($success) {
                    $added_users[] = $email;
                } else {
                    $errors[] = "Failed to add user: $email";
                }
            } catch (Exception $e) {
                $errors[] = "Error adding $email: " . $e->getMessage();
            }
        }

        if (count($errors) > 0) {
            echo json_encode(['status'=>'partial','added'=>$added_users,'errors'=>$errors]);
        } else {
            echo json_encode(['status'=>'success','added'=>$added_users]);
        }

        exit();
    }

    public function edit_user() 
    {
        header('Content-Type: application/json'); // Important: return JSON

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $email = $_POST['email'] ?? '';
            $province = $_POST['province'] ?? '';
            $district = $_POST['district'] ?? '';
            $role = $_POST['role'] ?? '';

            if (!$id) {
                echo json_encode(['status' => 'error', 'message' => 'User ID is required']);
                exit;
            }

            $result = $this->model->edit_user($id, $email, $province, $district, $role);

            if ($result) {
                echo json_encode(['status' => 'success', 'message' => 'User updated successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Update failed']);
            }

            exit;
        }
    }

    public function delete_user(){
        if( $_SERVER['REQUEST_METHOD'] == 'POST'){
          
            $id = $_POST['id'] ;
           
                $success= $this->model->delete_user($id);
                
                if($success){
                    $message= "User details successfully deleted";
                    
                    header('Content-Type: application/json'); 
                    echo json_encode($message);
                
                    exit;
                
                } else{
                    $error='Failed to delete user details';
                    
                    header('Content-Type: application/json');
                    echo json_encode($error);
                    
                    exit;
                }
            
        } else {
            $error='An error occurred. Failed to delete user details';
            
            header('Content-Type: application/json'); 
            echo json_encode($error);
            
            exit;
        }
    }
}
?>