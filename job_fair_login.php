<?php
session_start();
require_once 'assets/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = mysqli_real_escape_string($conn, $_POST['login_id']);
    $password = mysqli_real_escape_string($conn, $_POST['login_password']);
    $form_type = strtolower($_POST['form_type']); // 'student' or 'company'

    // Function to redirect based on form type
    function redirectToLogin($type, $error) {
        $_SESSION['error'] = $error;
        $_SESSION['error_type'] = $type;
        if ($type === 'student') {
            header("Location: studentlogin.php");
        } else {
            header("Location: companylogin.php");
        }
        exit();
    }

    // Email domain validation (if function exists)
    if (function_exists('isEmailDomainValid') && !isEmailDomainValid($user_id)) {
        redirectToLogin($form_type, 'invalid_email_domain');
    }

    // Empty fields validation
    if (empty($user_id) || empty($password)) {
        redirectToLogin($form_type, 'empty_fields');
    }

    $hashed_password = sha1($password);

    // -------------------------------------------------------------
    // --------------------- STUDENT LOGIN -------------------------
    // -------------------------------------------------------------
    if ($form_type === 'student') {

        // Fetch student ARID by email (live table: Student)
        $sql_get_arid = "SELECT arid_no FROM Student WHERE student_email = '$user_id'";
        $result_arid = mysqli_query($conn, $sql_get_arid);

        if (!$result_arid || mysqli_num_rows($result_arid) != 1) {
            redirectToLogin('student', 'login failed! no user found');
        }

        $student = mysqli_fetch_assoc($result_arid);
        $arid_no = $student['arid_no'];

        // Validate user credentials
        $sql = "SELECT user_role FROM user WHERE user_id = '$arid_no' AND user_password = '$hashed_password'";
        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) != 1) {
            redirectToLogin('student', 'login failed ! invalid credentials');
        }

        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $arid_no;
        $_SESSION['user_role'] = $user['user_role'];
        $_SESSION['arid_no'] = $arid_no;

        // ---------- NEW: Admin role check ----------
        if ($user['user_role'] == 'Admin') {
            header("Location: admindashboard.php");
            exit();
        }

        // ---------- Volunteer role check ----------
        if ($user['user_role'] == 'volunteer') {
            header("Location: volunteer_dashboard.php");
            exit();
        }

        // Check profile completeness (for normal students)
        $profile_result = mysqli_query($conn, "SELECT * FROM Student WHERE arid_no='$arid_no'");
        $profile = $profile_result ? mysqli_fetch_assoc($profile_result) : null;

        $required_fields = [
            'full_name','father_name','degree_name', 'DOB',
            'phone_number','student_address','cgpa','student_category'
        ];

        $profile_complete = true;
        foreach ($required_fields as $field) {
            if (empty($profile[$field])) {
                $profile_complete = false;
                break;
            }
        }

        if ($profile_complete) {
            header("Location: student_job_fair.php");
        } else {
            header("Location: job_fair_student_form.php");
        }
        exit();
    }

    // -------------------------------------------------------------
    // --------------------- COMPANY LOGIN -------------------------
    // -------------------------------------------------------------
    elseif ($form_type === 'company') {

        // Fetch company by email (live table: Company)
        $sql_get_company = "SELECT company_name FROM Company WHERE company_email = '$user_id'";
        $result_company = mysqli_query($conn, $sql_get_company);

        if (!$result_company || mysqli_num_rows($result_company) != 1) {
            redirectToLogin('company', 'login failed! no Company found');
        }

        $company = mysqli_fetch_assoc($result_company);
        $company_name = $company['company_name'];

        // Validate company login
        $sql = "SELECT user_role FROM user WHERE user_id = '$company_name' AND user_password = '$hashed_password'";
        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) != 1) {
            redirectToLogin('company', 'login failed ! invalid credentials');
        }

        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $company_name;
        $_SESSION['user_role'] = $user['user_role'];
        $_SESSION['company_name'] = $company_name;

        // ---------- Admin check (just in case) ----------
        if ($user['user_role'] == 'Admin') {
            header("Location: admindashboard.php");
            exit();
        }

        header("Location: company_job_fair.php");
        exit();
    }

    // Unknown request
    else {
        redirectToLogin('company', 'login_failed');
    }

} else {
    header("Location: CSO.php");
}
?>