<?php
session_start();

// Check if company is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Company') {
    header("Location: CSO.php");
    exit();
}

$company_name = $_SESSION['user_id'];

// Check if company profile is complete
require_once 'assets/connection.php';

// First check if connection is successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
$isFormFilled = 0;
$company = null;
if ($company_name) {
    $company_name_escaped = mysqli_real_escape_string($conn, $company_name);
    $result_filled = mysqli_query($conn, "SELECT isFormFilled FROM Company WHERE company_name='$company_name_escaped' LIMIT 1");
    if ($result_filled && mysqli_num_rows($result_filled) > 0) {
        $row = mysqli_fetch_assoc($result_filled);
        $isFormFilled = $row['isFormFilled'];
        // Ensure it's treated as integer
        $isFormFilled = (int)$isFormFilled;
    }
    // Debug: Uncomment to see the value
    error_log("isFormFilled for company $company_name: $isFormFilled");

    $result = mysqli_query($conn, "SELECT * FROM Company WHERE company_name='$company_name_escaped'");

    if ($result && mysqli_num_rows($result) > 0) {
        $company = mysqli_fetch_assoc($result);

        // Check if essential fields are filled
        if (
            empty($company['company_email']) || empty($company['company_contact_number']) ||
            empty($company['company_address']) || empty($company['no_of_interviewers']) ||
            empty($company['time_slot']) || empty($company['available_positions'])
        ) {
            // Profile is incomplete, redirect to form
            header("Location: job_fair_company_form.php");
            exit();
        }
    } else {
        // Company not found in database, redirect to form
        header("Location: job_fair_company_form.php");
        exit();
    }
}

