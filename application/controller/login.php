<?php

class login extends Controller
{
   
    public function index(){
        if (isset($_GET['error'])) {
            $invalid_credentials = '<div class="error-msg"> Invalid email or password </div>';
        }
        require APP . 'view/login/index.php';
        require APP . 'view/_templates/footer.php';
    }

    public function user_login() 
    {
        session_start();

        $staff = $this->model->getStaff($_POST["inputEmailAddress"]);
       
        if ($staff != null) {
            $saved_password = $staff->password;

            // Safe JSON decode for null
            $_SESSION['district'] = $staff->ou_district 
                ? json_decode($staff->ou_district, true) 
                : [];
            $_SESSION['province'] = $staff->ou_province;
            $_SESSION['role'] = $staff->role;

            // Trim login input
            $is_correct_user = password_verify(trim($_POST["inputPassword"]), $saved_password);
    
            if ($is_correct_user) {
                $user_email = $_POST["inputEmailAddress"];
                if ($user_email) {
                    $parts = explode('@', $user_email);
                    $user_name = $parts[0];
                    if (strpos($user_name, '.') !== false) {
                        $nameParts = explode('.', $user_name);
                        $user_name = $nameParts[0];
                    }
                    $_SESSION['user'] = ucfirst($user_name);
                }

                // Redirect to home or role-specific page
                header('Location:' . URL . 'home/index/');
                exit();
            } else {
                // Password verification failed
                header('Location:' . URL . 'login/index?error=invalid_credentials');
                exit();
            }
        } else {
            // Staff not found
            header('Location:' . URL . 'login/index?error=invalid_credentials');
            exit(); 
        }
    }

    // Show password reset page
    public function password_reset() 
    {
        session_start();

        if (isset($_GET['error'])) {
            $invalid_credentials = '<div class="error-msg"> An error occurred, please try again.</div>';
        } elseif (isset($_GET['success'])) {
            $successful_login = '<div class="success-msg"> Password reset successfully. Taking you back to login page...</div>';
            echo '<script>
                    setTimeout(function() {
                        window.location.href = "' . URL . 'login/index/";
                    }, 1700); 
                  </script>';
        } elseif (isset($_GET['null'])) {
            $null_result = '<div class="error-msg"> No user found with the given email address.</div>';
        }

        require APP . 'view/login/reset_password.php';
        require APP . 'view/_templates/footer.php';
    }

    // Handle password reset submission
    public function submit_password_reset() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['inputEmailAddress'];
            $newPassword1 = $_POST['newPassword1'];

            // Call model function (pass plain password, model hashes it)
            $update_query = $this->model->reset_password($email, $newPassword1);

            if ($update_query) {
                header('Location:' . URL . 'login/password_reset?success');
            } else {
                header('Location:' . URL . 'login/password_reset?null');
            }

        } else {
            header('Location:' . URL . 'login/password_reset?error=invalid_credentials');
        }
    }

    public function logout(){
        session_start();
        session_unset();
        session_destroy();
        header('Location:' . URL . 'login/index/');
    }
}
