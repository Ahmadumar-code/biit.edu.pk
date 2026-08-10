<?php
session_start();
require_once 'connection.php';  // ensure $conn is defined

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$is_registration = isset($_POST['student-register-arid-no']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- STUDENT REGISTRATION ----------
    if ($is_registration) {
        $arid_no = mysqli_real_escape_string($conn, $_POST['student-register-arid-no']);
        $full_name = mysqli_real_escape_string($conn, $_POST['student-register-name']);
        $student_email = mysqli_real_escape_string($conn, $_POST['student-register-email']);
        $password = mysqli_real_escape_string($conn, $_POST['student-register-password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['student-register-confirm-password']);

        // Validation
        if (empty($arid_no) || empty($full_name) || empty($student_email) || empty($password) || empty($confirm_password)) {
            $_SESSION['error'] = 'All fields are required.';
            header("Location: ../CSO.php#job_fair-section");
            exit();
        }
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Passwords do not match.';
            header("Location: ../CSO.php#job_fair-section");
            exit();
        }
        // Check existing
        $check_user = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$arid_no'");
        $check_student = mysqli_query($conn, "SELECT * FROM Student WHERE arid_no='$arid_no' OR student_email='$student_email'");
        if (mysqli_num_rows($check_user) > 0 || mysqli_num_rows($check_student) > 0) {
            $_SESSION['error'] = 'Student already registered with this ARID No or email.';
            header("Location: ../CSO.php#job_fair-section");
            exit();
        }

    //     $hashed_password = sha1($password);

    //     mysqli_begin_transaction($conn);
    //     try {
    //         $sql_user = "INSERT INTO user (user_id, user_password, user_role) VALUES ('$arid_no', '$hashed_password', 'Student')";
    //         if (!mysqli_query($conn, $sql_user)) throw new Exception("User insert failed: " . mysqli_error($conn));
    //         $sql_student = "INSERT INTO Student (arid_no, full_name, student_email) VALUES ('$arid_no', '$full_name', '$student_email')";
    //         if (!mysqli_query($conn, $sql_student)) throw new Exception("Student insert failed: " . mysqli_error($conn));
    //         mysqli_commit($conn);
    //         $_SESSION['success'] = 'Registration successful! Please complete your profile.';
    //         $_SESSION['arid_no'] = $arid_no;
    //         header("Location: ../job_fair_main_page.php");
    //         exit();
    //     } catch (Exception $e) {
    //         mysqli_rollback($conn);
    //         $_SESSION['error'] = 'Registration failed: ' . $e->getMessage();
    //         header("Location: ../CSO.php#job_fair_login");
    //         exit();
    //     }
    // }


    $hashed_password = sha1($password);

mysqli_begin_transaction($conn);
try {
    $sql_user = "INSERT INTO user (user_id, user_password, user_role) VALUES ('$arid_no', '$hashed_password', 'Student')";
    if (!mysqli_query($conn, $sql_user)) throw new Exception("User insert failed: " . mysqli_error($conn));
    $sql_student = "INSERT INTO Student (arid_no, full_name, student_email) VALUES ('$arid_no', '$full_name', '$student_email')";
    if (!mysqli_query($conn, $sql_student)) throw new Exception("Student insert failed: " . mysqli_error($conn));
    mysqli_commit($conn);
    $_SESSION['success'] = 'Registration successful! Please login with your credentials.';
    $_SESSION['success_type'] = 'student';
    // Do NOT set $_SESSION['arid_no'] to auto-login
    header("Location: ../CSO.php#job_fair-section");
    exit();
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = 'Registration failed: ' . $e->getMessage();
    header("Location: ../CSO.php#job_fair_login");
    exit();
}
    }
    // ---------- STUDENT PROFILE UPDATE ----------
    else {
        $arid_no = $_SESSION['arid_no'] ?? '';
        if (empty($arid_no)) {
            $_SESSION['error'] = 'Session expired. Please login again.';
            header("Location: ../job_fair_student_form.php");
            exit();
        }

        // Collect and sanitize inputs
        $firstName = trim(mysqli_real_escape_string($conn, $_POST['firstName'] ?? ''));
        $lastName  = trim(mysqli_real_escape_string($conn, $_POST['lastName'] ?? ''));
        $full_name = $firstName . ' ' . $lastName;
        $fatherName = trim(mysqli_real_escape_string($conn, $_POST['fatherName'] ?? ''));
        $phone = trim(mysqli_real_escape_string($conn, $_POST['contact'] ?? ''));
        $degree_name = trim(mysqli_real_escape_string($conn, $_POST['degreeName'] ?? ''));
        $mailing_address = trim(mysqli_real_escape_string($conn, $_POST['mailingAddress'] ?? ''));
        $date_of_birth = trim(mysqli_real_escape_string($conn, $_POST['birthDate'] ?? ''));
        $cgpa = isset($_POST['cgpa']) && $_POST['cgpa'] !== '' ? floatval($_POST['cgpa']) : null;
        $student_category = trim(mysqli_real_escape_string($conn, $_POST['applicantType'] ?? ''));
        $semester = isset($_POST['semester']) && $_POST['semester'] !== '' ? intval($_POST['semester']) : null;
        $student_interest = $_POST['areas_of_interest'] ?? [];
        $student_interest_str = implode(', ', $student_interest);

        // ----- Basic validation -----
        $errors = [];
        if (empty($firstName)) $errors[] = "First Name is required.";
        if (empty($lastName)) $errors[] = "Last Name is required.";
        if (empty($fatherName)) $errors[] = "Father Name is required.";
        if (empty($phone)) $errors[] = "Contact Number is required.";
        if (empty($degree_name)) $errors[] = "Degree Name is required.";
        if (empty($mailing_address)) $errors[] = "Mailing Address is required.";
        if (empty($date_of_birth)) $errors[] = "Date of Birth is required.";
        if ($cgpa === null) $errors[] = "CGPA is required.";
        if (empty($student_category)) $errors[] = "Applicant Type is required.";
        if ($student_category === 'student' && $semester === null) $errors[] = "Semester is required for students.";

        if (!empty($errors)) {
            $_SESSION['error'] = implode(" ", $errors);
            header("Location: ../job_fair_student_form.php");
            exit();
        }

           // ----- Check existing CV -----
    $existing_cv = null;
    $check_existing = mysqli_query($conn, "SELECT CV FROM Student WHERE arid_no='$arid_no'");
    if ($check_existing && mysqli_num_rows($check_existing) > 0) {
        $row = mysqli_fetch_assoc($check_existing);
        $existing_cv = $row['CV'];
    }

        // ----- File Upload Handling -----
        $cv_path = null;
        $cv_uploaded = false;

        if (isset($_FILES['cv_image']) && $_FILES['cv_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['cv_image']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['error'] = 'File upload error: ' . $_FILES['cv_image']['error'];
                header("Location: ../job_fair_student_form.php");
                exit();
            }

            $upload_dir = __DIR__ . '/job_fair_uploads/';  // absolute path inside assets
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_ext = strtolower(pathinfo($_FILES['cv_image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($file_ext, $allowed_exts)) {
                $_SESSION['error'] = 'Invalid file format. Only JPG, PNG, PDF allowed.';
                header("Location: ../job_fair_student_form.php");
                exit();
            }

            // Max file size 5MB
            if ($_FILES['cv_image']['size'] > 5 * 1024 * 1024) {
                $_SESSION['error'] = 'File size exceeds 5MB limit.';
                header("Location: ../job_fair_student_form.php");
                exit();
            }

            $file_name = $arid_no . '_cv_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['cv_image']['tmp_name'], $target_path)) {
                // store relative path from root (for web access)
                $cv_path = 'assets/job_fair_uploads/' . $file_name;
                $cv_uploaded = true;
            } else {
                $_SESSION['error'] = 'Failed to upload file. Check directory permissions.';
                header("Location: ../job_fair_student_form.php");
                exit();
            }
        } else {
            // No new file uploaded, keep existing CV if any
             if (empty($existing_cv)) {
            $_SESSION['error'] = 'CV is required. Please upload your CV.';
            header("Location: ../job_fair_student_form.php");
            exit(); 
        }
        }   
        // ----- Update Student record -----
        // Ensure student exists
        $check = mysqli_query($conn, "SELECT arid_no FROM Student WHERE arid_no='$arid_no'");
        if (mysqli_num_rows($check) == 0) {
            $_SESSION['error'] = 'Student record not found.';
            header("Location: ../job_fair_student_form.php");
            exit();
        }

        // Build update query
        $update_query = "UPDATE Student SET 
            full_name = ?, father_name = ?, degree_name = ?, DOB = ?, 
            phone_number = ?, student_address = ?, cgpa = ?, semester = ?, 
            is_enrolled = 1, student_category = ?";
        $params = [$full_name, $fatherName, $degree_name, $date_of_birth, $phone, $mailing_address, $cgpa, $semester, $student_category];
        $types = "sssssssis";  // s=string, i=integer (for semester, cgpa is float but stored as string safely)

        if ($cv_uploaded) {
            $update_query .= ", CV = ?";
            $params[] = $cv_path;
            $types .= "s";
        }
        $update_query .= " WHERE arid_no = ?";
        $params[] = $arid_no;
        $types .= "s";

        $stmt = mysqli_prepare($conn, $update_query);
        if (!$stmt) {
            $_SESSION['error'] = 'Database prepare error: ' . mysqli_error($conn);
            header("Location: ../job_fair_student_form.php");
            exit();
        }

        mysqli_stmt_bind_param($stmt, $types, ...$params);

        if (mysqli_stmt_execute($stmt)) {
            // Update interests
            mysqli_query($conn, "DELETE FROM Students_Interest WHERE arid_no='$arid_no'");
            if (!empty($student_interest_str)) {
                $stmt_interest = mysqli_prepare($conn, "INSERT INTO Students_Interest (arid_no, fields_of_interest, JFAY) VALUES (?, ?, NOW())");
                if ($stmt_interest) {
                    mysqli_stmt_bind_param($stmt_interest, 'ss', $arid_no, $student_interest_str);
                    mysqli_stmt_execute($stmt_interest);
                    mysqli_stmt_close($stmt_interest);
                }
            }
            $_SESSION['success'] = 'Profile information saved successfully!';
            header("Location: ../student_job_fair.php?success=1");
            exit();
        } else {
            $_SESSION['error'] = 'Update failed: ' . mysqli_stmt_error($stmt);
            header("Location: ../job_fair_student_form.php");
            exit();
        }
    }
}

mysqli_close($conn);
?>