<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Join BIIT Job Fair - Connect with leading employers and explore career opportunities." />
  <title>Job Fair - Barani Institute of Information Technology</title>
  <link rel=icon href="assets/img/about/BIIT_logo.png" sizes="30x30" type="image/png" />
  <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png" />
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css?v=1.0">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    .list-group-item.active {
      border-color: transparent;
    }

    @media screen and (max-width: 992px) {
      .col-md-3 {
        flex: 0 0 33%;
        max-width: 120px !important;
        width: 120px;
      }
    }

    @media screen and (max-width: 768px) {
      .col-md-3 {
        flex: 0 0 50%;
        max-width: 120px !important;
        width: 120px;
        margin: 0 auto;
      }
    }

    ul.custom-bullets {
      list-style-type: none;
      padding: 0;
    }

    ul.custom-bullets p {
      position: relative;
      padding-left: 20px;
      margin-bottom: 10px;
    }

    ul.custom-bullets p::before {
      content: "\2022";
      position: absolute;
      left: 0;
      color: #0C7347;
      font-size: 20px;
      line-height: 1;
    }

    @keyframes float {
      0% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }

      100% {
        transform: translateY(0);
      }
    }

    .whatsapp-icon {
      position: fixed;
      right: 20px;
      bottom: 20px;
      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      transition: transform 0.3s ease, background-color 0.3s ease;
      animation: float 3s ease-in-out infinite;
    }

    .whatsapp-icon img {
      width: 60px;
      height: auto;
      transition: transform 0.3s ease;
    }

    .whatsapp-icon:hover {
      transform: scale(1.2);
    }

    .whatsapp-icon:hover img {
      transform: scale(1.2);
    }

    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      color: black;
    }

    .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
    }

    .info-table ul {
      list-style: none;
      padding: 0;
      display: flex;
      flex-direction: column;
    }

    .info-table li {
      border-bottom: 2px solid #12722d !important;
      padding-bottom: 10px;
      padding-top: 10px;
      cursor: pointer;
      text-align: left;
      margin-bottom: 10px;
      border-bottom: 2px solid green;
      color: black;
    }

    .info-table li:hover {
      background-color: #f1f1f1;
    }

    .image-container img {
      width: 100%;
      height: auto;
    }

    .hidden {
      display: none;
    }

    h2 {
      text-align: center;
      color: green;
      margin-top: 5px;
    }

    p {
      color: black;
      margin-top: 5px;
      text-align: justify;
    }

    .fixed-navbar {
      border-bottom: 2px solid #0c7347;
      position: fixed;
      top: 0;
      left: 0;
      background-color: white;
      padding: 10px 20px;
      z-index: 1000;
    }

    .preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .preloader .loader {
      border: 6px solid #f3f3f3;
      border-top: 6px solid #009879;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    @media (max-width: 768px) {
      .img-container {
        flex-direction: column;
      }

      .img-item {
        margin-right: 0;
      }
    }

    @media (max-width: 480px) {
      .img-item {
        margin-bottom: 10px;
      }
    }

    /* Login/Registration Modal */
    .modal {
      position: fixed;
      z-index: 2000;
      left: 0;
      top: 0;
      width: 100vw;
      height: 100vh;
      overflow: auto;
      background: rgba(0, 0, 0, 0.4);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: #fff;
      padding: 30px 20px 20px 20px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      position: relative;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .close {
      position: absolute;
      right: 20px;
      top: 10px;
      font-size: 28px;
      color: #0c7347;
      cursor: pointer;
    }

    .modal-tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .tab-btn {
      background: none;
      border: none;
      font-size: 18px;
      font-weight: 600;
      color: #0c7347;
      padding: 10px 20px;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      transition: border 0.2s;
    }

    .tab-btn.active {
      border-bottom: 2px solid #0c7347;
    }

    .tab-content {
      margin-top: 10px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #0c7347;
    }

    .form-control {
      width: 100%;
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    .job-fair-button img {
      width: 24px;
      height: 24px;
      vertical-align: middle;
      margin-right: 8px;
      filter: brightness(0) invert(1);
    }

    .modal-icon {
      width: 32px;
      height: 32px;
      margin-right: 8px;
      vertical-align: middle;
      filter: invert(21%) sepia(99%) saturate(749%) hue-rotate(101deg) brightness(97%) contrast(101%);
    }

    /* Job Fair History bars styling */
    .resource-bar {
      transition: all 0.3s ease;
    }

    .resource-bar:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(12, 115, 71, 0.2);
    }

    .resource-bar:active {
      transform: translateY(1px);
    }

    /* Equal height cards */
    .row.justify-content-center {
      display: flex;
      align-items: stretch;
    }

    .row.justify-content-center .card {
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .row.justify-content-center .card-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .d-flex.gap-2 {
      gap: 10px;
    }

    @media (max-width: 768px) {
      .d-flex.gap-2 {
        flex-direction: column;
        gap: 10px;
      }
    }

    /* ========== Job Fair Detail Panel Styles ========== */
    .jf-detail-panel {
      display: none;
      margin-top: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      animation: slideDown 0.4s ease;
    }

    .jf-detail-panel.active {
      display: block;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-15px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .jf-detail-header {
      background: linear-gradient(135deg, #0c7347, #0a5c39);
      color: #fff;
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .jf-detail-header h4 {
      margin: 0;
      font-weight: 700;
      font-size: 20px;
    }

    .jf-detail-header .jf-close-btn {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      font-size: 18px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }

    .jf-detail-header .jf-close-btn:hover {
      background: rgba(255, 255, 255, 0.35);
    }

    .jf-detail-body {
      padding: 25px;
    }

    .jf-detail-date {
      display: inline-block;
      background: #e8f5e9;
      color: #0c7347;
      font-weight: 600;
      padding: 6px 16px;
      border-radius: 20px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .jf-detail-desc {
      color: #333;
      line-height: 1.8;
      margin-bottom: 25px;
      text-align: justify;
    }

    /* Key Statistics Grid */
    .jf-stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .jf-stat-card {
      background: linear-gradient(135deg, #f0faf4, #e8f5e9);
      border: 1px solid #c8e6c9;
      border-radius: 10px;
      padding: 18px 15px;
      text-align: center;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .jf-stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(12, 115, 71, 0.15);
    }

    .jf-stat-card .stat-number {
      font-size: 26px;
      font-weight: 800;
      color: #0c7347;
      display: block;
      margin-bottom: 4px;
    }

    .jf-stat-card .stat-label {
      font-size: 12px;
      color: #555;
      font-weight: 500;
    }

    /* Section titles inside detail */
    .jf-section-title {
      font-size: 18px;
      font-weight: 700;
      color: #0c7347;
      margin-bottom: 15px;
      padding-bottom: 8px;
      border-bottom: 2px solid #e8f5e9;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .jf-section-title .material-icons {
      font-size: 22px;
    }

    /* Participating Companies placeholder */
    .jf-companies-placeholder {
      background: #f9fafb;
      border: 2px dashed #c8e6c9;
      border-radius: 10px;
      padding: 30px;
      text-align: center;
      color: #777;
      margin-bottom: 30px;
    }

    .jf-companies-placeholder .material-icons {
      font-size: 40px;
      color: #a5d6a7;
      margin-bottom: 8px;
    }

    /* Event Highlights List */
    .jf-highlights-list {
      list-style: none;
      padding: 0;
      margin: 0 0 30px 0;
    }

    .jf-highlights-list li {
      position: relative;
      padding: 10px 10px 10px 38px;
      color: #333;
      font-size: 15px;
      border-bottom: 1px solid #f0f0f0;
      transition: background 0.2s;
    }

    .jf-highlights-list li:last-child {
      border-bottom: none;
    }

    .jf-highlights-list li:hover {
      background: #f8fdf9;
    }

    .jf-highlights-list li::before {
      content: "\2713";
      position: absolute;
      left: 8px;
      top: 10px;
      width: 22px;
      height: 22px;
      background: #0c7347;
      color: #fff;
      border-radius: 50%;
      font-size: 13px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    /* Gallery placeholder */
    .jf-gallery-placeholder {
      background: #f9fafb;
      border: 2px dashed #c8e6c9;
      border-radius: 10px;
      padding: 40px;
      text-align: center;
      color: #777;
    }

    .jf-gallery-placeholder .material-icons {
      font-size: 48px;
      color: #a5d6a7;
      margin-bottom: 8px;
    }

    @media (max-width: 576px) {
      .jf-stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .jf-detail-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .jf-detail-body {
        padding: 18px 15px;
      }

      .jf-stat-card .stat-number {
        font-size: 22px;
      }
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

  <div class="section best-deal career">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading services"><br>
            <h3>Job Fair - Career Opportunities</h3>
          </div>
        </div>
      </div>

      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row industrial">
          <div class="col-lg-7 mt-1">
            <div class="image-container linkages">
              <img src="assets/img/cso.png" alt="Job Fair">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card career-intro">
              <div class="card-body industrial-sidebar">
                <div class="info-table cso-sidebar">
                  <ul class="career-sidebar">
                    <li class="list-group-item" data-target="job-fair-overview">Overview</li>
                    <li class="list-group-item" data-target="job-fair-history">History</li>
                    <li class="list-group-item" data-target="job-fair-registration">Registration</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <div id="job-fair-overview-content" class="container">
          <div id="job-fair-overview" class="content col-lg-12">
            <h2 class="green-color">Job Fair Overview</h2>
            <p><strong>The Job Fair at BIIT</strong> has been a vital initiative aimed at bridging the gap between academic learning and industry demands.
              Its core purpose is to provide a professional platform where students and graduates can connect directly with recruiters, industry leaders, and hiring managers.
              Through this platform, BIIT empowers students to explore diverse career opportunities, receive career guidance, and secure potential internships or job placements, preparing them for a confident transition into the workforce.
              <strong>In 2023 and 2024</strong>, BIIT successfully organized impactful job fairs, attracting participation from a range of companies looking to recruit emerging talent.
              These events enabled students to submit their resumes, engage in meaningful conversations with professionals, and gain insight into real-world recruitment practices.
              The experience helped students understand industry expectations and build connections that could shape their career paths.
              <strong>The 2025 Job Fair</strong> expanded on this success with a more tech-enabled and streamlined experience.
              A dedicated app was introduced, allowing students to register by entering their skills and academic profiles, which helped match them with relevant companies.
              On the day of the event, students displayed their <strong>final year projects</strong>, attended <strong>on-the-spot interviews</strong>, and received <strong>constructive feedback</strong> from company representatives.
              Meanwhile, employers used their version of the app to schedule interviews, assess talent, and offer internship opportunities.
              This innovation greatly enhanced the efficiency and impact of the fair, creating meaningful connections between students and recruiters.
              Building on past success, BIIT is excited to announce the <strong>Job Fair 2026</strong>, offering even more opportunities for students to connect with leading employers, demonstrate their skills, and explore career paths.
              Don't miss your chance to be part of this career-shaping event.
            </p>
          </div>
        </div>
      </div>

      <div id="job-fair-history-content" class="container hidden">
        <div id="job-fair-history" class="content col-lg-12">
          <h2 class="green-color">Job Fair History</h2>
          <p>Explore the evolution of BIIT Job Fair through the years. Click on any year to learn more about that specific job fair:</p>

          <!-- ==================== Job Fair 2025 Bar ==================== -->
          <div id="job-fair-2025-bar" class="card mb-3 resource-bar" data-jf-year="2025" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
              <div>
                <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Job Fair 2025</h5>
                <p class="mb-2 mb-md-0" style="color:#333;">Tech-enabled and streamlined experience with dedicated app for student-company matching, project showcases, and on-the-spot interviews.</p>
              </div>
              <span class="material-icons jf-arrow" style="color:#0c7347; font-size:28px; flex-shrink:0;">expand_more</span>
            </div>
          </div>

          <!-- Job Fair 2025 Detail Panel -->
          <div id="job-fair-2025-detail" class="jf-detail-panel">
            <!-- <div class="jf-detail-header">
              <h4>Job Fair 2025 - Detailed Report</h4>
              <button class="jf-close-btn" data-jf-close="2025">&times;</button>
            </div> -->
            <div class="jf-detail-body">
              <span class="jf-detail-date">
                <span class="material-icons" style="font-size:16px; vertical-align:middle; margin-right:4px;">event</span>
                Date : 23rd May, 2025
              </span>
              <p class="jf-detail-desc">
                BIIT successfully organized Job Fair 2025, bringing together students, graduates, and leading organizations from diverse industries under one platform. The event provided valuable opportunities for career exploration, internships, and employment while fostering strong connections between academia and industry. Participating companies engaged with talented candidates through recruitment drives, interviews, and networking sessions. The Job Fair served as an important step toward enhancing student employability and supporting professional growth.
              </p>

              <div class="jf-section-title">
                <span class="material-icons">bar_chart</span>
                Key Statistics
              </div>
              <div class="jf-stats-grid">
                <div class="jf-stat-card">
                  <span class="stat-number">38+</span>
                  <span class="stat-label">Participating Companies</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">370+</span>
                  <span class="stat-label">Student Participants</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">220+</span>
                  <span class="stat-label">Interviews Conducted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">180+</span>
                  <span class="stat-label">Students Shortlisted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">100+</span>
                  <span class="stat-label">Hired / Internship Offers</span>
                </div>
              </div>

              <!-- <div class="jf-section-title">
                <span class="material-icons">business</span>
                List of Participating Companies
              </div> -->
              <!-- <div class="jf-companies-placeholder">
                <span class="material-icons">domain</span>
                <p style="margin:0; font-size:15px;">Company logos and names will be displayed here.</p>
              </div> -->

              <div class="jf-section-title">
                <span class="material-icons">star</span>
                Event Highlights
              </div>
              <ul class="jf-highlights-list">
                <li>Recruitment and hiring activities</li>
                <li>On-site interviews conducted by participating organizations</li>
                <li>Internship and career opportunities for students</li>
                <li>Networking sessions between students and industry professionals</li>
                <li>Career guidance and professional development opportunities</li>
              </ul>

              <!-- <div class="jf-section-title">
                <span class="material-icons">photo_library</span>
                Gallery
              </div> -->
              <!-- <div class="jf-gallery-placeholder">
                <span class="material-icons">add_a_photo</span>
                <p style="margin:0; font-size:15px;">Event Photographs</p>
              </div> -->
            </div>
          </div>

          <!-- ==================== Job Fair 2024 Bar ==================== -->
          <div id="job-fair-2024-bar" class="card mb-3 resource-bar" data-jf-year="2024" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
              <div>
                <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Job Fair 2024</h5>
                <p class="mb-2 mb-md-0" style="color:#333;">Successful job fair with increased company participation, meaningful professional conversations, and valuable recruitment practices.</p>
              </div>
              <span class="material-icons jf-arrow" style="color:#0c7347; font-size:28px; flex-shrink:0;">expand_more</span>
            </div>
          </div>

          <!-- Job Fair 2024 Detail Panel -->
          <div id="job-fair-2024-detail" class="jf-detail-panel">
            <!-- <div class="jf-detail-header">
              <h4>Job Fair 2024 - Detailed Report</h4>
              <button class="jf-close-btn" data-jf-close="2024">&times;</button>
            </div> -->
            <div class="jf-detail-body">
              <span class="jf-detail-date">
                <span class="material-icons" style="font-size:16px; vertical-align:middle; margin-right:4px;">event</span>
                Date : May, 2024
              </span>
              <p class="jf-detail-desc">
                BIIT organized Job Fair 2024 to facilitate meaningful engagement between students and prospective employers. The event attracted a wide range of organizations seeking talented graduates and interns across various disciplines. Through interviews, recruitment campaigns, and professional networking opportunities, students were able to showcase their skills and explore potential career paths. The Job Fair reaffirmed BIIT's dedication to creating pathways for student success and strengthening relationships with industry partners.
              </p>

              <div class="jf-section-title">
                <span class="material-icons">bar_chart</span>
                Key Statistics
              </div>
              <div class="jf-stats-grid">
                <div class="jf-stat-card">
                  <span class="stat-number">33+</span>
                  <span class="stat-label">Participating Companies</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">330+</span>
                  <span class="stat-label">Student Participants</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">200+</span>
                  <span class="stat-label">Interviews Conducted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">160+</span>
                  <span class="stat-label">Students Shortlisted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">85+</span>
                  <span class="stat-label">Hired / Internship Offers</span>
                </div>
              </div>

              <!-- <div class="jf-section-title">
                <span class="material-icons">business</span>
                List of Participating Companies
              </div> -->
              <!-- <div class="jf-companies-placeholder">
                <span class="material-icons">domain</span>
                <p style="margin:0; font-size:15px;">Company logos and names will be displayed here.</p>
              </div> -->

              <div class="jf-section-title">
                <span class="material-icons">star</span>
                Event Highlights
              </div>
              <ul class="jf-highlights-list">
                <li>Recruitment and hiring activities</li>
                <li>On-site interviews conducted by participating organizations</li>
                <li>Internship and career opportunities for students</li>
                <li>Networking sessions between students and industry professionals</li>
                <li>Career guidance and professional development opportunities</li>
              </ul>

              <!-- <div class="jf-section-title">
                <span class="material-icons">photo_library</span>
                Gallery
              </div> -->
              <!-- <div class="jf-gallery-placeholder">
                <span class="material-icons">add_a_photo</span>
                <p style="margin:0; font-size:15px;">Event Photographs</p>
              </div> -->
            </div>
          </div>

          <!-- ==================== Job Fair 2023 Bar ==================== -->
          <div id="job-fair-2023-bar" class="card mb-3 resource-bar" data-jf-year="2023" style="border-left: 5px solid #0c7347; background: #f5f6fa; cursor:pointer;">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
              <div>
                <h5 class="mb-1" style="color:#0c7347; font-weight:600;">Job Fair 2023</h5>
                <p class="mb-2 mb-md-0" style="color:#333;">Foundation year that established BIIT Job Fair as a vital platform for connecting students with emerging talent recruiters.</p>
              </div>
              <span class="material-icons jf-arrow" style="color:#0c7347; font-size:28px; flex-shrink:0;">expand_more</span>
            </div>
          </div>

          <!-- Job Fair 2023 Detail Panel -->
          <div id="job-fair-2023-detail" class="jf-detail-panel">
            <!-- <div class="jf-detail-header">
              <h4>Job Fair 2023 - Detailed Report</h4>
              <button class="jf-close-btn" data-jf-close="2023">&times;</button>
            </div> -->
            <div class="jf-detail-body">
              <span class="jf-detail-date">
                <span class="material-icons" style="font-size:16px; vertical-align:middle; margin-right:4px;">event</span>
                Date : May, 2023
              </span>
              <p class="jf-detail-desc">
                BIIT successfully organized Job Fair 2023, providing students and fresh graduates with an opportunity to connect with reputable organizations from various industries. The event facilitated professional networking, career exploration, and recruitment activities, enabling participants to interact directly with potential employers. Through meaningful industry engagement and career-focused initiatives, the Job Fair contributed to enhancing students' employability and preparing them for the evolving job market.
              </p>

              <div class="jf-section-title">
                <span class="material-icons">bar_chart</span>
                Key Statistics
              </div>
              <div class="jf-stats-grid">
                <div class="jf-stat-card">
                  <span class="stat-number">30+</span>
                  <span class="stat-label">Participating Companies</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">300+</span>
                  <span class="stat-label">Student Participants</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">180+</span>
                  <span class="stat-label">Interviews Conducted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">110+</span>
                  <span class="stat-label">Students Shortlisted</span>
                </div>
                <div class="jf-stat-card">
                  <span class="stat-number">75+</span>
                  <span class="stat-label">Hired / Internship Offers</span>
                </div>
              </div>

              <!-- <div class="jf-section-title">
                <span class="material-icons">business</span>
                List of Participating Companies
              </div> -->
              <!-- <div class="jf-companies-placeholder">
                <span class="material-icons">domain</span>
                <p style="margin:0; font-size:15px;">Company logos and names will be displayed here.</p>
              </div> -->

              <div class="jf-section-title">
                <span class="material-icons">star</span>
                Event Highlights
              </div>
              <ul class="jf-highlights-list">
                <li>Recruitment and internship opportunities</li>
                <li>On-site interviews conducted by participating organizations</li>
                <li>Employer-student networking sessions</li>
                <li>Career guidance and professional development activities</li>
              </ul>

              <!-- <div class="jf-section-title">
                <span class="material-icons">photo_library</span>
                Gallery
              </div> -->
              <!-- <div class="jf-gallery-placeholder">
                <span class="material-icons">add_a_photo</span>
                <p style="margin:0; font-size:15px;">Event Photographs</p>
              </div> -->
            </div>
          </div>
          <!-- Job Fair Years bars END -->

        </div>
      </div>

      <div id="job-fair-registration-content" class="container hidden">
        <div id="job-fair-registration" class="content col-lg-12">
          <h2 class="green-color">Registration</h2>
          <p>Registration for the BIIT Job Fair is now open! Whether you're a student looking for career opportunities or a company seeking talented graduates, we welcome you to join our professional networking platform.</p>

          <div class="row justify-content-center">
            <div class="col-md-6 mb-4">
              <div class="card text-center">
                <div class="card-body">
                  <h5 class="card-title text-success">For Students</h5>
                  <p class="card-text">Register to showcase your skills, connect with employers, and explore career opportunities.</p>
                  <div class="d-flex justify-content-center gap-2">
                    <a href="studentlogin.php"> <button class="job-fair-button">
                        <img src="assets/icons/people.svg" alt="Student Icon">
                        Login as Student
                      </button></a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <div class="card text-center">
                <div class="card-body">
                  <h5 class="card-title text-success">For Companies</h5>
                  <p class="card-text">Join us to recruit top talent and build partnerships with BIIT.</p>
                  <div class="d-flex justify-content-center gap-2">
                    <a href="companylogin.php">
                      <button class="job-fair-button">
                        <img src="assets/icons/company.svg" alt="Company Icon">
                        Login as Company
                      </button>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
  </a>

  <?php include 'footer.php'; ?>

  <!-- main js  -->
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/fontawesome.min.js"></script>
  <script src="assets/js/magnific.min.js"></script>
  <script src="assets/js/nice-select.min.js"></script>
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/owl.min.js"></script>
  <script src="assets/js/counter-up.min.js"></script>
  <script src="assets/js/circle-progress.js"></script>
  <script src="assets/js/waypoint.min.js"></script>
  <script src="assets/js/wow.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }

    $(document).ready(function() {
      setTimeout(hideLoader, 200);

      // Activate the 'job-fair-overview' list item and show its content by default
      const overviewListItem = $("ul li[data-target='job-fair-overview']");
      overviewListItem.addClass('active').css({
        'background-color': '#0C7347',
        'color': 'white',
      });

      // Show the overview content by default
      $("#job-fair-overview-content").show();

      // Smooth scroll to the overview content on page load
      $('html, body').animate({
        scrollTop: $("#job-fair-overview-content").offset().top - 100
      }, 500);

      // Sidebar navigation click handler
      $("ul li").click(function() {
        var targetId = $(this).data("target");

        $(this).siblings().removeClass('active');
        $(this).siblings().css({
          'background-color': 'transparent',
          'color': 'black',
        });

        $(this).addClass('active');
        $(this).css({
          'background-color': '#0C7347',
          'color': 'white',
        });

        $(".content").hide();
        $(".info-table").show();
        $("#" + targetId).show().attr('aria-current', 'true');
        $("#" + targetId + "-content").show();

        // Close any open detail panel when switching sidebar tabs
        $(".jf-detail-panel").removeClass('active');
        $(".resource-bar .jf-arrow").text('expand_more');

        $('html, body').animate({
          scrollTop: $("#" + targetId + "-content").offset().top - 100
        }, 500);

        return false;
      });

      // ========== Generic Job Fair bar click handler ==========
      $(".resource-bar[data-jf-year]").click(function(e) {
        e.stopPropagation();
        var year = $(this).data("jf-year");
        var detailPanel = $("#job-fair-" + year + "-detail");
        var arrowIcon = $(this).find(".jf-arrow");

        if (detailPanel.hasClass('active')) {
          // Close this panel
          detailPanel.removeClass('active');
          arrowIcon.text('expand_more');
        } else {
          // Close all other open panels first
          $(".jf-detail-panel").removeClass('active');
          $(".resource-bar .jf-arrow").text('expand_more');
          // Open this panel
          detailPanel.addClass('active');
          arrowIcon.text('expand_less');
          // Smooth scroll to the panel
          setTimeout(function() {
            $('html, body').animate({
              scrollTop: detailPanel.offset().top - 100
            }, 400);
          }, 100);
        }
      });

      // ========== Generic close button handler for detail panels ==========
      $(".jf-close-btn[data-jf-close]").click(function(e) {
        e.stopPropagation();
        var year = $(this).data("jf-close");
        $("#job-fair-" + year + "-detail").removeClass('active');
        $("#job-fair-" + year + "-bar .jf-arrow").text('expand_more');
      });

      // Modal open/close logic
      $(document).on('click', '.job-fair-button', function() {
        var buttonText = $(this).text().trim();
        if (buttonText.includes("Student")) {
          $('#studentModal').fadeIn(200);
          if (buttonText.includes("Login")) {
            $('#loginTab').click();
          } else if (buttonText.includes("Register")) {
            $('#registerTab').click();
          }
        } else if (buttonText.includes("Company")) {
          $('#companyModal').fadeIn(200);
          if (buttonText.includes("Login")) {
            $('#companyLoginTab').click();
          } else if (buttonText.includes("Register")) {
            $('#companyRegisterTab').click();
          }
        }
      });

      // Close modals
      $('#closeStudentModal').click(function() {
        $('#studentModal').fadeOut(200);
      });
      $('#closeCompanyModal').click(function() {
        $('#companyModal').fadeOut(200);
      });

      // Switch tabs for student modal
      $('#loginTab').click(function() {
        $(this).addClass('active');
        $('#registerTab').removeClass('active');
        $('#loginForm').show();
        $('#registerForm').hide();
      });
      $('#registerTab').click(function() {
        $(this).addClass('active');
        $('#loginTab').removeClass('active');
        $('#registerForm').show();
        $('#loginForm').hide();
      });

      // Switch tabs for company modal
      $('#companyLoginTab').click(function() {
        $(this).addClass('active');
        $('#companyRegisterTab').removeClass('active');
        $('#companyLoginForm').show();
        $('#companyRegisterForm').hide();
      });
      $('#companyRegisterTab').click(function() {
        $(this).addClass('active');
        $('#companyLoginTab').removeClass('active');
        $('#companyRegisterForm').show();
        $('#companyLoginForm').hide();
      });

      // Close modals when clicking outside content
      $('#studentModal').on('click', function(e) {
        if (e.target === this) {
          $(this).fadeOut(200);
        }
      });
      $('#companyModal').on('click', function(e) {
        if (e.target === this) {
          $(this).fadeOut(200);
        }
      });

      // Switch to login tab when 'Sign in here' is clicked
      $('#student-switch-login').click(function(e) {
        e.preventDefault();
        $('#loginTab').click();
      });
      $('#company-switch-login').click(function(e) {
        e.preventDefault();
        $('#companyLoginTab').click();
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      <?php
      if (isset($_SESSION['error']) || isset($_SESSION['success'])) {
        $message = '';
        $messageType = '';
        $modalId = '';
        $formId = '';
        $tabToActivate = '';
        $containerId = '';

        if (isset($_SESSION['error'])) {
          $error = $_SESSION['error'];
          $messageType = 'error';
          switch ($error) {
            case 'student_password_mismatch':
              $message = 'Passwords do not match.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'student_already_exists':
              $message = 'A user with this Arid No or Email already exists.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'student_empty_fields':
              $message = 'Please fill all the required fields.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'student_registration_failed':
              $message = 'Registration failed. Please try again.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'student_login_failed':
              $message = 'Invalid credentials. Please try again.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#loginTab').click();";
              $containerId = '#student-login-error-container';
              break;
            case 'student_login_empty_fields':
              $message = 'Please enter your email and password.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#loginTab').click();";
              $containerId = '#student-login-error-container';
              break;
            case 'company_password_mismatch':
              $message = 'Passwords do not match.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
            case 'company_already_exists':
              $message = 'A company with this name or email already exists.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
            case 'company_empty_fields':
              $message = 'Please fill all the required fields.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
            case 'company_registration_failed':
              $message = 'Registration failed. Please try again.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
            case 'company_login_failed':
              $message = 'Invalid credentials. Please try again.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyLoginTab').click();";
              $containerId = '#company-login-error-container';
              break;
            case 'company_login_empty_fields':
              $message = 'Please enter company name and password.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyLoginTab').click();";
              $containerId = '#company-login-error-container';
              break;
            case 'student_invalid_email_domain':
              $message = 'Invalid email domain. Please use a valid email address.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'student_login_invalid_email_domain':
              $message = 'Invalid email domain. Please use a valid email address.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#loginTab').click();";
              $containerId = '#student-login-error-container';
              break;
            case 'company_invalid_email_domain':
              $message = 'Invalid email domain. Please use a valid email address.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
            case 'company_login_invalid_email_domain':
              $message = 'Invalid email domain. Please use a valid email address.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyLoginTab').click();";
              $containerId = '#company-login-error-container';
              break;
            case 'student_password_too_short':
              $message = 'Password must be at least 6 characters long.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#registerTab').click();";
              $containerId = '#student-register-error-container';
              break;
            case 'company_password_too_short':
              $message = 'Password must be at least 6 characters long.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyRegisterTab').click();";
              $containerId = '#company-register-error-container';
              break;
          }
        } elseif (isset($_SESSION['success'])) {
          $success = $_SESSION['success'];
          $messageType = 'success';
          switch ($success) {
            case 'student_registration_successful':
              $message = 'Registration successful! You can now log in.';
              $modalId = '#studentModal';
              $tabToActivate = "$('#loginTab').click();";
              $containerId = '#student-login-error-container';
              break;
            case 'company_registration_successful':
              $message = 'Registration successful! You can now log in.';
              $modalId = '#companyModal';
              $tabToActivate = "$('#companyLoginTab').click();";
              $containerId = '#company-login-error-container';
              break;
          }
        }

        if ($modalId) {
          echo "$('$modalId').fadeIn(200);";
          echo $tabToActivate;
          $color = $messageType === 'error' ? 'red' : 'green';
          echo "if ($('$containerId').length === 0) { $('$modalId .active').closest('.tab-content').prepend('<div id=\"' + '$containerId'.substring(1) + '\" style=\"color:' + '$color' + '; text-align:center; margin-bottom:10px;\"></div>'); }";
          echo "$('$containerId').html('$message');";
        }
        unset($_SESSION['error']);
        unset($_SESSION['success']);
      }
      ?>
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.toggle-password').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
          const inputId = this.id.replace('toggle', '');
          const passwordInput = document.getElementById(inputId);
          if (!passwordInput) return;
          const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
          passwordInput.setAttribute('type', type);
          this.src = type === 'text' ? 'assets/icons/eye.svg' : 'assets/icons/eye-slash.svg';
        });
      });

      const passwordFields = ['student-register-password', 'company-register-password'];
      passwordFields.forEach(function(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
          field.addEventListener('input', function() {
            if (this.value.length < 6 && this.value.length > 0) {
              this.setCustomValidity('Password must be at least 6 characters long.');
            } else {
              this.setCustomValidity('');
            }
          });
        }
      });
    });
  </script>
