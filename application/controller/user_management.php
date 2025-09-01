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

    public function download_users_template(){
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="multiple_users_template.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, array('EMAIL','REGION','COUNCIL','ROLE'));
        
        fclose($output);
    }

    public function insert_one_user(){
        if( $_SERVER['REQUEST_METHOD'] == 'POST'){
            $email = $_POST['email'] ;
            $region =$_POST['region']  ;
            $council_array= array($_POST['council']) ;
            $council = json_encode($council_array); 
            $role =$_POST['role'] ;

            if(is_null($role) || is_null($email) ){
                $error='Role and Email cannot be empty';

                header('Content-Type: application/json'); 
                echo json_encode($error);
                
                exit;
            
            } else{
                
                if($region=='null' || $council == 'null'){
                    $council=null;
                    $region=null;
                }

                $success= $this->model->insert_user($email,$region,$council,$role);
                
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

    public function upload_users(){
        if ($_FILES['multiple_users_template']['error'] === UPLOAD_ERR_OK) {

            $file_handle = fopen($_FILES['multiple_users_template']['tmp_name'], "r");
            
            //Validation checks
            if ($file_handle !== false) {
                
                //Validation 1: Headers match expected header - means the file is correct
                    // Read the first row of the file, the headers, also removes them from being added to insert array 
                    $file_header=fgetcsv($file_handle, 1024);
                    $expected_header = array('EMAIL', 'REGION', 'COUNCIL','ROLE');

                    if ($file_header != $expected_header){
                        $errors = "Error: Incorrect file uploaded, please confirm and re-upload";
                        header('Content-Type: application/json');
                        echo json_encode($errors);
                        exit();
                    }

                // Check for empty cells 
                //Validation 2: no blanks    
               
                    $csv_data =[];
                    $line_no = 1; 

                    while (($line_of_text = fgetcsv($file_handle, 1024)) !== false) {
                        $line_no++;

                        foreach ($line_of_text as $index => $value) {
                            if (empty(trim($value))) {
                                $errors = "Error: Blank cells are not allowed. Please fill all cells. Error in row: $line_no.";
                                header('Content-Type: application/json');
                                echo json_encode($errors);
                                exit();
                            }
                        }

                        // Validation 3: correct region names
                        $acceptable_regions =['central', 'northern','southern']; ///TO CHANGE
                        
                        //check for acceptable regions                         
                        if (!in_array(strtolower($line_of_text[1]), $acceptable_regions)) {
                            $errors = "Error: Incorrect region name {$line_of_text[1]}. Error in row: {$line_no}.";
                            header('Content-Type: application/json');
                            echo json_encode($errors);
                            exit();
                        }

                        //TODO: Validate according to region and councils

                        //Validation 4: correct role names
                        $acceptable_roles =['council', 'program','region', 'admin'];
                                                            
                        //check for acceptable roles
                        if (!in_array(strtolower($line_of_text[3]), $acceptable_roles)) {
                            $errors = "Error: Incorrect role name {$line_of_text[3]}. Error in row: {$line_no}.";

                            header('Content-Type: application/json');
                            echo json_encode($errors);
                            
                            exit();
                        }
                                                            
                        array_push($csv_data, $line_of_text);
                    }
                
                fclose($file_handle);
    
                $results = [];

                foreach ($csv_data as $row) {
                    $email = $row[0];
                    $region = $row[1];
                    $council_array= array($row[2]);
                    $council = json_encode($council_array) ; 
                    $role = $row[3];
                    try {
                        $success= $this->model->insert_user($email,$region,$council,$role);
                        if ($success) {
                            $results[] = $success; // Collect the success data
                        } else {
                            echo "Error: Error adding $email";
                        }
                    } catch (Exception $e) {
                        echo "Error: Failed to add $email " . $e->getMessage() . "\n";
                    }
                }
                
                // Encode the results array to JSON and output it
                echo json_encode($results);
           
            } else {
                echo json_encode('Error opening the uploaded file.');
            }
        } else {
            echo json_encode('Error uploading file: No file selected or upload failed.');
        }
    }

    public function edit_user(){
        if( $_SERVER['REQUEST_METHOD'] == 'POST'){
            $email = $_POST['email'] ;
            $id = $_POST['id'] ;
            $region =$_POST['region']  ;
        
            $council_array= array($_POST['council']) ;
            $council = json_encode($council_array); 
            $role =$_POST['role'] ;

            if(is_null($role)|| is_null($email) || is_null($id)){
                $error='Role or Email cannot be empty';
                
                header('Content-Type: application/json'); 
                echo json_encode($error);
                
                exit;

            } else{
                
                if(trim($region) =='' || trim($council) == ''){
                    $council=null;
                    $region=null;
                }
                
                $success= $this->model->edit_user($id,$email,$region,$council,$role);
                
                if($success){
                    $message= "User details successfully updated";
                    
                    header('Content-Type: application/json'); 
                    echo json_encode($message);
                    
                    exit;
                } else{
                    $error='Failed to update user details';
                    
                    header('Content-Type: application/json'); 
                    echo json_encode($error);
                    
                    exit;
                }
            
            }
        } else {
            $error='An error occurred. Failed to update user details';
            
            header('Content-Type: application/json'); 
            echo json_encode($error);
            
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