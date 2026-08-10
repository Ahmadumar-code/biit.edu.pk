<?php
session_start();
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-left: 4px solid #0c7347;
            padding: 20px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .company-card:hover {
            box-shadow: 0 8px 30px rgba(12,115,71,0.15);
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
            padding: 24px;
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
        .event-card {
        }
        @media (max-width: 768px) {
            .company-content {
                padding: 16px;
            }
        }
        .fixed-navbar, .new-navbar {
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
            box-shadow: 0 8px 30px rgba(12,115,71,0.15);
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
                margin-bottom: 24px;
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
            /* Student Profile Card*/
            .student-profile-card {
                border-left: 5px solid #0c7347;
                border-radius: 12px;
                box-shadow: 0 4px 16px rgba(12,115,71,0.08);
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
            /* Move navbar logo image 50px to the right for this page only */
            .fixed-navbar .profile-logo {
                margin-left: 50px !important;
            }
        }
        
        /* EDIT PROFILE BUTTON STYLES */
        .edit-profile-btn-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px; /* For space between buttons on desktop */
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

        .btn-edit-profile[href*='job_fair_uploads'], .btn-edit-profile.disabled {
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
            box-shadow: 0 2px 8px rgba(12,115,71,0.07);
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
            box-shadow: 0 -2px 8px rgba(12,115,71,0.08);
        }
        .tab-content {
            border: 2px solid #0c7347;
            border-top: none;
            border-radius: 0 0 12px 12px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(12,115,71,0.08);
            padding: 32px 24px 24px 24px;
            margin-bottom: 40px;
        }
        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 10px 8px;
                font-size: 15px;
            }
            .tab-content {
                padding: 18px 6px 12px 6px;
            }
        }
        
        
        /* WhatsApp Floating Button */
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background-color: #25d366;
    color: white;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    z-index: 1000;
    transition: all 0.3s ease;
    text-decoration: none;
}

.whatsapp-float:hover {
    background-color: #20b859;
    transform: scale(1.1);
    color: white;
}

.whatsapp-float i {
    font-size: 32px;
}

/* Optional tooltip on hover (desktop) */
.whatsapp-float:hover::after {
    content: "Join WhatsApp Group";
    position: absolute;
    right: 70px;
    background: #333;
    color: #fff;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 14px;
    white-space: nowrap;
    font-family: sans-serif;
}

