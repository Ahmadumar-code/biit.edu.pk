    <?php
    session_start();
    require_once 'connection.php';
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['company-register-email'])) {
        $company_name = mysqli_real_escape_string($conn, $_POST['company-register-name']);
        $company_email = mysqli_real_escape_string($conn, $_POST['company-register-email']);
        $company_password = mysqli_real_escape_string($conn, $_POST['company-register-password']);
        $company_confirm_password = mysqli_real_escape_string($conn, $_POST['company-register-confirm-password']);
    
        // 1. Validation
        if (empty($company_name) || empty($company_email) || empty($company_password) || empty($company_confirm_password)) {
            $_SESSION['error'] = 'company_empty_fields';
            header("Location: ../companylogin.php");
            exit();
        }
        //checking both the passwords to be same
        if ($company_password !== $company_confirm_password) {
            $_SESSION['error'] = 'company_password_mismatch';
            header("Location: ../companylogin.php");
            exit();
        }
        if (!isEmailDomainValid($company_email)) {
            $_SESSION['error'] = 'company_invalid_email_domain';
            header("Location: ../job_fair_login");
            exit();
        }
        $check_user = mysqli_query($conn, "SELECT 1 FROM user WHERE user_id='$company_name'");
        $check_company = mysqli_query($conn, "SELECT 1 FROM Company WHERE company_name='$company_name' OR company_email='$company_email'");
        if (mysqli_num_rows($check_user) > 0 || mysqli_num_rows($check_company) > 0) {
            $_SESSION['error'] = 'company_already_exists';
            header("Location: ../companylogin.php");
            exit();
        }
        $hashed_password = sha1($company_password);
        $user_role = 'Company';
        mysqli_begin_transaction($conn);
        try {
            // Insert into user table
            $sql_user = "INSERT INTO user (user_id, user_password, user_role) VALUES (?, ?, ?)";
            $stmt_user = mysqli_prepare($conn, $sql_user);
            mysqli_stmt_bind_param($stmt_user, 'sss', $company_name, $hashed_password, $user_role);
            if (!mysqli_stmt_execute($stmt_user)) {
                throw new Exception("User insert failed: " . mysqli_stmt_error($stmt_user));
            }
            // Insert into company table
            $sql_company = "INSERT INTO Company (company_name, company_email) VALUES (?, ?)";
            $stmt_company = mysqli_prepare($conn, $sql_company);
            mysqli_stmt_bind_param($stmt_company, 'ss', $company_name, $company_email);
            if (!mysqli_stmt_execute($stmt_company)) {
                throw new Exception("Company insert failed: " . mysqli_stmt_error($stmt_company));
            }
            mysqli_commit($conn);
            $_SESSION['company_name'] = $company_name;
            $_SESSION['success'] = 'company_registration_successful';
            $_SESSION['user_id'] = $company_name;
            $_SESSION['user_role'] = $user_role;
    
            header("Location: ../company_job_fair.php");
            exit();
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = 'company_registration_failed';
            error_log("Registration Error: " . $e->getMessage());
            header("Location: ../companylogin.php");
            exit();
        }
    }
    
    // Job Fair Form
    
    elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['companyAddress'])) {
        // Check for company name in session - try both possible session variables
        $company_name = $_SESSION['user_id'] ?? $_SESSION['company_name'] ?? '';
        if (empty($company_name)) {
            $_SESSION['error'] = 'session_company_name_missing';
            header("Location: ../job_fair_company_form.php");
            exit();
        }
        // Collect and validate form data
        $companyName = mysqli_real_escape_string($conn, $_POST['companyName']);
        $companyAddress = mysqli_real_escape_string($conn, $_POST['companyAddress']);
        $CompanyWebsite = mysqli_real_escape_string($conn, $_POST['CompanyWebsite']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact']);
        $companyEmail = mysqli_real_escape_string($conn, $_POST['companyEmail']);
        $noOfInterviewers = isset($_POST['noOfInterviewers']) ? intval($_POST['noOfInterviewers']) : 0;
        $availablePositions = isset($_POST['availablePositions']) ? intval($_POST['availablePositions']) : 0;
        $time_slot = mysqli_real_escape_string($conn, $_POST['timeSlot']);
        $company_interest = $_POST['areas_of_interest'] ?? [];
        // Handle 'Other' interest
        if (in_array('Other', $company_interest) && !empty($_POST['areas_of_interest_other'])) {
            $other_index = array_search('Other', $company_interest);
            $company_interest[$other_index] = trim($_POST['areas_of_interest_other']);
        }
        // Handle logo upload
        $logo_path = '';
        $logo_uploaded = false;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = '../assets/job_fair_uploads/company_uploads/';    
               if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }     
                $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];
                if (!in_array($file_ext, $allowed_exts)) {
                    $_SESSION['error'] = 'logo_invalid_format';
                    header("Location: ../job_fair_company_form.php");
                    exit();
                }
                $file_name = $company_name .'.' . $file_ext;
                $target_path = $upload_dir . $file_name;
    
    
                 if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_path)) {
                    $logo_path = $target_path;
                    $logo_uploaded = true;
                } else {
                    $_SESSION['error'] = 'logo_upload_failed';
                    header("Location: ../job_fair_company_form.php");
                    exit();
                }
        }
        // Validate required fields
        if (empty($companyName) || empty($companyAddress) || empty($CompanyWebsite) || empty($contact) || empty($companyEmail) || $noOfInterviewers <= 0 || $availablePositions <= 0 || empty($time_slot)) {
            $_SESSION['error'] = 'company_invalid_form';
            header("Location: ../job_fair_company_form.php");
            exit();
        }
        mysqli_begin_transaction($conn);
        try {
            // Build update query
            $update_query = "UPDATE Company SET company_name = ?, company_email = ?, company_address = ?, website_url = ?, company_contact_number = ?, no_of_interviewers = ?, available_positions = ?, time_slot = ?";
            $params = [$companyName, $companyEmail, $companyAddress, $CompanyWebsite, $contact, $noOfInterviewers, $availablePositions, $time_slot];
            $types = "ssssssss";
            if ($logo_uploaded) {
                $update_query .= ", company_logo = ?";
                $params[] = $logo_path;
                $types .= "s";
            }
            $update_query .= " WHERE company_name = ?";
            $params[] = $company_name;
            $types .= "s";
            $stmt = mysqli_prepare($conn, $update_query);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
            }
            // Update company interests
            mysqli_query($conn, "DELETE FROM Company_Interest WHERE company_name = '$company_name'");
            $company_interest_str = implode(', ', $company_interest);
            $interest_stmt = mysqli_prepare($conn, "INSERT INTO Company_Interest (company_name, fields_of_interest, JFAY) VALUES (?, ?, NOW())");
            mysqli_stmt_bind_param( $interest_stmt, 'ss', $company_name, $company_interest_str);
            mysqli_stmt_execute($interest_stmt);
            mysqli_commit($conn);
            $_SESSION['success'] = 'company_info_saved';
            header("Location: ../company_job_fair.php?success=1");
            exit();
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = 'company_info_failed';
            error_log("Job Fair Form Error: " . $e->getMessage());
            header("Location: ../company_job_fair.php?error=1");
            exit();
        }
    }
    
    mysqli_close($conn);
    // If accessed directly, redirect to index
    header("Location: ../index.php");
    exit();
    ?>