</body>

</html>

<!-- Login/Registration Modal -->
<!--For Student -->
<div id="studentModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" id="closeStudentModal">&times;</span>
    <div class="modal-tabs">
      <button class="tab-btn active" id="loginTab">Login</button>
      <button class="tab-btn" id="registerTab">Register</button>
    </div>
    <div id="loginForm" class="tab-content">
      <h3>
        <img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon">
        Sign In as Student
      </h3>
      <form action="job_fair_login.php" method="POST">
        <div id="student-login-error-container"></div>
        <input type="hidden" name="form_type" value="student">
        <div class="form-group">
          <label for="student-login-email" style="color:black;">Email Address</label>
          <input type="email" id="student-login-email" name="login_id" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
          <label for="student-login-password" style="color:black;">Password</label>
          <div style="position:relative;">
            <input type="password" id="student-login-password" name="login_password" class="form-control" placeholder="Enter your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-login-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <button type="submit" class="job-fair-button" style="width:100%;margin-top:10px;">Login</button>
      </form>
    </div>
    <div id="registerForm" class="tab-content" style="display:none;">
      <h3>
        <img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon">
        Sign Up as Student
      </h3>
      <form action="assets/student_operations.php" method="POST">
        <div id="student-register-error-container"></div>
        <div class="form-group">
          <label for="student-register-arid-no" style="color:black;">Arid No</label>
          <input type="text" id="student-register-arid-no" name="student-register-arid-no" class="form-control" placeholder="Enter your arid no" required>
        </div>
        <div class="form-group">
          <label for="student-register-email" style="color:black;">Email</label>
          <input type="email" id="student-register-email" name="student-register-email" class="form-control" placeholder="Enter your Email" required>
        </div>
        <div class="form-group">
          <label for="student-register-name" style="color:black;">Name</label>
          <input type="text" id="student-register-name" name="student-register-name" class="form-control" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
          <label for="student-register-password" style="color:black;">Password</label>
          <div style="position:relative;">
            <input type="password" id="student-register-password" name="student-register-password" class="form-control" placeholder="Enter your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-register-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <div class="form-group">
          <label for="student-register-confirm-password" style="color:black;">Confirm Password</label>
          <div style="position:relative;">
            <input type="password" id="student-register-confirm-password" name="student-register-confirm-password" class="form-control" placeholder="Confirm your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-register-confirm-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <button type="submit" class="job-fair-button" style="width:100%;margin-top:10px;">Register</button>
      </form>
      <p style="margin-top:10px; text-align:center;">Already have an account? <a href="#" id="student-switch-login" class="switch-to-login" style="color:#0C7347;">Sign in here</a></p>
    </div>
  </div>