@media (max-width: 768px) {
    .whatsapp-float {
        width: 50px;
        height: 50px;
        bottom: 15px;
        right: 15px;
    }
    .whatsapp-float i {
        font-size: 26px;
    }
}
        /* --- End Enhanced Tab Styling --- */

        @media (max-width: 768px) {
            .nav-tabs .nav-link {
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
                border: none !important;
                border-radius: 0;
                box-shadow: none;
            }
            .head {
                border-bottom: none !important;
            }
            .back-to-students {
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
        
        /* Search Bar Styling */
        .search-container {
            position: relative;
        }
        #courseSearchInput {
            border-radius: 50px;
            padding-right: 40px;
        }
        #courseSearchInput:focus {
            border-color: #0c7347;
            box-shadow: none;
        }
        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #0c7347;
            cursor: pointer;
            font-size: 14px;
        }
        .search-icon:hover {
            color: #0a5f3a;
        }
        
        /* Back Button(interview Preparation courses) Centering */
        .back-to-bars {
            display: block;
            margin: 0 auto;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>
    <div class="breadcrumb-area bg-cover contact-bg">
        <div class="container">
            <div class="breadcrumb-inner text-center contact-marg">
                <h2 class="page-title">Job Fair Dashboard</h2>
                <ul class="page-list" style="list-style:none; padding:0; margin:0;">
                    <li>
                        <a href="logout.php"
                           style="
                                display:inline-block;
                                padding:10px 18px;
                                background-color:#e74c3c;
                                color:#fff;
                                text-decoration:none;
                                border-radius:6px;
                                font-weight:600;
                                font-family:Arial, sans-serif;
                                transition:0.3s;
                           "
                           onmouseover="this.style.backgroundColor='#c0392b'"
                           onmouseout="this.style.backgroundColor='#e74c3c'">
                            Logout
                        </a>
                    </li>
                </ul>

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
            <button class="nav-link" id="prep-tab" data-bs-toggle="tab" data-bs-target="#prep" type="button" role="tab" aria-controls="prep" aria-selected="false">Interview Preparation</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="companies-tab" data-bs-toggle="tab" data-bs-target="#companies" type="button" role="tab" aria-controls="companies" aria-selected="false">Participating Companies</button>
          </li>
        </ul>
        <div class="tab-content" id="dashboardTabsContent">
          <!-- Student Profile Tab -->
          <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <div class="card mb-4 student-profile-card">
              <div class="card-body">
                <?php
                require_once 'assets/connection.php';
                $arid_no = $_SESSION['arid_no'] ?? '';
                $student = null;
                if ($arid_no) {
                  $result = mysqli_query($conn, "SELECT * FROM Student WHERE arid_no='$arid_no'");
                  if ($result && mysqli_num_rows($result) > 0) {
                    $student = mysqli_fetch_assoc($result);
                  }
                }
                ?>
                <?php if ($student): ?>
                  <h4 class="mb-3 profile-title w-100 text-center">Student Profile</h4>
                   <div class="head"></div>
                  <div class="row profile-info">
                    <div class="col-12 col-md-6 mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($student['full_name'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($student['student_email'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Degree:</strong> <?php echo htmlspecialchars($student['degree_name'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Arid No:</strong> <?php echo htmlspecialchars($student['arid_no'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Father Name:</strong> <?php echo htmlspecialchars($student['father_name'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone_number'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>CGPA:</strong> <?php echo htmlspecialchars($student['cgpa'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Semester:</strong> <?php echo htmlspecialchars($student['semester'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Category:</strong> <?php echo htmlspecialchars($student['student_category'] ?? ''); ?></div>
                    <div class="col-12 col-md-6 mb-2"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($student['DOB'] ?? ''); ?></div>
                    <div class="col-12 col-md-12 mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($student['student_address'] ?? ''); ?></div>
                  </div>
                  
                  <!-- Edit Profile Button Container -->
                  <div class="edit-profile-btn-container">
                    <a href="job_fair_student_form.php" class="btn btn-edit-profile">Edit Profile</a>
                  </div>
                <?php else: ?>
                  <div class="alert alert-warning">Company profile not found. Please complete your profile in the Career Fair Portal.</div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <!-- Interview Preparation Tab -->
          <div class="tab-pane fade" id="prep" role="tabpanel" aria-labelledby="prep-tab">
            <div class="card mb-4">
                <div class="d-flex justify-content-between align-items-center p-4">
                  <h4 class="mb-0">Interview Preparation</h4>
                  
                  <!-- Search Bar -->
                  <div class="col-md-4 col-lg-3">
                    <div class="search-container">
                      <input type="text" id="courseSearchInput" class="form-control form-control-sm" placeholder="Search courses..." style="border-color: #0c7347;">
                      <i class="fas fa-search search-icon" id="searchIcon"></i>
                    </div>
                  </div>
                </div>
              <div class="card-body">
                
                
                <!-- All Interview Preparation bars and question containers START -->
                <div id="net-desktop-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">.Net (Desktop)</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing .Net (Desktop) interviews, including WinForms, WPF, and C# fundamentals.</p>
                    </div>
                  </div>
                </div>
                <div id="net-mvc-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">.Net (MVC)</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing .Net (MVC) interviews, including ASP.NET MVC, routing, controllers, and views.</p>
                    </div>
                  </div>
                </div>
                <div id="android-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Android</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Android interviews, including Java, Kotlin, and Android Studio.</p>
                    </div>
                  </div>
                </div>
                <div id="bootstrap-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Bootstrap</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Bootstrap interviews, including responsive design and components.</p>
                    </div>
                  </div>
                </div>
                <div id="network-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Computer Network</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Computer Network interviews, including OSI model, protocols, and networking basics.</p>
                    </div>
                  </div>
                </div>
                <div id="database-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Database</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Database interviews, including SQL, normalization, and transactions.</p>
                    </div>
                  </div>
                </div>
                <div id="ds-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Data Structure</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Data Structure interviews, including arrays, linked lists, trees, and algorithms.</p>
                    </div>
                  </div>
                </div>
                <div id="flutter-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Flutter</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Flutter interviews, including Dart, widgets, and cross-platform development.</p>
                    </div>
                  </div>
                </div>
                <div id="js-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Javascript</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Javascript interviews, including ES6, DOM, and frameworks.</p>
                    </div>
                  </div>
                </div>
                <div id="oop-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">OOP</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing OOP interviews, including classes, inheritance, and design patterns.</p>
                    </div>
                  </div>
                </div>
                <div id="php-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">PHP</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing PHP interviews, including syntax, functions, and web development.</p>
                    </div>
                  </div>
                </div>
                <div id="python-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Python (Flask)</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Python (Flask) interviews, including Flask, Python basics, and web APIs.</p>
                    </div>
                  </div>
                </div>
                <div id="react-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">React Native</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing React Native interviews, including React basics, mobile development, and components.</p>
                    </div>
                  </div>
                </div>
                <div id="web-bar" class="card mb-3 resource-bar" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
                  <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">WEB (HTML + CSS)</h5>
                      <p class="mb-2" style="color:#333;">Resources and tips for preparing Web (HTML + CSS) interviews, including HTML5, CSS3, and responsive design.</p>
                    </div>
                  </div>
                </div>
                <div id="net-desktop-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is .NET Framework?</h5>
                      <p class="mb-2" style="color:#333;">A software framework developed by Microsoft that provides a large class library and supports language interoperability.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Windows Forms application?</h5>
                      <p class="mb-2" style="color:#333;">It's a GUI-based application built using the Windows Forms library in .NET.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Windows Forms and WPF?</h5>
                      <p class="mb-2" style="color:#333;">Windows forms is older and simpler, WPF is newer and supports advanced graphics and data binding.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the Main() method in a .NET desktop application?</h5>
                      <p class="mb-2" style="color:#333;">Main() is the entry point of any .NET desktop application.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a control in Windows Forms?</h5>
                      <p class="mb-2" style="color:#333;">Controls are UI elements like buttons, text boxes, and labels.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is event-driven programming?</h5>
                      <p class="mb-2" style="color:#333;">A paradigm where the flow of the program is determined by user actions(events) like clicks or key presses.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle events in Windows Forms?</h5>
                      <p class="mb-2" style="color:#333;">By writing event handler methods and associating them with control events.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Show() and ShowDialog()?</h5>
                      <p class="mb-2" style="color:#333;">Show() opens a form non-modally; ShowDialog() opens a modal form that blocks other interactions.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a MessageBox in .NET?</h5>
                      <p class="mb-2" style="color:#333;">A pop-up dialog used to display messages or get user input.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of Dispose() method?</h5>
                      <p class="mb-2" style="color:#333;">It is used to release unmanaged resources used by the form or control.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you perform data validation in Windows Forms?</h5>
                      <p class="mb-2" style="color:#333;">By using control events like Validating and handling errors using ErrorProvider.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of TableLayout Panel?</h5>
                      <p class="mb-2" style="color:#333;">It arranges controls in a grid layout that adjusts with the resizing.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Dock and Anchor properties?</h5>
                      <p class="mb-2" style="color:#333;">Dock attaches a control to the side of a container, Anchor keeps its distance from specified edges.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are tooltips in Windows Forms?</h5>
                      <p class="mb-2" style="color:#333;">Tooltips display helpful text when the mouse hovers over a control.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you connect a database to a Windows Forms application?</h5>
                      <p class="mb-2" style="color:#333;">Using ADO.NET objects like SqlConnection, SqlCommand, and SqlDataAdapter.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ADO.NET?</h5>
                      <p class="mb-2" style="color:#333;">A set of classes in .NET for accessing and manipulating data from databases.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a DataBinding in Windows Forms?</h5>
                      <p class="mb-2" style="color:#333;">The process of connecting UI controls to data sources for the display and update.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the BindingSource component?</h5>
                      <p class="mb-2" style="color:#333;">A mediator between a data source and controls that simplifies data binding.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is user control in .NET?</h5>
                      <p class="mb-2" style="color:#333;">A custom control made by combining existing controls, reusable across forms.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create a custom event in C#?</h5>
                      <p class="mb-2" style="color:#333;">By declaring a delegate and using the event keyword.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is threading in .NET desktop applications?</h5>
                      <p class="mb-2" style="color:#333;">Using System.Threading to perform tasks in parallel without freezing UI.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a BackgroundWorker?</h5>
                      <p class="mb-2" style="color:#333;">A component that runs operations on a separate thread to keep the UI responsive.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of App.config?</h5>
                      <p class="mb-2" style="color:#333;">It stores application settings and configuration data in XML format.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you apply styles to Windows Forms controls?</h5>
                      <p class="mb-2" style="color:#333;">Using properties like Font, ForeColor, BackColor, or custom drawing.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the Timer control?</h5>
                      <p class="mb-2" style="color:#333;">It performs tasks at regular intervals defined by the interval property.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is exception handling in .NET?</h5>
                      <p class="mb-2" style="color:#333;">Trying code that might fail using try-catch blocks and handling errors gracefully.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is serialization in .NET?</h5>
                      <p class="mb-2" style="color:#333;">The process of converting an object into a format that can be stored or transported.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the OpenFileDialog control?</h5>
                      <p class="mb-2" style="color:#333;">It allows users to browse and select files from the file system.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is MVVM?</h5>
                      <p class="mb-2" style="color:#333;">A design pattern mainly used in WPF for separating logic (Model), UI (View), data binding (ViewModel).</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you deploy a Windows Forms application?</h5>
                      <p class="mb-2" style="color:#333;">Using ClickOnce, setup projects, or third-party installers to package and distribute the app.</p>  
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <div id="net-mvc-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ASP.NET MVC?</h5>
                      <p class="mb-2" style="color:#333;">ASP.NET MVC is a framework for building web applications using the Model-View-Controller design pattern.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the main components of MVC architecture?</h5>
                      <p class="mb-2" style="color:#333;">Model, View, and Controller.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of the Model in MVC?</h5>
                      <p class="mb-2" style="color:#333;">The Model represents the application's data and business logic.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of the View in MVC?</h5>
                      <p class="mb-2" style="color:#333;">It displays data and UI elements to the user.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of the Controller in MVC?</h5>
                      <p class="mb-2" style="color:#333;">It handles user input, interacts with the model, and returns a view.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you define a route in ASP.NET MVC?</h5>
                      <p class="mb-2" style="color:#333;">Using RouteConfig.cs in the App_Start folder to map URL patterns to controllers and actions.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the default route format in MVC?</h5>
                      <p class="mb-2" style="color:#333;">{controller}/{action}/{id}</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is TempData in MVC?</h5>
                      <p class="mb-2" style="color:#333;">TempData is used to pass data from one controller action to another, persisting only for a single request.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ViewBag in MVC?</h5>
                      <p class="mb-2" style="color:#333;">ViewBag is a dynamic object used to pass data from the controller to the view.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ViewData in MVC?</h5>
                      <p class="mb-2" style="color:#333;">ViewData is a dictionary object used to pass data from the controller to the view.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between ViewBag, ViewData, and TempData?</h5>
                      <p class="mb-2" style="color:#333;">ViewBag and ViewData are for current request only; TempData can persist through redirects.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you return a view from a controller action?</h5>
                      <p class="mb-2" style="color:#333;">Using the return View() method.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are Action Results in MVC?</h5>
                      <p class="mb-2" style="color:#333;">Action Results are the return types of controller actions, like ViewResult, JsonResult, RedirectResult, etc.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Partial View?</h5>
                      <p class="mb-2" style="color:#333;">A Partial View is a reusable view component used inside other views.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Html.BeginForm()?</h5>
                      <p class="mb-2" style="color:#333;">It creates an HTML form tag that posts to a controller action.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are HTML Helpers?</h5>
                      <p class="mb-2" style="color:#333;">Helpers are methods used to generate HTML elements like TextBox, DropDownList, etc., in Razor views.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you validate forms in ASP.NET MVC?</h5>
                      <p class="mb-2" style="color:#333;">Using Data Annotations and ModelState.IsValid in the controller.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Model Binding?</h5>
                      <p class="mb-2" style="color:#333;">Model Binding maps form inputs to model properties automatically.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you implement custom validation in MVC?</h5>
                      <p class="mb-2" style="color:#333;">By creating a custom validation attribute inheriting from ValidationAttribute.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between GET and POST methods?</h5>
                      <p class="mb-2" style="color:#333;">GET retrieves data; POST submits data to be processed.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the AntiForgeryToken in MVC?</h5>
                      <p class="mb-2" style="color:#333;">It prevents cross-site request forgery (CSRF) attacks by verifying form authenticity.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Layout View?</h5>
                      <p class="mb-2" style="color:#333;">A Layout View defines a common structure (like a master page) for other views to use.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of the Web.config file?</h5>
                      <p class="mb-2" style="color:#333;">It holds configuration settings like connection strings, app settings, and authentication info.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you use dependency injection in MVC?</h5>
                      <p class="mb-2" style="color:#333;">Using built-in DI container or third-party libraries like Unity or Autofac to inject dependencies into controllers.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Output Caching in MVC?</h5>
                      <p class="mb-2" style="color:#333;">It caches the output of a controller action to improve performance.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are Filters in MVC?</h5>
                      <p class="mb-2" style="color:#333;">Filters are attributes applied to controllers/actions to handle cross-cutting concerns like logging, authorization, and error handling.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Authorize and AllowAnonymous?</h5>
                      <p class="mb-2" style="color:#333;">Authorize restricts access to authenticated users; AllowAnonymous overrides it to permit access.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle errors in MVC?</h5>
                      <p class="mb-2" style="color:#333;">Using try-catch, HandleError attribute, or custom error pages in Web.config.</p>  
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you return JSON from a controller?</h5>
                      <p class="mb-2" style="color:#333;">By using return Json(object), useful for AJAX requests.</p>  
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                

                  <!-- Andriod Questions start -->
                <div id="android-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Android Studio?</h5>
                      <p class="mb-2" style="color:#333;">Android is an open-source mobile operating system developed by Google, based on the Linux kernel.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an Activity in Android?</h5>
                      <p class="mb-2" style="color:#333;">An Activity represents a single screen with a user interface.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the AndroidManifest.xml file?</h5>
                      <p class="mb-2" style="color:#333;">It contains essential information about the app, such as its components, permissions, and configurations.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between onCreate() and onStart()?</h5>
                      <p class="mb-2" style="color:#333;">onCreate() is called when the activity is first created; onStart() is called when the activity becomes visible.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between explicit and implicit intents?</h5>
                      <p class="mb-2" style="color:#333;">Explicit intents specify the target component; implicit intents declare a general action.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Service in Android?</h5>
                      <p class="mb-2" style="color:#333;">A Service performs background operations without a user interface.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the Android Activity Lifecycle?</h5>
                      <p class="mb-2" style="color:#333;">It describes the states an activity goes through, including onCreate, onStart, onResume, onPause, onStop, and onDestroy.</p>
                    </div>
                  </div> <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Fragment in Android?</h5>
                      <p class="mb-2" style="color:#333;">A Fragment represents a portion of UI in an Activity and can be reused in multiple activities.<p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a BroadcastReceiver in Android?</h5>
                      <p class="mb-2" style="color:#333;">A BroadcastReceiver listens for and responds to broadcast messages from the system or other apps.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a ContentProvider?</h5>
                      <p class="mb-2" style="color:#333;">It manages access to a structured set of data for sharing between applications.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ANR (Application Not Responding)?</h5>
                      <p class="mb-2" style="color:#333;">ANR occurs when the main thread of an app is blocked for too long.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of RecyclerView?</h5>
                      <p class="mb-2" style="color:#333;">RecyclerView is a more advanced and flexible version of ListView for displaying large data sets efficiently.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ViewModel in Android?</h5>
                      <p class="mb-2" style="color:#333;">ViewModel is a lifecycle-aware component used to store and manage UI-related data.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is LiveData?</h5>
                      <p class="mb-2" style="color:#333;">LiveData is a lifecycle-aware observable data holder class.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between dp, sp, and px?</h5>
                      <p class="mb-2" style="color:#333;">dp (density-independent pixels), sp (scale-independent pixels for text), and px (actual pixels).</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you store data in Android?</h5>
                      <p class="mb-2" style="color:#333;">Using SharedPreferences, SQLite databases, Room persistence library, or file storage.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Room in Android?</h5>
                      <p class="mb-2" style="color:#333;">Room is an abstraction layer over SQLite for database access with compile-time validation.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an AsyncTask?</h5>
                      <p class="mb-2" style="color:#333;">AsyncTask is used for performing background operations and updating the UI thread.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Handler and AsyncTask?</h5>
                      <p class="mb-2" style="color:#333;">Handler runs code on the message queue, while AsyncTask handles background tasks with pre/post methods.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of Gradle in Android?</h5>
                      <p class="mb-2" style="color:#333;">Gradle is a build system used for automating building, testing, and deployment of Android applications.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ProGuard in Android?</h5>
                      <p class="mb-2" style="color:#333;">ProGuard is a tool that shrinks, optimizes, and obfuscates code.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between compileSdkVersion and targetSdkVersion?</h5>
                      <p class="mb-2" style="color:#333;">compileSdkVersion is the API level used to compile the app; targetSdkVersion is the API the app is tested against.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an APK?</h5>
                      <p class="mb-2" style="color:#333;">APK (Android Package) is the file format used to distribute and install Android applications.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are permissions in Android?</h5>
                      <p class="mb-2" style="color:#333;">Permissions control access to restricted parts of the system or data.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle runtime permissions?</h5>
                      <p class="mb-2" style="color:#333;">By checking permission status and requesting missing permissions at runtime.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Jetpack?</h5>
                      <p class="mb-2" style="color:#333;">Android Jetpack is a suite of libraries that help developers follow best practices and reduce boilerplate code..</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is DataBinding in Android?</h5>
                      <p class="mb-2" style="color:#333;">DataBinding binds UI components to data sources in layouts, reducing the need for code.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Serializable and Parcelable?</h5>
                      <p class="mb-2" style="color:#333;">Parcelable is optimized for Android and is faster than Serializable..</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle screen orientation changes in Android?</h5>
                      <p class="mb-2" style="color:#333;">By saving instance state using onSaveInstanceState() and restoring it in onCreate().</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
               <!-- Android Questions END -->


                   <!-- Bootstrap Questions Start -->
                <div id="bootstrap-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Bootstrap is a free, open-source CSS framework for developing responsive and mobile-first websites.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the key features of Bootstrap? </h5>
                      <p class="mb-2" style="color:#333;">Responsive grid system, pre-styled components, JavaScript plugins, and customization options.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the latest version of Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">As of now, the latest stable version is Bootstrap 5.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the Bootstrap grid system?</h5>
                      <p class="mb-2" style="color:#333;">The grid system allows up to 12 columns across the page using rows and containers.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between container and container-fluid?</h5>
                      <p class="mb-2" style="color:#333;">container has a fixed width, container-fluid spans the entire width of the viewport.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are breakpoints in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Breakpoints are predefined screen widths where layout changes occur (xs, sm, md, lg, xl).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you include Bootstrap in a project?</h5>
                      <p class="mb-2" style="color:#333;">Bootstrap can be included via CDN or by downloading and linking the CSS and JS files locally.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are utility classes in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Utility classes are helper classes used for spacing, sizing, alignment, color, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Jumbotron?</h5>
                      <p class="mb-2" style="color:#333;">A Jumbotron was a large box for calling attention to content; deprecated in Bootstrap 5.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you create a button in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use the class `.btn` along with contextual classes like `.btn-primary`, `.btn-success`, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of `.card` class in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">`.card` is used to create flexible and extensible content containers.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you align text in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use classes like `.text-left`, `.text-center`, `.text-right`, or `.text-start`, `.text-end`.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create a navbar in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use the `.navbar` class with nested components like `.navbar-brand`, `.navbar-nav`.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of `.row` and `.col` in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">`.row` creates a horizontal group of columns, `.col` defines the column width.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are responsive classes in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Classes like `.d-none`, `.d-sm-block`, etc., to control display across screen sizes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create a dropdown in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use `.dropdown`, `.dropdown-toggle`, and `.dropdown-menu` classes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are modal dialogs in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Modals are dialog boxes/popups built with the `.modal` class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a tooltip in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">A tooltip is a small popup box that appears when the user hovers over an element.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you implement tabs in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use `.nav`, `.nav-tabs`, and `.tab-content` classes.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of `.form-control`?</h5>
                      <p class="mb-2" style="color:#333;">It styles input elements like textboxes, dropdowns, and textareas.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you make an image responsive in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Add the `.img-fluid` class to the `<img>` tag.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of flex utility classes?</h5>
                      <p class="mb-2" style="color:#333;">Flexbox utilities help control the layout direction, alignment, and spacing.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a carousel in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">A carousel is a slideshow component for cycling through elements like images.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between `btn-group` and `btn-toolbar`?</h5>
                      <p class="mb-2" style="color:#333;">`btn-group` groups buttons together, `btn-toolbar` allows combining multiple button groups.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create custom themes in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Override Bootstrap variables using SASS or write custom CSS.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are spacing utility classes?</h5>
                      <p class="mb-2" style="color:#333;">Classes like `.m-3`, `.p-2`, `.mt-1`, `.mb-0` control margin and padding.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you hide/show elements in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Use `.d-none`, `.d-block`, and responsive variants like `.d-md-none`.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are badges in Bootstrap?</h5>
                      <p class="mb-2" style="color:#333;">Badges are small count or labeling elements using the `.badge` class.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between `.visible` and `.invisible`?</h5>
                      <p class="mb-2" style="color:#333;">`.visible` makes an element visible, `.invisible` hides it but takes up space.</p>
                    </div>
                </div>
                 <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you enable tooltips and popovers in Bootstrap 5?</h5>
                      <p class="mb-2" style="color:#333;">Initialize with JavaScript using `new bootstrap.Tooltip(element)` or `data-bs-toggle`.</p>
                    </div>
                    </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- Bootstrap Questions End -->
 
                 <!--Computer Network  Questions Start -->
                <div id="network-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Computer Network?</h5>
                      <p class="mb-2" style="color:#333;">A computer network is a system that connects computers and other devices to share resources and information.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between LAN and WAN?</h5>
                      <p class="mb-2" style="color:#333;">LAN (Local Area Network) is a network within a small geographic area, while WAN (Wide Area Network) covers a large geographic area.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is TCP/IP?</h5>
                      <p class="mb-2" style="color:#333;">TCP/IP (Transmission Control Protocol/Internet Protocol) is the fundamental suite of protocols that enables communication over the internet.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an IP address?</h5>
                      <p class="mb-2" style="color:#333;">An IP address is a unique identifier assigned to each device on a network, allowing it to communicate with other devices.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between IPv4 and IPv6?</h5>
                      <p class="mb-2" style="color:#333;">IPv4 is a 32-bit address scheme, while IPv6 is a 128-bit address scheme, providing a larger address space.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a router?</h5>
                      <p class="mb-2" style="color:#333;">A router is a device that forwards data packets between computer networks, directing them based on their IP addresses.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a switch?</h5>
                      <p class="mb-2" style="color:#333;">A switch is a device that connects devices on a local network and uses MAC addresses to forward data to the correct destination.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a hub?</h5>
                      <p class="mb-2" style="color:#333;">A hub is a basic networking device that broadcasts data to all connected devices, regardless of the destination.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is DNS?</h5>
                      <p class="mb-2" style="color:#333;">DNS (Domain Name System) translates human-readable domain names into IP addresses, allowing browsers to load websites.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is DHCP?</h5>
                      <p class="mb-2" style="color:#333;">DHCP (Dynamic Host Configuration Protocol) automatically assigns IP addresses to devices on a network.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a firewall?</h5>
                      <p class="mb-2" style="color:#333;">A firewall is a security system that monitors and controls incoming and outgoing network traffic based on predetermined security rules.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is NAT?</h5>
                      <p class="mb-2" style="color:#333;">NAT (Network Address Translation) is a method used to map private IP addresses to a public IP address for internet access.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the OSI model?</h5>
                      <p class="mb-2" style="color:#333;">The OSI (Open Systems Interconnection) model is a conceptual framework that standardizes the functions of communication systems into seven layers.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the TCP three-way handshake?</h5>
                      <p class="mb-2" style="color:#333;">It is the process by which a TCP connection is established, involving SYN, SYN-ACK, and ACK messages between the client and server.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between TCP and UDP?</h5>
                      <p class="mb-2" style="color:#333;">TCP is a connection-oriented protocol that ensures reliable data delivery, while UDP is a connectionless protocol that offers faster transmission but without guarantee of delivery.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a MAC address?</h5>
                      <p class="mb-2" style="color:#333;">A MAC (Media Access Control) address is a unique identifier assigned to network interfaces for communication on a physical network segment.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a subnet mask?</h5>
                      <p class="mb-2" style="color:#333;">A subnet mask is used in IP networks to divide the network and host portions of an IP address, helping route traffic properly.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a VPN?</h5>
                      <p class="mb-2" style="color:#333;">A VPN (Virtual Private Network) creates a secure connection over a less secure network, like the internet, to protect data.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is SSL/TLS?</h5>
                      <p class="mb-2" style="color:#333;">SSL (Secure Sockets Layer) and TLS (Transport Layer Security) are cryptographic protocols used to secure communications over a computer network.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is bandwidth?</h5>
                      <p class="mb-2" style="color:#333;">Bandwidth is the maximum rate at which data can be transferred over a network or internet connection.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is bandwidth?</h5>
                      <p class="mb-2" style="color:#333;">Bandwidth is the maximum rate at which data can be transferred over a network or internet connection.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is latency?</h5>
                      <p class="mb-2" style="color:#333;">Latency refers to the time delay between sending and receiving data over a network.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a proxy server?</h5>
                      <p class="mb-2" style="color:#333;">A proxy server acts as an intermediary between a client and server, often used for security or caching.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between a public and private IP address?</h5>
                      <p class="mb-2" style="color:#333;">Public IP addresses are globally unique and accessible from the internet, while private IP addresses are used within a local network and are not routable on the internet.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is ARP?</h5>
                      <p class="mb-2" style="color:#333;">ARP (Address Resolution Protocol) is used to map a 32-bit IP address to a MAC address on a local network.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a VLAN?</h5>
                      <p class="mb-2" style="color:#333;">A VLAN (Virtual Local Area Network) is a network within a network, used to segment traffic for improved performance and security.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a load balancer?</h5>
                      <p class="mb-2" style="color:#333;">A load balancer distributes incoming network traffic across multiple servers to ensure no single server becomes overloaded.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a network topology?</h5>
                      <p class="mb-2" style="color:#333;">Network topology refers to the physical or logical layout of the devices and connections in a network.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of an IP address range?</h5>
                      <p class="mb-2" style="color:#333;">An IP address range defines the range of IP addresses available for devices in a network or subnet.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is BGP?</h5>
                      <p class="mb-2" style="color:#333;">BGP (Border Gateway Protocol) is a routing protocol used to exchange routing information between different autonomous systems on the internet.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the function of the OSI Data Link layer?</h5>
                      <p class="mb-2" style="color:#333;">The Data Link layer is responsible for node-to-node data transfer and error detection and correction.</p>
                    </div>
                  </div>

                  <button class="btn btn-secondary back-to-bars mt-3">Back</button>
                </div>
                <!--Computer Network  Questions END -->

              <!-- Database Questions Start -->
                <div id="database-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Database?</h5>
                      <p class="mb-2" style="color:#333;">A database is an organized collection of data, generally stored and accessed electronically from a computer system.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is SQL?</h5>
                      <p class="mb-2" style="color:#333;">SQL (Structured Query Language) is a standard programming language for managing and manipulating databases.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is normalization?</h5>
                      <p class="mb-2" style="color:#333;">Normalization is the process of organizing data to reduce redundancy and improve data integrity.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a primary key?</h5>
                      <p class="mb-2" style="color:#333;">A primary key is a unique identifier for a record in a database table.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a foreign key?</h5>
                      <p class="mb-2" style="color:#333;">A foreign key is a column that creates a relationship between two tables.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a JOIN in SQL?</h5>
                      <p class="mb-2" style="color:#333;">A JOIN is a SQL operation that combines rows from two or more tables based on a related column.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a stored procedure?</h5>
                      <p class="mb-2" style="color:#333;">A stored procedure is a precompiled collection of one or more SQL statements stored in the database.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a trigger?</h5>
                      <p class="mb-2" style="color:#333;">A trigger is a set of instructions that automatically executes in response to certain events on a table or view.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is indexing?</h5>
                      <p class="mb-2" style="color:#333;">Indexing improves the speed of data retrieval operations on a database table.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are ACID properties?</h5>
                      <p class="mb-2" style="color:#333;">ACID stands for Atomicity, Consistency, Isolation, and Durability—properties that ensure reliable database transactions.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a view?</h5>
                      <p class="mb-2" style="color:#333;">A view is a virtual table based on the result-set of an SQL statement.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between DELETE and TRUNCATE?</h5>
                      <p class="mb-2" style="color:#333;">DELETE removes specific rows with a WHERE clause, while TRUNCATE removes all rows without logging individual deletions.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a composite key?</h5>
                      <p class="mb-2" style="color:#333;">A composite key is a combination of two or more columns used to uniquely identify a row in a table.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a schema in a database?</h5>
                      <p class="mb-2" style="color:#333;">A schema is the logical structure that defines the organization of data in a database.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the types of relationships in databases?</h5>
                      <p class="mb-2" style="color:#333;">One-to-One, One-to-Many, and Many-to-Many.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is denormalization?</h5>
                      <p class="mb-2" style="color:#333;">Denormalization is the process of combining tables to improve read performance.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a transaction?</h5>
                      <p class="mb-2" style="color:#333;">A transaction is a unit of work performed within a database management system against a database.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between clustered and non-clustered indexes?</h5>
                      <p class="mb-2" style="color:#333;">Clustered index sorts and stores data rows in the table, while non-clustered indexes have a separate structure from the data rows.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a subquery?</h5>
                      <p class="mb-2" style="color:#333;">A subquery is a query within another SQL query used to return data that will be used in the main query.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is data integrity?</h5>
                      <p class="mb-2" style="color:#333;">Data integrity ensures data is accurate, consistent, and reliable over its lifecycle.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are constraints in SQL?</h5>
                      <p class="mb-2" style="color:#333;">Constraints are rules enforced on data columns to ensure data integrity.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of GROUP BY in SQL?</h5>
                      <p class="mb-2" style="color:#333;">GROUP BY groups rows that have the same values into summary rows.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between HAVING and WHERE clause?</h5>
                      <p class="mb-2" style="color:#333;">WHERE filters rows before grouping, while HAVING filters groups after the GROUP BY clause.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is SQL injection?</h5>
                      <p class="mb-2" style="color:#333;">SQL injection is a code injection technique used to attack data-driven applications by inserting malicious SQL statements.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                  <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are aggregate functions in SQL?</h5>
                      <p class="mb-2" style="color:#333;">Functions like COUNT, SUM, AVG, MAX, and MIN that perform calculations on a set of values.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between SQL and NoSQL?</h5>
                      <p class="mb-2" style="color:#333;">SQL databases are relational, use structured query language, and have predefined schemas. NoSQL databases are non-relational, have dynamic schemas.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a cursor in SQL?</h5>
                      <p class="mb-2" style="color:#333;">A cursor is a database object used to retrieve, manipulate and navigate through a result set row by row.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a data warehouse?</h5>
                      <p class="mb-2" style="color:#333;">A data warehouse is a centralized repository used to store integrated data from multiple sources for analysis and reporting.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are OLTP and OLAP?</h5>
                      <p class="mb-2" style="color:#333;">OLTP (Online Transaction Processing) manages transactional data, while OLAP (Online Analytical Processing) handles analytical queries.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a data sharding?</h5>
                      <p class="mb-2" style="color:#333;">Sharding is a database architecture pattern where data is horizontally partitioned across multiple databases or servers.</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- Database Questions END -->

                  <!--Data Struture Questions Start -->
                <div id="ds-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a data structure?</h5>
                      <p class="mb-2" style="color:#333;">A data structure is a way of organizing and storing data efficiently for access and modification.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between an array and a linked list?</h5>
                      <p class="mb-2" style="color:#333;">An array has a fixed size and elements are stored contiguously, while a linked list has a dynamic size and elements are stored in nodes with pointers.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a stack?</h5>
                      <p class="mb-2" style="color:#333;">A stack is a linear data structure that follows the Last In, First Out (LIFO) principle.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a queue?</h5>
                      <p class="mb-2" style="color:#333;">A queue is a linear data structure that follows the First In, First Out (FIFO) principle.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a circular queue?</h5>
                      <p class="mb-2" style="color:#333;">A circular queue is a type of queue where the last element is connected to the first element to make a circular structure.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a priority queue?</h5>
                      <p class="mb-2" style="color:#333;">A priority queue is a special type of queue where each element is assigned a priority, and elements are dequeued in priority order.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a linked list?</h5>
                      <p class="mb-2" style="color:#333;">A linked list is a linear data structure where elements (nodes) are connected through pointers, with each node containing data and a reference to the next node.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a doubly linked list?</h5>
                      <p class="mb-2" style="color:#333;">A doubly linked list is a type of linked list where each node contains a reference to both the next and the previous node.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a binary tree?</h5>
                      <p class="mb-2" style="color:#333;">A binary tree is a hierarchical data structure where each node has at most two children, referred to as the left and right children.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a binary search tree?</h5>
                      <p class="mb-2" style="color:#333;">A binary search tree (BST) is a binary tree in which the left child node has a value less than the parent node, and the right child node has a value greater than the parent node.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a heap?</h5>
                      <p class="mb-2" style="color:#333;">A heap is a binary tree-based data structure that satisfies the heap property, either max-heap or min-heap. In a max-heap, the value of each node is greater than its children.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a graph?</h5>
                      <p class="mb-2" style="color:#333;">A graph is a non-linear data structure consisting of vertices (nodes) and edges (connections between nodes).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between a directed and undirected graph?</h5>
                      <p class="mb-2" style="color:#333;">In a directed graph, edges have a direction, while in an undirected graph, edges have no direction.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a hash table?</h5>
                      <p class="mb-2" style="color:#333;">A hash table is a data structure that stores key-value pairs and uses a hash function to compute an index for storing and retrieving values.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a collision in a hash table?</h5>
                      <p class="mb-2" style="color:#333;">A collision occurs when two keys hash to the same index in a hash table.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of a hash function?</h5>
                      <p class="mb-2" style="color:#333;">A hash function maps input data of arbitrary size to a fixed-size value, used to quickly locate data in a hash table.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a trie?</h5>
                      <p class="mb-2" style="color:#333;">A trie is a tree-like data structure used for efficient storage and retrieval of strings, particularly useful in prefix-based searches.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a bloom filter?</h5>
                      <p class="mb-2" style="color:#333;">A bloom filter is a probabilistic data structure used for set membership testing, allowing for fast membership tests with a small risk of false positives.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an AVL tree?</h5>
                      <p class="mb-2" style="color:#333;">An AVL tree is a self-balancing binary search tree where the difference in heights of left and right subtrees cannot be more than one.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a red-black tree?</h5>
                      <p class="mb-2" style="color:#333;">A red-black tree is a self-balancing binary search tree with an additional property where each node is either red or black, ensuring balanced height.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is dynamic programming?</h5>
                      <p class="mb-2" style="color:#333;">Dynamic programming is a method for solving problems by breaking them down into simpler subproblems and solving each subproblem only once, storing the results for future use.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a greedy algorithm?</h5>
                      <p class="mb-2" style="color:#333;">A greedy algorithm is an approach for solving problems by selecting the best option at each step without considering future consequences.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between a depth-first search and a breadth-first search?</h5>
                      <p class="mb-2" style="color:#333;">Depth-first search (DFS) explores as far down a branch as possible before backtracking, while breadth-first search (BFS) explores all neighbors at the present depth level before moving on to the next level.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a binary search algorithm?</h5>
                      <p class="mb-2" style="color:#333;">A binary search algorithm finds the position of a target value by repeatedly dividing the search interval in half, requiring the list to be sorted.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a merge sort?</h5>
                      <p class="mb-2" style="color:#333;">Merge sort is a divide-and-conquer algorithm that divides the array into two halves, recursively sorts them, and then merges the sorted halves.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a data structure?</h5>
                      <p class="mb-2" style="color:#333;">A data structure is a way of organizing and storing data efficiently for access and modification.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is quicksort?</h5>
                      <p class="mb-2" style="color:#333;">Quicksort is a divide-and-conquer algorithm that selects a pivot element, partitions the array around the pivot, and recursively sorts the subarrays.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a selection sort?</h5>
                      <p class="mb-2" style="color:#333;">Selection sort is a simple comparison-based algorithm that repeatedly selects the smallest (or largest) element from the unsorted portion of the array and swaps it with the leftmost unsorted element.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is bubble sort?</h5>
                      <p class="mb-2" style="color:#333;">Bubble sort is a comparison-based algorithm that repeatedly swaps adjacent elements if they are in the wrong order, "bubbling" the largest (or smallest) element to the correct position in each pass.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an insertion sort?</h5>
                      <p class="mb-2" style="color:#333;">Insertion sort builds the final sorted array one element at a time by inserting each new element into its correct position among the already sorted elements.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a depth-first search (DFS) traversal?</h5>
                      <p class="mb-2" style="color:#333;">DFS is a traversal technique that starts from the root and explores as far down a branch as possible before backtracking.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a breadth-first search (BFS) traversal?</h5>
                      <p class="mb-2" style="color:#333;">BFS is a traversal technique that starts from the root and explores all neighboring nodes at the current depth level before moving on to nodes at the next depth level.</p>
                    </div>
                  </div>         
                  <button class="btn btn-secondary back-to-bars mt-3">Back</button>
                </div>
                <!--Data Struture Questions END -->
    
         <!-- Flutter Questions START -->
                <div id="flutter-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Flutter is an open-source UI toolkit by Google for building natively compiled applications for mobile, web, and desktop from a single codebase.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What language is used to write Flutter apps?</h5>
                      <p class="mb-2" style="color:#333;">Flutter apps are written in the Dart programming language.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Widget in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Widgets are the basic building blocks of a Flutter app's UI. Everything in Flutter is a widget.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between StatelessWidget and StatefulWidget?</h5>
                      <p class="mb-2" style="color:#333;">StatelessWidget does not store state; StatefulWidget can store and update state.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the pubspec.yaml file?</h5>
                      <p class="mb-2" style="color:#333;">Its a configuration file used to manage the apps assets and dependencies.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is hot reload in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Hot reload allows you to inject updated code into the running app without restarting it.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of setState()?</h5>
                      <p class="mb-2" style="color:#333;">setState() notifies the Flutter framework that the internal state has changed and updates the UI.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you navigate between screens in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Using Navigator.push() and Navigator.pop().</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Future in Dart?</h5>
                      <p class="mb-2" style="color:#333;">A Future represents a potential value or error that will be available at some time in the future.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is async and await in Dart?</h5>
                      <p class="mb-2" style="color:#333;">They are used to work with asynchronous code in a readable way.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between mainAxisAlignment and crossAxisAlignment?</h5>
                      <p class="mb-2" style="color:#333;">mainAxisAlignment aligns children along the main axis; crossAxisAlignment along the cross axis.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a ListView in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">A scrollable list of widgets arranged linearly.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are keys in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Keys are used to preserve state when widgets move in the widget tree.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Scaffold widget?</h5>
                      <p class="mb-2" style="color:#333;">A Scaffold provides the basic material design layout structure.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a BuildContext?</h5>
                      <p class="mb-2" style="color:#333;">BuildContext provides the location of a widget in the widget tree.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are mixins in Dart?</h5>
                      <p class="mb-2" style="color:#333;">Mixins are a way to reuse code in multiple class hierarchies.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is InheritedWidget?</h5>
                      <p class="mb-2" style="color:#333;">InheritedWidget is used to pass data down the widget tree efficiently.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle gestures in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Using widgets like GestureDetector or InkWell.</p>
                    </div>
                  </div>
                    <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a Stream in Dart?</h5>
                      <p class="mb-2" style="color:#333;">A Stream is a sequence of asynchronous data events.</p>
                    </div>
                  </div>
                     <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Column and Row in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Column arranges children vertically; Row arranges them horizontally.</p>
                    </div>
                  </div>
                     <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create custom widgets in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">By creating a new class that extends StatelessWidget or StatefulWidget.</p>
                    </div>
                  </div>
                     <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Flutter Engine?</h5>
                      <p class="mb-2" style="color:#333;">It’s the core of Flutter responsible for rendering, layout, and plugin communication.</p>
                    </div>
                  </div>
                     <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are constraints in Flutter layout?</h5>
                      <p class="mb-2" style="color:#333;">Constraints are rules passed from parent to child to control layout behavior.</p>
                    </div>
                  </div>
                     <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the MaterialApp widget?</h5>
                      <p class="mb-2" style="color:#333;">It sets up app-wide settings like themes, routes, and title.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of initState()?</h5>
                      <p class="mb-2" style="color:#333;">initState() is called when the stateful widget is inserted into the widget tree.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle state management in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">Using setState, Provider, Bloc, Riverpod, or other libraries.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between Provider and Bloc?</h5>
                      <p class="mb-2" style="color:#333;">Provider is simple and lightweight; Bloc uses streams and events for more scalable state management.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a theme in Flutter?</h5>
                      <p class="mb-2" style="color:#333;">A Theme defines the overall visual styling of an app.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of WidgetsBinding?</h5>
                      <p class="mb-2" style="color:#333;">It interacts with the Flutter engine and manages lifecycle events.</p>
                    </div>
                  </div>
                  <button class="btn btn-secondary back-to-bars mt-3">Back</button>
                </div>
                  <!-- Flutter Questions END -->

                  <!-- Javascript Questions START -->
                <div id="js-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">JavaScript is a lightweight, interpreted scripting language used to create dynamic content on websites.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the data types in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">Primitive types: string, number, boolean, null, undefined, symbol, bigint.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between == and === in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">== compares values with type coercion, === compares values without type coercion (strict equality).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a closure in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">A closure is a function that has access to its outer function’s scope even after the outer function has returned.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is hoisting in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">Hoisting is JavaScript’s default behavior of moving declarations to the top of their scope.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between var, let, and const?</h5>
                      <p class="mb-2" style="color:#333;">var has function scope, let and const have block scope. const cannot be reassigned.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an arrow function?</h5>
                      <p class="mb-2" style="color:#333;">An arrow function is a shorthand way to write functions and does not bind its own `this`.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of ‘this’ keyword in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">‘this’ refers to the object from which the function was called.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is event bubbling?</h5>
                      <p class="mb-2" style="color:#333;">Event bubbling is the process where an event starts at the most specific element and flows upward to the least specific one.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between null and undefined?</h5>
                      <p class="mb-2" style="color:#333;">null is an assigned value, undefined means a variable has been declared but not assigned.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a promise in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">A promise is an object representing the eventual completion or failure of an asynchronous operation.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are callbacks?</h5>
                      <p class="mb-2" style="color:#333;">A callback is a function passed as an argument to another function to be executed later.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is async/await in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">async/await allows writing asynchronous code in a synchronous manner using promises.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the DOM?</h5>
                      <p class="mb-2" style="color:#333;">The DOM (Document Object Model) is an interface for interacting with and manipulating HTML and XML documents.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is event delegation?</h5>
                      <p class="mb-2" style="color:#333;">Event delegation is a technique to handle events at a higher level in the DOM rather than on individual elements.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are template literals?</h5>
                      <p class="mb-2" style="color:#333;">Template literals are string literals allowing embedded expressions using backticks (`).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a higher-order function?</h5>
                      <p class="mb-2" style="color:#333;">A higher-order function is a function that takes another function as an argument or returns a function.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between map and forEach?</h5>
                      <p class="mb-2" style="color:#333;">map returns a new array, forEach does not return anything.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is destructuring?</h5>
                      <p class="mb-2" style="color:#333;">Destructuring is a way to unpack values from arrays or properties from objects into distinct variables.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the spread operator?</h5>
                      <p class="mb-2" style="color:#333;">The spread operator (...) expands an iterable into individual elements.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the rest parameter?</h5>
                      <p class="mb-2" style="color:#333;">The rest parameter (...) collects all remaining arguments into an array.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is NaN in JavaScript?h5>
                      <p class="mb-2" style="color:#333;">NaN stands for Not-a-Number, a value that results from an invalid or undefined mathematical operation.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                   <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How does the `typeof` operator work?</h5>
                      <p class="mb-2" style="color:#333;">`typeof` returns a string indicating the type of the unevaluated operand.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are JavaScript modules?</h5>
                      <p class="mb-2" style="color:#333;">Modules allow you to split code into separate files and import/export variables and functions.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between synchronous and asynchronous code?</h5>
                      <p class="mb-2" style="color:#333;">Synchronous code is executed sequentially, asynchronous code does not block the execution.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is JSON?</h5>
                      <p class="mb-2" style="color:#333;">JSON (JavaScript Object Notation) is a lightweight data format used for data exchange.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the falsy values in JavaScript?</h5>
                      <p class="mb-2" style="color:#333;">false, 0, "", null, undefined, and NaN.</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between function declaration and function expression?</h5>
                      <p class="mb-2" style="color:#333;">What is the difference between function declaration and function expression?</p>
                    </div>
                  </div>
                   <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is IIFE?</h5>
                      <p class="mb-2" style="color:#333;">IIFE (Immediately Invoked Function Expression) is a function that runs as soon as it is defined.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the `bind()` method?</h5>
                      <p class="mb-2" style="color:#333;">`bind()` creates a new function with a specified `this` value and optional arguments.</p>
                    </div>
                  </div>
                  <button class="btn btn-secondary back-to-bars mt-3">Back</button>
                </div>
                <!-- Javascript Questions END --> 

                 <!-- OOP Questions START-->
                <div id="oop-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is OOP?</h5>
                      <p class="mb-2" style="color:#333;">OOP (Object-Oriented Programming) is a programming paradigm based on the concept of "objects", which contain data and behavior.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the four main principles of OOP?</h5>
                      <p class="mb-2" style="color:#333;">Encapsulation, Abstraction, Inheritance, and Polymorphism.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a class?</h5>
                      <p class="mb-2" style="color:#333;">A class is a blueprint for creating objects, defining data and behavior.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an object?</h5>
                      <p class="mb-2" style="color:#333;">An object is an instance of a class with actual values.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is encapsulation?</h5>
                      <p class="mb-2" style="color:#333;">Encapsulation is the bundling of data and methods into a single unit, often a class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is abstraction?</h5>
                      <p class="mb-2" style="color:#333;">Abstraction hides complex implementation details and shows only the necessary features.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is inheritance?</h5>
                      <p class="mb-2" style="color:#333;">Inheritance allows a class to acquire properties and methods of another class..</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is polymorphism?</h5>
                      <p class="mb-2" style="color:#333;">Polymorphism allows one interface to be used for different data types or implementations.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is method overloading?</h5>
                      <p class="mb-2" style="color:#333;">Method overloading is defining multiple methods with the same name but different parameters.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is method overriding?</h5>
                      <p class="mb-2" style="color:#333;">Method overriding allows a subclass to provide a specific implementation of a method defined in a parent class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a constructor?</h5>
                      <p class="mb-2" style="color:#333;">A constructor is a special method used to initialize objects.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between a class and a structure?</h5>
                      <p class="mb-2" style="color:#333;">A class supports inheritance and reference-type behavior, whereas a structure is a value type and doesn’t support inheritance.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a destructor?</h5>
                      <p class="mb-2" style="color:#333;">A destructor is a method that is automatically invoked when an object is destroyed to release resources.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between interface and abstract class?</h5>
                      <p class="mb-2" style="color:#333;">An interface defines a contract with no implementation; an abstract class can provide partial implementation.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is multiple inheritance?</h5>
                      <p class="mb-2" style="color:#333;">When a class inherits from more than one class. Most OOP languages avoid it directly to reduce complexity.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is composition in OOP?</h5>
                      <p class="mb-2" style="color:#333;">Composition is a design principle where a class is composed of one or more objects from other classes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between "is-a" and "has-a" relationships?</h5>
                      <p class="mb-2" style="color:#333;">is-a refers to inheritance; "has-a" refers to composition.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is dynamic dispatch?</h5>
                      <p class="mb-2" style="color:#333;">It is the process of selecting which implementation of a polymorphic method to call at runtime.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of the 'this' keyword?/h5>
                      <p class="mb-2" style="color:#333;">'this' refers to the current instance of the class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is static in OOP?</h5>
                      <p class="mb-2" style="color:#333;">Static denotes that a member belongs to the class rather than any instance.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is access specifier?</h5>
                      <p class="mb-2" style="color:#333;">Access specifiers (public, private, protected) control the visibility of class members.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between public and private access modifiers?</h5>
                      <p class="mb-2" style="color:#333;">Public members are accessible from anywhere; private members are accessible only within the class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;" >What is protected access modifier?</h5>
                      <p class="mb-2" style="color:#333;">Protected members are accessible within the class and its derived classes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an abstract method?</h5>
                      <p class="mb-2" style="color:#333;">An abstract method has no body and must be implemented by derived classes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an interface?</h5>
                      <p class="mb-2" style="color:#333;">An interface is a contract that classes agree to implement.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of virtual keyword?</h5>
                      <p class="mb-2" style="color:#333;">It allows a method to be overridden in a derived class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is constructor overloading?</h5>
                      <p class="mb-2" style="color:#333;">Defining multiple constructors with different parameters in the same class.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is late binding?</h5>
                      <p class="mb-2" style="color:#333;">Method or function call is resolved at runtime rather than compile time.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an object reference?</h5>
                      <p class="mb-2" style="color:#333;">An object reference is a variable that points to the memory location of an object.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a namespace?</h5>
                      <p class="mb-2" style="color:#333;">A namespace is a container for classes and other types to avoid naming conflicts.</p>
                    </div>
                  </div>
                  <button class="btn btn-secondary back-to-bars mt-3">Back</button>
                </div>
                <!-- OOP Questions END-->
                 
                <!-- PHP Questions START-->
                <div id="php-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is PHP?</h5>
                      <p class="mb-2" style="color:#333;">PHP is a server-side scripting language designed for web development and also used as a general-purpose language.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What does PHP stand for?</h5>
                      <p class="mb-2" style="color:#333;">PHP stands for "PHP: Hypertext Preprocessor".</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Is PHP a strongly typed language?</h5>
                      <p class="mb-2" style="color:#333;">No, PHP is a loosely typed language.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you declare a variable in PHP?</h5>
                      <p class="mb-2" style="color:#333;">You can declare a variable in PHP by using the dollar sign ($) followed by the variable name.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between echo and print in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Both are used to output text, but echo is slightly faster and can output multiple values.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a session in PHP?</h5>
                      <p class="mb-2" style="color:#333;">A session is a way to store user data to be used across multiple pages.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you start a session in PHP?</h5>
                      <p class="mb-2" style="color:#333;">You can start a session in PHP by calling the session_start() function at the beginning of your script.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a cookie in PHP?</h5>
                      <p class="mb-2" style="color:#333;">A cookie is a small piece of data stored on the client's browser used to remember information across sessions.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you connect to a MySQL database in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using mysqli_connect() or PDO (PHP Data Objects).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between include and require in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Both include files, but require causes a fatal error if the file is not found, while include only gives a warning.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between GET and POST methods in PHP?</h5>
                      <p class="mb-2" style="color:#333;">GET appends data in the URL; POST sends data in the request body, making it more secure.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you retrieve data from a form using PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using $_GET or $_POST superglobals.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a superglobal in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Special built-in arrays like $_GET, $_POST, $_SESSION, $_SERVER, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the isset() function in PHP?</h5>
                      <p class="mb-2" style="color:#333;">It checks whether a variable is set and is not null.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between == and === in PHP?</h5>
                      <p class="mb-2" style="color:#333;">== checks value equality; === checks value and type equality.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the empty() function in PHP?</h5>
                      <p class="mb-2" style="color:#333;">It checks whether a variable is empty.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are traits in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Traits are a mechanism for code reuse in single inheritance languages like PHP.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you define a constant in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using define('NAME', value); or const keyword inside classes.</p>
                    </div>
                  </div>  
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is PDO in PHP?</h5>
                      <p class="mb-2" style="color:#333;">PDO (PHP Data Objects) is a database access layer providing a uniform method of access to multiple databases.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between unset() and unlink()?</h5>
                      <p class="mb-2" style="color:#333;">unset() deletes a variable; unlink() deletes a file.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle errors in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using error handling functions like try-catch blocks, or functions like set_error_handler().</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are magic methods in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Special methods like __construct(), __destruct(), __get(), __set(), __call() that provide object overloading.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the header() function in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Used to send raw HTTP headers to the client.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is an associative array in PHP?</h5>
                      <p class="mb-2" style="color:#333;">An array where keys are named (strings) instead of numerical indexes..</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you loop through an associative array?</h5>
                      <p class="mb-2" style="color:#333;">Using foreach($array as $key => $value).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the scope of variables in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Local, global, static, and function parameters.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the global keyword?</h5>
                      <p class="mb-2" style="color:#333;">Used to access global variables inside functions.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you prevent SQL injection in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using prepared statements with mysqli or PDO.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between die() and exit()?</h5>
                          <p class="mb-2" style="color:#333;">They are identical; both terminate the script.</p>
                        </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you redirect a page in PHP?</h5>
                      <p class="mb-2" style="color:#333;">Using header("Location: page.php"); followed by exit;.</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- PHP Questions END-->

                <!-- Python Questions START-->
                <div id="python-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Flask?</h5>
                      <p class="mb-2" style="color:#333;">Flask is a lightweight and flexible web framework for Python.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the main features of Flask?</h5>
                      <p class="mb-2" style="color:#333;">Microframework, built-in development server, debugger, RESTful request handling, Jinja2 templating.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Is Flask a full-stack framework?</h5>
                      <p class="mb-2" style="color:#333;">No, Flask is a microframework.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you install Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using pip: pip install Flask.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create a Flask application?</h5>
                      <p class="mb-2" style="color:#333;">By importing Flask and defining app = Flask(__name__) with a route.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a route in Flask?</h5>
                      <p class="mb-2" style="color:#333;">A route defines the URL pattern and its associated view function.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of @app.route()?</h5>
                      <p class="mb-2" style="color:#333;">It maps a URL to a function.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the default port for a Flask app?</h5>
                      <p class="mb-2" style="color:#333;">The default port is 5000.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you run a Flask app?</h5>
                      <p class="mb-2" style="color:#333;">Use flask run or python app.py if __name__ == '__main__'.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of debug mode in Flask?</h5>
                      <p class="mb-2" style="color:#333;">It enables the debugger and auto-reload on code changes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you pass data to templates in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using the render_template() function.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Jinja2 in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Jinja2 is a default templating engine used by Flask.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you access form data in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using request.form for POST and request.args for GET data.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you redirect in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using redirect() and url_for() functions.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle sessions in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using Flask's session object, which uses signed cookies.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of Flask-WTF?</h5>
                      <p class="mb-2" style="color:#333;">It is an extension for working with forms in Flask, including CSRF protection and validation.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Flask-SQLAlchemy?</h5>
                      <p class="mb-2" style="color:#333;">It is a Flask extension for integrating SQLAlchemy ORM with Flask apps.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you define a model in Flask-SQLAlchemy?</h5>
                      <p class="mb-2" style="color:#333;">By creating a class that inherits from db.Model.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of @app.before_request?</h5>
                      <p class="mb-2" style="color:#333;">It defines a function that runs before each request.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between GET and POST methods in Flask?</h5>
                      <p class="mb-2" style="color:#333;">GET is for retrieving data; POST is for submitting data.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of jsonify() in Flask?</h5>
                      <p class="mb-2" style="color:#333;">It converts Python dictionaries to JSON responses.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle 404 errors in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using error handlers with @app.errorhandler(404).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Flask-Login?</h5>
                      <p class="mb-2" style="color:#333;">An extension for managing user authentication sessions in Flask.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between render_template and redirect?</h5>
                      <p class="mb-2" style="color:#333;">render_template renders an HTML page; redirect redirects to a different route.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Can Flask be used for REST APIs?</h5>
                      <p class="mb-2" style="color:#333;">Yes, Flask is widely used for building RESTful APIs.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you return JSON from a Flask route?</h5>
                      <p class="mb-2" style="color:#333;">Use jsonify() or return a dict with content_type set to 'application/json'.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">can Flask be used for REST APIs?</h5>
                      <p class="mb-2" style="color:#333;">It builds a URL for the given function name, useful for redirects and links.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you enable Cross-Origin Resource Sharing (CORS) in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using the Flask-CORS extension.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you upload files in Flask?</h5>
                      <p class="mb-2" style="color:#333;">Using request.files and saving the file securely with secure_filename().</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- Python Questions END-->     

               <!-- React Native Questions START-->
                <div id="react-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is React Native?</h5>
                      <p class="mb-2" style="color:#333;">React Native is an open-source fra mework for building mobile apps using JavaScript and React.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How is React Native different from React?</h5>
                      <p class="mb-2" style="color:#333;">React is for web development; React Native is for building mobile apps.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What language does React Native use?</h5>
                      <p class="mb-2" style="color:#333;">It uses JavaScript and JSX (JavaScript XML).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the main components in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Components are the building blocks of a React Native application UI.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between state and props?</h5>
                      <p class="mb-2" style="color:#333;">Props are read-only inputs passed to components; state is mutable and managed within the component.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is JSX?</h5>
                      <p class="mb-2" style="color:#333;">JSX is a syntax extension that allows writing HTML-like code inside JavaScript.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the core components of React Native?</h5>
                      <p class="mb-2" style="color:#333;">Core components include View, Text, Image, ScrollView, TextInput, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of StyleSheet in React Native?</h5>
                      <p class="mb-2" style="color:#333;">StyleSheet is used to create and manage styles in a React Native app.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you navigate between screens in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Using libraries like React Navigation.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the Virtual DOM?</h5>
                      <p class="mb-2" style="color:#333;">The Virtual DOM is a lightweight copy of the actual DOM that React uses to optimize rendering by minimizing direct manipulations of the real DOM.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle user input in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Using controlled components like TextInput with onChangeText handlers.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the FlatList component?</h5>
                      <p class="mb-2" style="color:#333;">A performant interface for rendering scrollable lists of changing data.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between ScrollView and FlatList?</h5>
                      <p class="mb-2" style="color:#333;">ScrollView renders all items at once; FlatList renders items lazily for performance.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are hooks in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Hooks like useState and useEffect allow function components to have state and lifecycle features.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is useEffect used for?</h5>
                      <p class="mb-2" style="color:#333;">useEffect runs side effects such as fetching data or updating the DOM.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the useState hook?</h5>
                      <p class="mb-2" style="color:#333;">useState adds local state to functional components.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Redux and how is it used in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Redux is a state management library used to manage global application state.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is Expo in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Expo is a toolchain built around React Native to build native apps without writing native code.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you debug a React Native app?</h5>
                      <p class="mb-2" style="color:#333;">Using Chrome DevTools, React Native Debugger, or Flipper.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of the View component?</h5>
                      <p class="mb-2" style="color:#333;">View is a container that supports layout with Flexbox, style, and touch handling.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is hot reloading?</h5>
                      <p class="mb-2" style="color:#333;">Hot reloading updates the UI instantly without losing component state.</p>
                    </div>
                  </div>  
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the TouchableOpacity component?</h5>
                      <p class="mb-2" style="color:#333;">A wrapper for making views respond properly to touches with fade-in/out opacity.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you fetch data from an API in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Using fetch(), Axios, or other HTTP clients inside useEffect or componentDidMount.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you handle forms in React Native?</h5>
                      <p class="mb-2" style="color:#333;">By using controlled components and managing state with hooks.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is AsyncStorage?</h5>
                      <p class="mb-2" style="color:#333;">AsyncStorage is a local key-value storage system for persisting data on the device.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you optimize performance in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Use FlatList, avoid anonymous functions in render, use memoization, and limit re-renders.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between controlled and uncontrolled components?</h5>
                      <p class="mb-2" style="color:#333;">Controlled components are managed by state; uncontrolled components rely on refs.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Can you use CSS in React Native?</h5>
                      <p class="mb-2" style="color:#333;">No, styles are applied using JavaScript objects, not traditional CSS.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is useRef used for?</h5>
                      <p class="mb-2" style="color:#333;">useRef returns a mutable object to persist values across renders or access DOM nodes.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you create animations in React Native?</h5>
                      <p class="mb-2" style="color:#333;">Using the Animated API, LayoutAnimation, or third-party libraries like Reanimated.</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- React Native Questions END-->  
                <!-- Web Development Questions START-->
                <div id="web-questions" class="questions-container" style="display:none;">
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is HTML?</h5>
                      <p class="mb-2" style="color:#333;">HTML (HyperText Markup Language) is the standard language for creating web pages.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of the <!DOCTYPE> declaration?</h5>
                      <p class="mb-2" style="color:#333;">It defines the HTML version being used and helps the browser render the page correctly.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are semantic HTML elements?</h5>
                      <p class="mb-2" style="color:#333;">Elements that clearly describe their meaning in a human- and machine-readable way (e.g., article, footer, header).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between div and span?</h5>
                      <p class="mb-2" style="color:#333;">div is a block-level element; span is an inline element.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are attributes in HTML?</h5>
                      <p class="mb-2" style="color:#333;">Attributes provide additional information about HTML elements, like id, class, href, etc..</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the alt attribute in images?</h5>
                      <p class="mb-2" style="color:#333;">It provides alternative text for screen readers and displays if the image fails to load.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is CSS?</h5>
                      <p class="mb-2" style="color:#333;">CSS (Cascading Style Sheets) is used to style HTML elements.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between class and id in CSS?</h5>
                      <p class="mb-2" style="color:#333;">id is unique and used once per page; class can be used on multiple elements.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the different types of CSS?</h5>
                      <p class="mb-2" style="color:#333;">There are three types of CSS: inline, internal, and external.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the box model in CSS?</h5>
                      <p class="mb-2" style="color:#333;">It consists of content, padding, border, and margin.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between relative and absolute positioning in CSS?</h5>
                      <p class="mb-2" style="color:#333;">Relative positions the element relative to its normal position; absolute positions it relative to the nearest positioned ancestor.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is z index in CSS?</h5>
                      <p class="mb-2" style="color:#333;">It controls the stack order of elements.</p>
                    </div>
                </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between em and rem units in CSS?</h5>
                      <p class="mb-2" style="color:#333;">em is relative to the parent font size; rem is relative to the root font size.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are pseudo-classes in CSS?</h5>
                      <p class="mb-2" style="color:#333;">Special keywords that define the state of an element, like :hover, :focus, :nth-child().</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How do you make a website responsive?</h5>
                      <p class="mb-2" style="color:#333;">Using media queries, flexible grids, and relative units like %, em, rem.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between visibility: hidden and display: none?</h5>
                      <p class="mb-2" style="color:#333;">visibility: hidden hides the element but takes up space; display: none removes it from layout flow.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the role of meta tags in HTML?</h5>
                      <p class="mb-2" style="color:#333;">They provide metadata such as character set, viewport settings, SEO info, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you include external CSS in an HTML file?</h5>
                      <p class="mb-2" style="color:#333;">Using the link tag inside the head.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the purpose of the viewport meta tag?</h5>
                      <p class="mb-2" style="color:#333;">It controls how the page is displayed on mobile devices.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are flexbox and grid in CSS?<h5>
                      <p class="mb-2" style="color:#333;">They are layout systems used for aligning and distributing space among items in a container.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between inline and block elements?</h5>
                      <p class="mb-2" style="color:#333;">Inline elements do not start on a new line and only take up as much width as necessary; block elements take up full width.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is a favicon?</h5>
                      <p class="mb-2" style="color:#333;">A small icon displayed in the browser tab, specified using a <link> tag.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between max-width and min-width in CSS?</h5>
                      <p class="mb-2" style="color:#333;">max-width sets the maximum allowed width; min-width sets the minimum allowed width.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is specificity in CSS?</h5>
                      <p class="mb-2" style="color:#333;">It is the hierarchy that determines which style rule is applied when multiple rules match.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">How can you center an element horizontally in CSS?</h5>
                      <p class="mb-2" style="color:#333;">Using margin: auto or text-align: center (for inline elements).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the use of the form tag in HTML?</h5>
                      <p class="mb-2" style="color:#333;">It is used to create forms for user input.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are HTML5 new input types?</h5>
                      <p class="mb-2" style="color:#333;">date, email, url, number, range, color, etc.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is the difference between section and div</h5>
                      <p class="mb-2" style="color:#333;">section is a semantic element that represents a standalone section of content; div is a generic container.</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What are the types of lists in HTML?</h5>
                      <p class="mb-2" style="color:#333;">Ordered list (&lt;ol&gt;), unordered list (&lt;ul&gt;), and definition list (&lt;dl&gt;).</p>
                    </div>
                  </div>
                  <div class="card mb-3" style="border-left: 5px solid #0c7347; background: #f5f6fa;">
                    <div class="card-body">
                      <h5 class="mb-1" style="color:#0c7347; font-weight:600;">What is media query in CSS?</h5>
                      <p class="mb-2" style="color:#333;">A CSS technique used to apply styles based on device characteristics like width, height, or resolution.</p>
                    </div>
                  </div>
                  <button class="btn btn-success back-to-bars mt-3">Back</button>
                </div>
                <!-- Web Development Questions END-->
                <!-- All Interview Preparation bars and question containers END -->
              </div>
            </div>
          </div>
          <!-- Participating Companies Tab -->
          <div class="tab-pane fade" id="companies" role="tabpanel" aria-labelledby="companies-tab">
            <div class="card mb-4 student-profile-card">
              <div class="card-body">
                <h4 class="mb-3 profile-title w-100 text-center">Participating Companies</h4>
                <div class="head"></div>
                <?php
                  // Fetch student interests
                $student_interests = [];
                if ($arid_no) {
                    $result = mysqli_query($conn, "SELECT fields_of_interest FROM Students_Interest WHERE arid_no='$arid_no' ORDER BY JFAY DESC LIMIT 1");
                    if ($result && mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $student_interests = array_map('trim', explode(',', $row['fields_of_interest']));
                    }
                }
                $companies = [];
                if (!empty($student_interests)) {
                    // Build a WHERE clause to match any of the student's interests
                    $like_clauses = [];
                    foreach ($student_interests as $interest) {
                        $safe_interest = mysqli_real_escape_string($conn, $interest);
                        $like_clauses[] = "ci.fields_of_interest LIKE '%$safe_interest%'";
                    }
                    $where = implode(' OR ', $like_clauses);
                    $sql = "SELECT c.*, ci.fields_of_interest FROM Company c INNER JOIN Company_Interest ci ON c.company_name = ci.company_name WHERE $where";
                    $company_result = mysqli_query($conn, $sql);
                    if ($company_result) {
                        while ($company = mysqli_fetch_assoc($company_result)) {
                            $companies[] = $company;
                        }
                    }
                }
                ?>
                <div class="row companies-grid">
                    <?php if (!empty($companies)): ?>
                        <?php foreach ($companies as $company): ?>
                            <?php
                            // Check if interview has been conducted with this company
                            $interview_status = '';
                            if ($arid_no) {
                                $interview_check = mysqli_prepare($conn, "SELECT interview_status FROM Interview_Tracking WHERE company_name = ? AND arid_no = ?");
                                mysqli_stmt_bind_param($interview_check, "ss", $company['company_name'], $arid_no);
                                mysqli_stmt_execute($interview_check);
                                $interview_result = mysqli_stmt_get_result($interview_check);
                                if ($interview_result && mysqli_num_rows($interview_result) > 0) {
                                    $interview_row = mysqli_fetch_assoc($interview_result);
                                    $interview_status = $interview_row['interview_status'];
                                }
                                mysqli_stmt_close($interview_check);
                            }
                            ?>
                            <div class="col-12 col-sm-6 col-lg-4 mb-4">
                                <div class="company-card h-100">
                                    <div class="company-header d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="company-name" style="font-size:1.8rem; font-weight:600; color:#0c7347;">
                                                <?php echo htmlspecialchars($company['company_name']); ?>
                                                <?php if ($interview_status === 'Conducted'): ?>
                                                    <span class="badge bg-success ms-2" style="font-size: 0.7rem;">Interview Conducted</span>
                                                <?php endif; ?>
                                         </div>
                                        </div>
                                        <div class="booth-info ms-3"> 
                                            <?php echo htmlspecialchars(trim($company['booth-info'] ?? '')); ?>
                                        </div>

                                    </div>
                                    <div class="company-content">
                                        <h5 class="mb-3" style="color:#0c7347;"><i class="fas fa-briefcase me-2"></i>Information</h5>
                                        <ul class="positions-list">
                                            <?php if (!empty($company['available_positions'])): ?>
                                                <li><i class="fas fa-laptop-code me-2"></i>Available Positions: <?php echo htmlspecialchars($company['available_positions']); ?></li>
                                            <?php endif; ?>
                                            <?php if (!empty($company['time_slot'])): ?>
                                                <li>
                                                    <i class="fas fa-calendar me-2"></i>
                                                    Time Slot: <?php echo htmlspecialchars($company['time_slot']); ?>
                                                </li>
                                            <?php endif; ?>
                                            <!--<?php if (!empty($company['company_email'])): ?>-->
                                            <!--    <li>-->
                                            <!--        <i class="fas fa-envelope me-2"></i>-->
                                            <!--        Email: <?php echo htmlspecialchars($company['company_email']); ?>-->
                                            <!--    </li>-->
                                            <!--<?php endif; ?>-->
                                            <?php if (!empty(trim($company['company_address'] ?? ''))): ?>
                                                <li>
                                                    <i class="fas fa-map-marker-alt me-2"></i>
                                                    Address: <?php echo htmlspecialchars(trim($company['company_address'])); ?>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <!--<?php if (!empty(trim($company['company_contact_number'] ?? ''))): ?>-->
                                            <!--    <li>-->
                                                <!--    <i class="fas fa-phone-alt me-2"></i>-->
                                                <!--    Contact Number: <?php echo htmlspecialchars(trim($company['company_contact_number'])); ?>-->
                                                <!--</li>-->
                                            <!--<?php endif; ?>-->
                                            <?php
                                                if (!empty($company['fields_of_interest']) && !empty($student_interests)) {
                                                
                                                    // Convert company interests to array
                                                    $company_interests = array_map('trim', explode(',', $company['fields_of_interest']));
                                                
                                                    // Find matching interests
                                                    $matched_interests = array_intersect($company_interests, $student_interests);
                                                
                                                    if (!empty($matched_interests)) {
                                                        echo '<li><i class="fas fa-star me-2"></i>Matched Interests: '
                                                             . htmlspecialchars(implode(', ', $matched_interests))
                                                             . '</li>';
                                                    }
                                                }
                                                ?>

                                        </ul>
                                        <!--<div class="mt-3">-->
                                        <!--    <a href="#" class="btn btn-outline-base btn-sm float-end">Learn More <i class="fas fa-arrow-right ms-1"></i></a>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12"><div class="alert alert-info">No matching companies found for your interests.</div></div>
                    <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
    
    <!-- WhatsApp Floating Button -->
<a href="https://chat.whatsapp.com/IvgENmeMxIvJEZcXZHbV24" 
   class="whatsapp-float" 
   target="_blank" 
   rel="noopener noreferrer">
    <i class="fab fa-whatsapp"></i>
</a>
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
        });
    </script>
    <script src="assets/js/main.js"></script>
    <?php include 'footer.php'; ?>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        var resourceBars = document.querySelectorAll('.resource-bar');
        var questionsContainers = document.querySelectorAll('.questions-container');
        var barToQuestions = {
          'net-desktop-bar': 'net-desktop-questions',
          'net-mvc-bar': 'net-mvc-questions',
          'android-bar': 'android-questions',
          'bootstrap-bar': 'bootstrap-questions',
          'network-bar': 'network-questions',
          'database-bar': 'database-questions',
          'ds-bar': 'ds-questions',
          'flutter-bar': 'flutter-questions',
          'js-bar': 'js-questions',
          'oop-bar': 'oop-questions',
          'php-bar': 'php-questions',
          'python-bar': 'python-questions',
          'react-bar': 'react-questions',
          'web-bar': 'web-questions',
        };

        resourceBars.forEach(function(bar) {
          bar.addEventListener('click', function() {
            resourceBars.forEach(function(b) { b.style.display = 'none'; });
            questionsContainers.forEach(function(q) { q.style.display = 'none'; });
            var questionsId = barToQuestions[bar.id];
            if (questionsId) {
              document.getElementById(questionsId).style.display = 'block';
            }
          });
        });

        // Back button logic
        document.querySelectorAll('.back-to-bars').forEach(function(btn) {
          btn.addEventListener('click', function() {
            questionsContainers.forEach(function(q) { q.style.display = 'none'; });
            resourceBars.forEach(function(b) { b.style.display = ''; });
          });
        });

        // Search functionality
        var searchInput = document.getElementById('courseSearchInput');
        var searchIcon = document.getElementById('searchIcon');
        
        function performSearch() {
          var searchTerm = searchInput.value.toLowerCase().trim();
          var allBars = document.querySelectorAll('.resource-bar');
          
          if (searchTerm === '') {
            // Show all bars if search is empty
            allBars.forEach(function(bar) {
              bar.style.display = '';
            });
            return;
          }
          
          var found = false;
          allBars.forEach(function(bar) {
            var barText = bar.textContent.toLowerCase();
            if (barText.includes(searchTerm)) {
              bar.style.display = '';
              found = true;
            } else {
              bar.style.display = 'none';
            }
          });
          
          // If no results found, show a message
          if (!found) {
            allBars.forEach(function(bar) {
              bar.style.display = 'none';
            });
            // You could add a "no results" message here if needed
          }
        }
        
        searchIcon.addEventListener('click', performSearch);
        searchInput.addEventListener('keyup', function(e) {
          if (e.key === 'Enter') {
            performSearch();
          }
        });
        
        // Real-time search as user types
        searchInput.addEventListener('input', performSearch);
      });
    </script>
</body>
</html>
        