// If we reach here and company is still null, redirect to form
if (!$company) {
    header("Location: job_fair_company_form.php");
    exit();
}

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'submit_company_feedback') {
            // Debug: Check if this code is reached
            error_log("Company feedback submission started for: " . $company_name);

            // Check if company feedback has already been submitted
            $company_feedback_check = mysqli_prepare($conn, "SELECT COUNT(*) as feedback_count FROM Company_Jobfair_Feedback_Answers WHERE company_name = ?");
            mysqli_stmt_bind_param($company_feedback_check, "s", $company_name);
            mysqli_stmt_execute($company_feedback_check);
            $company_feedback_result = mysqli_stmt_get_result($company_feedback_check);
            $company_feedback_row = mysqli_fetch_assoc($company_feedback_result);
            $company_feedback_already_submitted = $company_feedback_row['feedback_count'] > 0;
            mysqli_stmt_close($company_feedback_check);

            if ($company_feedback_already_submitted) {
                error_log("Company feedback already submitted for: " . $company_name);
                echo "<script>alert('Company feedback has already been submitted.'); window.location.href = 'company_job_fair.php';</script>";
                exit();
            }

            // Process company feedback form
            $feedback_questions = [
                1 => [
                    'question' => 'How would you rate the overall organization of the job fair?',
                    'answer' => $_POST['overall_organization'] ?? ''
                ],
                2 => [
                    'question' => 'How satisfied were you with the venue layout?',
                    'answer' => $_POST['venue_layout'] ?? ''
                ],
                3 => [
                    'question' => 'How satisfied were you with the quality of candidates?',
                    'answer' => $_POST['quality_candidates'] ?? ''
                ],
                4 => [
                    'question' => 'How satisfied were you with the event timing?',
                    'answer' => $_POST['event_timing'] ?? ''
                ],
                5 => [
                    'question' => 'Would you participate in future events organized by our institute?',
                    'answer' => $_POST['future_participation'] ?? ''
                ],
                6 => [
                    'question' => 'Was the event organizer helpful and knowledgeable?',
                    'answer' => $_POST['organizer_helpful'] ?? ''
                ],
                7 => [
                    'question' => 'Did you receive enough information prior to the event?',
                    'answer' => $_POST['enough_info'] ?? ''
                ],
                8 => [
                    'question' => 'What did you like the most about the job fair?',
                    'answer' => $_POST['like_most'] ?? ''
                ],
                9 => [
                    'question' => 'Any other comments or suggestions?',
                    'answer' => $_POST['comments'] ?? ''
                ]
            ];

            foreach ($feedback_questions as $question_id => $data) {
                if (!empty($data['answer'])) {
                    // First, check if question exists, if not insert it
                    // $check_question = mysqli_prepare($conn, "SELECT question_id FROM Company_Jobfair_Feedback_Questions WHERE question_id = ?");
                    $check_question = mysqli_prepare($conn, "SELECT question_id FROM Company_Jobfair_Feedback_Questions WHERE question_id = ?");
                    mysqli_stmt_bind_param($check_question, "i", $question_id);
                    mysqli_stmt_execute($check_question);
                    $result = mysqli_stmt_get_result($check_question);

                    if (mysqli_num_rows($result) == 0) {
                        // Insert the question
                        // $insert_question = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Feedback_Questions (question_id, question_text) VALUES (?, ?)");
                        $insert_question = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Feedback_Questions (question_id, question_text) VALUES (?, ?)");
                        mysqli_stmt_bind_param($insert_question, "is", $question_id, $data['question']);
                        mysqli_stmt_execute($insert_question);
                        mysqli_stmt_close($insert_question);
                    }
                    mysqli_stmt_close($check_question);

                    // Insert the answer
                    // $stmt = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Feedback_Answers (question_id, company_name, answer_text) VALUES (?, ?, ?)");
                    $stmt = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Feedback_Answers (question_id, company_name, answer_text) VALUES (?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "iss", $question_id, $company_name, $data['answer']);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }

            // Update isFormFilled status to prevent form from showing again
            $update_stmt = mysqli_prepare($conn, "UPDATE Company SET isFormFilled = 1 WHERE company_name = ?");
            mysqli_stmt_bind_param($update_stmt, "s", $company_name);
            if (mysqli_stmt_execute($update_stmt)) {
                mysqli_stmt_close($update_stmt);
                error_log("Successfully updated isFormFilled to 1 for company: " . $company_name);
            } else {
                // Log error if update fails
                error_log("Failed to update isFormFilled for company: " . $company_name . " - " . mysqli_error($conn));
                mysqli_stmt_close($update_stmt);
            }

            // Feedback submitted successfully
            echo "<script>alert('Feedback submitted successfully!'); window.location.href = 'company_job_fair.php';</script>";
            exit();
        } elseif ($_POST['action'] === 'submit_student_feedback') {
            // Process student evaluation form
            $student_arid = $_POST['student_arid'] ?? '';

            // Check if feedback has already been submitted for this student
            $feedback_check = mysqli_prepare($conn, "SELECT COUNT(*) as feedback_count FROM Company_Jobfair_Candidate_Answers WHERE arid_no = ?");
            mysqli_stmt_bind_param($feedback_check, "s", $student_arid);
            mysqli_stmt_execute($feedback_check);
            $feedback_result = mysqli_stmt_get_result($feedback_check);
            $feedback_row = mysqli_fetch_assoc($feedback_result);
            $feedback_already_submitted = $feedback_row['feedback_count'] > 0;
            mysqli_stmt_close($feedback_check);

            if ($feedback_already_submitted) {
                echo "<script>alert('Feedback has already been submitted for this student.'); window.location.href = 'company_job_fair.php';</script>";
                exit();
            }

            $candidate_questions = [
                1 => [
                    'question' => 'How assured and self-reliant did the student appear? (Confidence)',
                    'answer' => $_POST['confidence'] ?? ''
                ],
                2 => [
                    'question' => 'Understanding of core concepts related to their field (Technical Knowledge)',
                    'answer' => $_POST['technical_knowledge'] ?? ''
                ],
                3 => [
                    'question' => 'Professionalism, positivity, and eagerness to learn (Attitude)',
                    'answer' => $_POST['attitude'] ?? ''
                ],
                4 => [
                    'question' => 'Clarity, articulation, and listening abilities (Communication Skills)',
                    'answer' => $_POST['communication_skills'] ?? ''
                ],
                5 => [
                    'question' => 'Can they clearly explain ideas or technical concepts? (Explanation Ability)',
                    'answer' => $_POST['explanation_ability'] ?? ''
                ],
                6 => [
                    'question' => 'How quickly and comfortably the student adjusted to new topics or formats (Adaptability)',
                    'answer' => $_POST['adaptability'] ?? ''
                ],
                7 => [
                    'question' => 'Any other comments or suggestions about the candidate?',
                    'answer' => $_POST['candidate_comments'] ?? ''
                ]
            ];

            foreach ($candidate_questions as $question_id => $data) {
                // Handle comments field (question 7) differently - can be empty
                if (!empty($data['answer']) || $question_id == 7) {
                    // First, check if question exists, if not insert it
                    $check_question = mysqli_prepare($conn, "SELECT question_id FROM Company_Jobfair_Candidate_Questions WHERE question_id = ?");
                    mysqli_stmt_bind_param($check_question, "i", $question_id);
                    mysqli_stmt_execute($check_question);
                    $result = mysqli_stmt_get_result($check_question);

                    if (mysqli_num_rows($result) == 0) {
                        // Insert the question
                        $insert_question = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Candidate_Questions (question_id, question_text) VALUES (?, ?)");
                        mysqli_stmt_bind_param($insert_question, "is", $question_id, $data['question']);
                        mysqli_stmt_execute($insert_question);
                        mysqli_stmt_close($insert_question);
                    }
                    mysqli_stmt_close($check_question);

                    // Insert the answer (empty string is allowed for comments)
                    $stmt = mysqli_prepare($conn, "INSERT INTO Company_Jobfair_Candidate_Answers (question_id, arid_no, answer_text) VALUES (?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "iss", $question_id, $student_arid, $data['answer']);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }

            // Record that interview was conducted
            $interview_stmt = mysqli_prepare($conn, "INSERT INTO Interview_Tracking (company_name, arid_no, interview_status) VALUES (?, ?, 'Conducted') ON DUPLICATE KEY UPDATE interview_date = CURRENT_TIMESTAMP, interview_status = 'Conducted'");
            mysqli_stmt_bind_param($interview_stmt, "ss", $company_name, $student_arid);
            mysqli_stmt_execute($interview_stmt);
            mysqli_stmt_close($interview_stmt);

            echo "<script>alert('Student evaluation submitted successfully!'); window.location.href = 'company_job_fair.php';</script>";
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Barani Institute of Information Technology</title>
    <link rel=icon href="assets/img/about/BIIT_logo.png" sizes="30x30" type="image/png">
    <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style1.css">
    <style>
        body {
            background-color: white !important;
            min-height: 100vh;
            color: #333;
        }

        .section-title {
            font-size: 2rem;
            color: #0c7347;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }

        .company-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #0c7347;
            padding: 20px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s, transform 0.3s;
        }

        .company-card:hover {
            box-shadow: 0 8px 30px rgba(12, 115, 71, 0.15);
            transform: translateY(-4px);
        }

        .company-header {
            background: none;
            color: #0c7347;
            padding: 0;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .company-industry {
            font-size: 1rem;
            opacity: 0.9;
        }

        .company-content {
            padding: 15px;
        }

        .positions-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 18px;
        }

        .positions-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            color: #0c7347;
            text-align:left;
        }

        .positions-list li:last-child {
            border-bottom: none;
        }

        .booth-info {
            background: #0c7347;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 600;
            color: #fff;
            display: inline-block;
        }

        .quick-actions .btn {
            margin: 10px 10px 10px 0;
        }

        .dashboard-content {
            margin-top: 40px;
        }

        .event-card {}

        @media (max-width: 768px) {
            .company-content {
                padding: 16px;
            }
        }

        .fixed-navbar,
        .new-navbar {
            background-color: white !important;
            border-bottom: 2px solid #0c7347;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .single-contact-list.contact-style {
            transition: box-shadow 0.3s, transform 0.3s;
        }

        .single-contact-list.contact-style:hover {
            box-shadow: 0 8px 30px rgba(12, 115, 71, 0.15);
            transform: translateY(-4px);
        }

        .location-icon {
            display: inline-block;
            width: 24px;
            height: 24px;
            background-image: url('assets/icons/Location%20(contact%20Us).svg');
            background-size: contain;
            background-repeat: no-repeat;
            margin-right: 8px;
            vertical-align: middle;
            filter: brightness(0) invert(1);
        }

        .booth-info .location-icon {
            margin-right: 2px;
        }

        .head {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 14px;
            border-bottom: 2px solid #0c7347;
            padding-bottom: 15px;
        }

        .card-body h4.mb-3 {
            margin-bottom: 8px !important;
        }

        /*For companies learn more button(on every company card) */
        .companies-section .btn-outline-base:hover {
            background: #0c7347 !important;
            color: #fff !important;
            border-color: #0c7347 !important;
        }

        /* Section bar (tab navigation) styles */
        .nav-tabs .nav-link {
            color: #111 !important;
            background: #fff !important;
        }

        .nav-tabs .nav-link.active {
            background: #0c7347 !important;
            color: #fff !important;
        }

        @media (max-width: 768px) {
            .company-header {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .booth-info {
                margin-top: 10px;
            }

            .nav-tabs .nav-item {
                width: 100%;
                text-align: center;
            }

            .nav-tabs .nav-link {
                width: 100%;
            }

            .contact-style .contact-icons i {
                font-size: 2.5rem !important;
            }

            .single-contact-list h5 {
                font-size: 1rem;
            }

            .single-contact-list p {
                font-size: 0.85rem;
            }

            .apply-now-btn {
                width: 100%;
                font-size: 16px;
            }

            .breadcrumb-inner h2 {
                font-size: 1.8rem;
            }

            .breadcrumb-inner .page-list li {
                font-size: 0.95rem;
            }

            .breadcrumb-inner .page-list li a {
                color: #0c7347;
            }

            .breadcrumb-inner .page-list li a:hover {
                text-decoration: underline;
            }

            .company-card {
                margin-bottom: 15px;
            }

            .company-name {
                font-size: 1.2rem;
            }

            /* Company Profile Card*/
            .company-name {
                font-size: 1.2rem;
            }

            /* Student Profile Card*/
            .student-profile-card {
                border-left: 5px solid #0c7347;
                border-radius: 12px;
                box-shadow: 0 4px 16px rgba(12, 115, 71, 0.08);
                background: #f5f6fa;
            }

            .profile-title {
                color: #0c7347;
                font-weight: 700;
                font-size: 1.5rem;
                margin-bottom: 18px;
                text-align: center !important;
                align-self: center !important;
                width: 100%;
            }

            .profile-info div {
                font-size: 1.08rem;
                padding: 6px 0;
            }

            .profile-info strong {
                color: #0c7347;
            }

            @media (max-width: 768px) {
                .student-profile-card {
                    padding: 10px;
                }

                .profile-title {
                    font-size: 1.2rem;
                }

                .profile-info div {
                    font-size: 1rem;
                }
            }
        }

        /* EDIT PROFILE BUTTON STYLES */
        .edit-profile-btn-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
            /* For space between buttons on desktop */
        }

        .btn-edit-profile {
            background-color: #0c7347;
            border-color: #0c7347;
            color: white;
            font-weight: 600;
            padding: 5px 80px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 8px rgba(12, 115, 71, 0.2);
        }

        .btn-edit-profile:hover {
            background-color: #0a5c3a;
            border-color: #0a5c3a;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(12, 115, 71, 0.3);
        }

        .btn-edit-profile i {
            margin-right: 8px;
        }

        .btn-edit-profile[href*='job_fair_uploads'],
        .btn-edit-profile.disabled {
            color: #fff !important;
        }

        .btn-edit-profile[href*='job_fair_uploads']:hover {
            color: #000 !important;
        }

        /* Responsive styles for Edit Profile button */
        @media (max-width: 768px) {
            .edit-profile-btn-container .btn-edit-profile {
                width: 100%;
                justify-content: center;
                font-size: 16px;
                padding-left: 0;
                padding-right: 0;
            }
        }

        /* --- Enhanced Tab Styling --- */
        .custom-tabs-container {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .nav-tabs {
            border-bottom: 2px solid #0c7347 !important;
            background: #f8f9fa;
            border-radius: 12px 12px 0 0;
            box-shadow: 0 2px 8px rgba(12, 115, 71, 0.07);
            padding: 0 10px;
            margin-bottom: 0 !important;
        }

        .nav-tabs .nav-item {
            margin-bottom: -2px;
        }

        .nav-tabs .nav-link {
            color: #0c7347 !important;
            background: #fff !important;
            border: 1px solid #e0e0e0 !important;
            border-bottom: none !important;
            border-radius: 12px 12px 0 0 !important;
            margin-right: 6px;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
            padding: 12px 28px;
        }

        .nav-tabs .nav-link.active {
            background: #0c7347 !important;
            color: #fff !important;
            border-color: #0c7347 #0c7347 #fff #0c7347 !important;
            box-shadow: 0 -2px 8px rgba(12, 115, 71, 0.08);
        }

        .tab-content {
            border: 2px solid #0c7347;
            border-top: none;
            border-radius: 0 0 12px 12px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(12, 115, 71, 0.08);
            padding: 32px 24px 24px 24px;
            margin-bottom: 40px;
        }

        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 10px 8px;
                font-size: 15px;
                border: none !important;
                border-radius: 0 !important;
                margin-right: 0;
            }

            .nav-tabs {
                border-bottom: none !important;
                background: transparent;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
            }

            .tab-content {
                padding: 18px 6px 12px 6px;
                border: none !important;
                border-radius: 0;
                box-shadow: none;
            }

            .head {
                border-bottom: none !important;
            }

            #back-to-students {
                position: static !important;
                right: auto !important;
                margin-top: 10px;
                display: block;
                text-align: center;
                width: 100%;
            }

            .d-flex.justify-content-center.align-items-center.mb-3 {
                flex-direction: column !important;
                align-items: center !important;
            }
        }

        /* --- End Enhanced Tab Styling --- */
    </style>
</head>

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>
    <div style="padding-bottom:0px;" class="breadcrumb-area bg-cover contact-bg">
        <div class="container">
            <div class="breadcrumb-inner text-center contact-marg">
                <h2 class="page-title">Job Fair Dashboard</h2>
                <!--<ul class="page-list">-->
                <!--    <li><a href="index.php">Home</a></li>-->
                <!--    <li>Job Fair (Company)</li>-->
                <!--</ul>-->
            </div>
        </div>
    </div>

    <div class="container custom-tabs-container">
        <header class="mb-5">
        </header>

        <!-- Tabbed Navigation -->
        <ul class="nav nav-tabs mb-0" id="dashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">Profile</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="companies-tab" data-bs-toggle="tab" data-bs-target="#companies" type="button" role="tab" aria-controls="companies" aria-selected="false">Students</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button" role="tab" aria-controls="feedback" aria-selected="false">Company Feedback</button>
            </li>

        </ul>
        <div class="tab-content" id="dashboardTabsContent">
            <!-- Company Profile Tab -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="card mb-4 student-profile-card">
                    <div class="card-body">
                        <?php if ($company && !empty($company['company_name'])): ?>
                            <h4 class="mb-3 profile-title w-100 text-center">Company Profile</h4>
                            <div class="head"></div>
                            <div class="row profile-info">
                                <div class="col-12 col-md-6 mb-2"><strong>Company Name:</strong> <?php echo htmlspecialchars($company['company_name'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($company['company_email'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Contact Number:</strong> <?php echo htmlspecialchars($company['company_contact_number'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Website:</strong> <?php echo htmlspecialchars($company['website_url'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>No. of Interviewers:</strong> <?php echo htmlspecialchars($company['no_of_interviewers'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Time Slot:</strong> <?php echo htmlspecialchars($company['time_slot'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Available Positions:</strong> <?php echo htmlspecialchars($company['available_positions'] ?? ''); ?></div>
                                <div class="col-12 col-md-6 mb-2"><strong>Booth Location:</strong> <?php echo htmlspecialchars($company['booth-info'] ?? ''); ?></div>
                                <div class="col-12 col-md-12 mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($company['company_address'] ?? ''); ?></div>
                                
                            </div>
                            <div class="edit-profile-btn-container">
                                <a href="job_fair_company_form.php" class="btn btn-edit-profile">Edit Profile</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">Company profile not found. Please complete your profile in the Career Fair Portal.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Participating Companies Tab -->
            <div class="tab-pane fade" id="companies" role="tabpanel" aria-labelledby="companies-tab">
                <div class="card mb-4 student-profile-card">
                    <div class="card-body">
                        <h4 class="mb-3 profile-title w-100 text-center">Interested Students</h4>
                        <div class="head"></div>
                        <?php
                        // Fetch company interests to match with students
                        $company_interests = [];
                        $result = mysqli_query($conn, "SELECT fields_of_interest FROM Company_Interest WHERE company_name='$company_name' ORDER BY JFAY DESC LIMIT 1");
                        if ($result && mysqli_num_rows($result) > 0) {
                            $row = mysqli_fetch_assoc($result);
                            $company_interests = array_map('trim', explode(',', $row['fields_of_interest']));
                        }

                        $students = [];
                        if (!empty($company_interests)) {
                            // Build a WHERE clause to match any of the company's interests
                            $like_clauses = [];
                            foreach ($company_interests as $interest) {
                                $safe_interest = mysqli_real_escape_string($conn, $interest);
                                $like_clauses[] = "si.fields_of_interest LIKE '%$safe_interest%'";
                            }
                            $where = implode(' OR ', $like_clauses);
                            $sql = "SELECT s.*, si.fields_of_interest FROM Student s INNER JOIN Students_Interest si ON s.arid_no = si.arid_no WHERE $where ORDER BY s.cgpa DESC";
                            $student_result = mysqli_query($conn, $sql);
                            if ($student_result) {
                                while ($student = mysqli_fetch_assoc($student_result)) {
                                    $students[] = $student;
                                }
                            }
                        }
                        ?>
                        <div class="row students-grid">
                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $student):
                                    // Check if interview has been conducted for this student by this company
                                    $interview_check = mysqli_prepare($conn, "SELECT interview_status FROM Interview_Tracking WHERE company_name = ? AND arid_no = ?");
                                    mysqli_stmt_bind_param($interview_check, "ss", $company_name, $student['arid_no']);
                                    mysqli_stmt_execute($interview_check);
                                    $interview_result = mysqli_stmt_get_result($interview_check);
                                    $interview_conducted = mysqli_num_rows($interview_result) > 0;
                                    if ($interview_conducted) {
                                        $interview_row = mysqli_fetch_assoc($interview_result);
                                        $interview_status = $interview_row['interview_status'];
                                    }
                                    mysqli_stmt_close($interview_check);

                                    // Check if feedback has already been submitted for this student by this company
                                    $feedback_check = mysqli_prepare($conn, "SELECT COUNT(*) as feedback_count FROM Company_Jobfair_Candidate_Answers WHERE arid_no = ?");
                                    mysqli_stmt_bind_param($feedback_check, "s", $student['arid_no']);
                                    mysqli_stmt_execute($feedback_check);
                                    $feedback_result = mysqli_stmt_get_result($feedback_check);
                                    $feedback_row = mysqli_fetch_assoc($feedback_result);
                                    $feedback_submitted = $feedback_row['feedback_count'] > 0;
                                    mysqli_stmt_close($feedback_check);
                                ?>
                                    <div class="col-12 col-sm-6 col-lg-4 mb-4">
                                        <div class="company-card h-100">
                                            <div class="company-header d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="company-name" style="font-size:1.8rem; font-weight:600; color:#0c7347;">
                                                        <?php echo htmlspecialchars($student['full_name'] ?? ''); ?>
                                                    </div>
                                                    <?php if ($interview_conducted || $feedback_submitted): ?>
                                                        <div class="interview-status" style="background-color: #0c7347; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; margin-top: 5px; display: inline-block;">
                                                            <?php echo $feedback_submitted ? 'Feedback Submitted' : 'Interview Conducted'; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="company-content">
                                                <h5 class="mb-3" style="color:#0c7347;"><i class="fas fa-user me-2"></i>Student Details</h5>
                                                <ul class="positions-list">
                                                    <li><i class="fas fa-graduation-cap me-2"></i>Degree: <?php echo htmlspecialchars($student['degree_name'] ?? ''); ?></li>
                                                    <!--<li><i class="fas fa-envelope me-2"></i>Email: <?php echo htmlspecialchars($student['student_email'] ?? ''); ?></li>-->
                                                    <!--<li><i class="fas fa-phone me-2"></i>Phone: <?php echo htmlspecialchars($student['phone_number'] ?? ''); ?></li>-->
                                                    <li><i class="fas fa-chart-line me-2"></i>CGPA: <?php echo htmlspecialchars($student['cgpa'] ?? ''); ?></li>
                                                    <?php
                                                        if (!empty(trim($student['fields_of_interest'] ?? '')) && !empty($company_interests)) {
                                                        
                                                            // Student interests array (trimmed)
                                                            $student_interests = array_map('trim', explode(',', $student['fields_of_interest']));
                                                        
                                                            // Company interests bhi trim kar do
                                                            $company_interests = array_map('trim', $company_interests);
                                                        
                                                            // Match interests
                                                            $matched_interests = array_intersect($student_interests, $company_interests);
                                                        
                                                            if (!empty($matched_interests)) {
                                                                echo '<li>
                                                                        <i class="fas fa-star me-2"></i>
                                                                        Interests: ' . htmlspecialchars(trim(implode(', ', $matched_interests))) . '
                                                                      </li>';
                                                            }
                                                        }
                                                    ?>
                                                </ul>
                                                <div class="mt-3">
                                                    <?php if (!$interview_conducted && !$feedback_submitted): ?>
                                                        <a href="#" class="btn btn-outline-base btn-sm float-end conduct-interview-btn"
                                                            data-student-name="<?php echo htmlspecialchars($student['full_name'] ?? ''); ?>"
                                                            data-student-arid="<?php echo htmlspecialchars($student['arid_no'] ?? ''); ?>"
                                                            data-student-degree="<?php echo htmlspecialchars($student['degree_name'] ?? ''); ?>"
                                                            data-student-email="<?php echo htmlspecialchars($student['student_email'] ?? ''); ?>"
                                                            data-student-cv="<?php echo htmlspecialchars($student['CV'] ?? ''); ?>">
                                                            Conduct Interview <i class="fas fa-arrow-right ms-1"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info">No matching students found for your company interests.</div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Student Feedback Form (Hidden by default) -->
                        <div id="student-feedback-form" style="display: none;">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <h4 class="profile-title mb-0 text-center w-100">Candidate Interview Evaluation Form</h4>
                                <span id="back-to-students" style="cursor:pointer; color:#0c7347; font-weight:600; position:absolute; right: 15px;">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Students
                                </span>
                            </div>
                            <div class="head"></div>

                            <form method="POST" action="#" class="mt-4">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold">Student Name:</label>
                                        <span id="feedback-student-name" class="ms-2"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold">ARID No:</label>
                                        <span id="feedback-student-arid" class="ms-2"></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold">Degree:</label>
                                        <span id="feedback-student-degree" class="ms-2"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold">Email:</label>
                                        <span id="feedback-student-email" class="ms-2"></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12 text-center">
                                        <button type="button" id="download-cv-btn" class="btn btn-outline-success btn-sm" style="display: none;">
                                            <i class="fas fa-download me-2"></i>Download CV
                                        </button>
                                    </div>
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label class="fw-bold">1.Confidence</label>
                                    <p>How assured and self-reliant did the student appear?</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confidence" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confidence" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confidence" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confidence" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="confidence" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">2.Technical knowledge</label>
                                    <p>Technical Knowledge Understanding of core concepts related to their field.</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="technical_knowledge" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="technical_knowledge" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="technical_knowledge" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="technical_knowledge" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="technical_knowledge" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <label class="fw-bold">3.Attitude</label>
                                    <p>Professionalism, positivity, and eagerness to learn.</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attitude" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attitude" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attitude" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attitude" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attitude" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">4.Communication Skills</label>
                                    <p>Clarity, articulation, and listening abilities.</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="communication_skills" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="communication_skills" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="communication_skills" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="communication_skills" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="communication_skills" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">5.Explanation Ability</label>
                                    <p>Can they clearly explain ideas or technical concepts?</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="explanation_ability" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="explanation_ability" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="explanation_ability" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="explanation_ability" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="explanation_ability" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">6.Adaptability</label>
                                    <p>How quickly and comfortably the student adjusted to new topics or formats.</p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="adaptability" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="adaptability" value="Very Good">
                                        <label class="form-check-label">Very Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="adaptability" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="adaptability" value="Fair">
                                        <label class="form-check-label">Fair</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="adaptability" value="Poor">
                                        <label class="form-check-label">Poor</label>
                                    </div>
                                </div>

                                <hr>
                                <div class="mb-3">
                                    <label class="fw-bold">7. Additional comments</label>
                                    <p>(Please write any specific observations, strengths, areas for improvement, or recommendations.)</p>
                                    <textarea class="form-control" name="candidate_comments" rows="3" maxlength="500" placeholder="Please share any additional observations or feedback about the candidate..."></textarea>
                                </div>

                                <div class="edit-profile-btn-container">
                                    <button type="submit" class="btn btn-success px-5">Submit Feedback</button>
                                </div>

                                <input type="hidden" name="student_arid" id="feedback-student-arid-input">
                                <input type="hidden" name="action" value="submit_student_feedback">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Company Feedback Tab -->
            <div class="tab-pane fade" id="feedback" role="tabpanel" aria-labelledby="feedback-tab">
                <div class="card mb-4 student-profile-card">
                    <?php
                    // Check if company feedback has already been submitted
                    $feedback_check = mysqli_prepare($conn, "SELECT COUNT(*) as feedback_count FROM Company_Jobfair_Feedback_Answers WHERE company_name = ?");
                    mysqli_stmt_bind_param($feedback_check, "s", $company_name);
                    mysqli_stmt_execute($feedback_check);
                    $feedback_result = mysqli_stmt_get_result($feedback_check);
                    $feedback_row = mysqli_fetch_assoc($feedback_result);
                    $feedback_submitted = $feedback_row['feedback_count'] > 0;
                    mysqli_stmt_close($feedback_check);

                    if (!$feedback_submitted) {
                    ?>
                        <div class="card-body">
                            <h4 class="mb-3 profile-title w-100 text-center">Company Feedback Form - BIIT Job Fair</h4>
                            <div class="head"></div>
                            <div class="row profile-info">
                                <div class="col-12">
                                    <p class="text-center mb-4" style="color: #666;">Dear Valued guest, your feedback is important to us.
                                        Please take a few moments to share your thoughts and comments about your recent experience with us. Your input helps us improve our contribution in the educational institutions of Pakistan.</p>
                                </div>
                            </div>
                            <!-- Feedback Form -->
                            <form method="POST" action="#" class="mt-4">
                                <div class="mb-3 d-flex align-items-center">
                                    <label class="fw-bold me-2 mb-0" style="min-width:130px;">Company Name:</label>
                                    <span><?php echo htmlspecialchars($company['company_name'] ?? ''); ?></span>
                                </div>
                                <div class="mb-3 d-flex align-items-center">
                                    <label class="fw-bold me-2 mb-0" style="min-width:130px;">Date of Event:</label>
                                    <span><?php echo date('jS F , Y'); ?></span>
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <label class="fw-bold">1. How would you rate the overall organization of the job fair?</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="overall_organization" value="Excellent" required>
                                        <label class="form-check-label">Excellent</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="overall_organization" value="Good">
                                        <label class="form-check-label">Good</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="overall_organization" value="Average">
                                        <label class="form-check-label">Average</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="overall_organization" value="Not Good">
                                        <label class="form-check-label">Not Good</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">2. How satisfied were you with the following?</label>
                                    <div class="ms-3">
                                        <div class="mb-2">
                                            <span class="fw-semibold">a. Venue Layout</span><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="venue_layout" value="Excellent" required>
                                                <label class="form-check-label">Excellent</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="venue_layout" value="Good">
                                                <label class="form-check-label">Good</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="venue_layout" value="Average">
                                                <label class="form-check-label">Average</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="venue_layout" value="Not Good">
                                                <label class="form-check-label">Not Good</label>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <span class="fw-semibold">b. Quality of Candidates</span><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="quality_candidates" value="Excellent" required>
                                                <label class="form-check-label">Excellent</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="quality_candidates" value="Good">
                                                <label class="form-check-label">Good</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="quality_candidates" value="Average">
                                                <label class="form-check-label">Average</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="quality_candidates" value="Not Good">
                                                <label class="form-check-label">Not Good</label>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <span class="fw-semibold">c. Event Timing</span><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_timing" value="Excellent" required>
                                                <label class="form-check-label">Excellent</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_timing" value="Good">
                                                <label class="form-check-label">Good</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_timing" value="Average">
                                                <label class="form-check-label">Average</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_timing" value="Not Good">
                                                <label class="form-check-label">Not Good</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">3. Would you participate in future events organized by our institute?</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="future_participation" value="Definitely" required>
                                        <label class="form-check-label">Definitely</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="future_participation" value="Probably">
                                        <label class="form-check-label">Probably</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="future_participation" value="Not Sure">
                                        <label class="form-check-label">Not Sure</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="future_participation" value="Probably Not">
                                        <label class="form-check-label">Probably Not</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="future_participation" value="Definitely Not">
                                        <label class="form-check-label">Definitely Not</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">4. Was the event Organizer's helpful and knowledgeable?</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="organizer_helpful" value="Yes" required>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="organizer_helpful" value="No">
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">5. Did you receive enough information prior to the event?</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="enough_info" value="Yes" required>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="enough_info" value="No">
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">6. What did you like the most about the job fair?</label>
                                    <input type="text" class="form-control" name="like_most" maxlength="255">
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <label class="fw-bold">7. Any other comments or suggestions?</label>
                                    <textarea class="form-control" name="comments" rows="3" maxlength="500"></textarea>
                                    <p style="text-align: right;"><strong>Thank you for your feedback!</strong></p>
                                </div>
                                <div class="edit-profile-btn-container">
                                    <button type="submit" class="btn btn-success px-5">Submit Feedback</button>
                                </div>

                                <input type="hidden" name="action" value="submit_company_feedback">
                            </form>
                            <!-- End Feedback Form -->
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="card-body">
                            <h4 class="mb-3 profile-title w-100 text-center">Company Feedback Form - BIIT Job Fair</h4>
                            <div class="head"></div>
                            <div class="row profile-info">
                                <div class="col-12">
                                    <p class="text-center mb-4" style="color: #666;">Form is submitted.</p>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }
        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            // Handle hash navigation to profile tab
            if (window.location.hash === '#profile-tab') {
                // Activate the profile tab
                $('#profile-tab').tab('show');
            }

            // Handle conduct interview button clicks
            $('.conduct-interview-btn').on('click', function(e) {
                e.preventDefault();

                // Get student data from button attributes
                const studentName = $(this).data('student-name');
                const studentArid = $(this).data('student-arid');
                const studentDegree = $(this).data('student-degree');
                const studentEmail = $(this).data('student-email');
                const studentCV = $(this).data('student-cv');

                // Populate feedback form with student data
                $('#feedback-student-name').text(studentName);
                $('#feedback-student-arid').text(studentArid);
                $('#feedback-student-degree').text(studentDegree);
                $('#feedback-student-email').text(studentEmail);
                $('#feedback-student-arid-input').val(studentArid);

                // Handle CV download button
                if (studentCV && studentCV.trim() !== '') {
                    $('#download-cv-btn').show().off('click').on('click', function() {
                        const cvPath = studentCV.startsWith('assets/') ? studentCV : 'assets/' + studentCV;
                        const link = document.createElement('a');
                        link.href = cvPath;
                        link.download = studentArid.replace(/\s+/g, '_') + '_CV.pdf';
                        link.target = '_blank';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    });
                } else {
                    $('#download-cv-btn').hide();
                }

                // Hide students grid, heading and head divider, then show feedback form
                $('.students-grid').hide();
                $('.profile-title:contains("Interested Students")').hide();
                $('.profile-title:contains("Interested Students")').next('.head').hide();
                $('#student-feedback-form').show();
            });

            // Handle back to students button
            $('#back-to-students').on('click', function() {
                // Clear form
                $('#student-feedback-form form')[0].reset();

                // Show students grid, heading and head divider, then hide feedback form
                $('#student-feedback-form').hide();
                $('.students-grid').show();
                $('.profile-title:contains("Interested Students")').show();
                $('.profile-title:contains("Interested Students")').next('.head').show();
            });
        });
    </script>
    <script src="assets/js/main.js"></script>
    <?php include 'footer.php'; ?>
</body>

</html>