</div>

<!-- Company Login/Registration Modal -->
<div id="companyModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" id="closeCompanyModal">&times;</span>
    <div class="modal-tabs">
      <button class="tab-btn active" id="companyLoginTab">Login</button>
      <button class="tab-btn" id="companyRegisterTab">Register</button>
    </div>
    <div id="companyLoginForm" class="tab-content">
      <h3>
        <img src="assets/icons/company.svg" alt="Company Icon" class="modal-icon">
        Sign In as Company
      </h3>
      <form action="job_fair_login.php" method="POST">
        <div id="company-login-error-container"></div>
        <input type="hidden" name="form_type" value="company">
        <div class="form-group">
          <label for="company-login-email" style="color:black;">Email Address</label>
          <input type="text" id="company-login-name" name="login_id" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
          <label for="company-login-password" style="color:black;">Password</label>
          <div style="position:relative;">
            <input type="password" id="company-login-password" name="login_password" class="form-control" placeholder="Enter your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-login-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <button type="submit" class="job-fair-button" style="width:100%;margin-top:10px;">Login</button>
      </form>
    </div>
    <div id="companyRegisterForm" class="tab-content" style="display:none;">
      <h3>
        <img src="assets/icons/company.svg" alt="Company Icon" class="modal-icon">
        Sign Up as Company
      </h3>
      <form action="assets/company_operations.php" method="POST">
        <div id="company-register-error-container"></div>
        <div class="form-group">
          <label for="company-register-name" style="color:black;">Company Name</label>
          <input type="text" id="company-register-name" name="company-register-name" class="form-control" placeholder="Enter your company name" required>
        </div>
        <div class="form-group">
          <label for="company-register-email" style="color:black;">Email</label>
          <input type="email" id="company-register-email" name="company-register-email" class="form-control" placeholder="Enter your company email" required>
        </div>
        <div class="form-group">
          <label for="company-register-password" style="color: black">Password</label>
          <div style="position:relative;">
            <input type="password" id="company-register-password" name="company-register-password" class="form-control" placeholder="Enter your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-register-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <div class="form-group">
          <label for="company-register-confirm-password" style="color: black">Confirm Password</label>
          <div style="position:relative;">
            <input type="password" id="company-register-confirm-password" name="company-register-confirm-password" class="form-control" placeholder="Confirm your password" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-register-confirm-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; height:22px; cursor:pointer;" alt="Show Password">
          </div>
        </div>
        <button type="submit" class="job-fair-button" style="width:100%;margin-top:10px;">Register</button>
      </form>
      <p style="margin-top:10px; text-align:center;">Already have an account? <a href="#" id="company-switch-login" class="switch-to-login" style="color:#0C7347;">Sign in here</a></p>
    </div>
  </div>
</div>