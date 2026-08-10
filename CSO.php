<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Join us to experience academic excellence and innovation at BIIT." />
  <title>Barani Institute of Information Technology</title>
 <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">
    
    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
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
        /* Two cards per row on medium screens */
        max-width: 120px !important;
        /* Ensure card takes full width */
        width: 120px;
        /* Set a fixed width to maintain height consistency */
      }
    }

    @media screen and (max-width: 768px) {
      .col-md-3 {
        flex: 0 0 50%;
        /* One card per row on small screens */
        max-width: 120px !important;
        /* Ensure card takes full width */
        width: 120px;
        /* Set a fixed width to maintain height consistency */
        margin: 0 auto;
        /* Center the card */
      }
    }

    ul.custom-bullets {
      list-style-type: none;
      /* Remove default bullets */
      padding: 0;
      /* Remove default padding */
    }

    ul.custom-bullets p {
      position: relative;
      /* Position relative for the custom bullet */
      padding-left: 20px;
      /* Space for the custom bullet */
      margin-bottom: 10px;
      /* Space between list items */
    }

    ul.custom-bullets p::before {
      content: "\2022";
      /* Unicode for bullet character */
      position: absolute;
      /* Position the bullet */
      left: 0;
      /* Align bullet to the left of the list item */
      color: #0C7347;
      /* Bullet color */
      font-size: 20px;
      /* Bullet size */
      line-height: 1;
      /* Line height */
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
      /* Adjusted for right side */
      bottom: 20px;
      /* Keep the same for vertical positioning */

      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      /* Ensure it is on top of other content */
      transition: transform 0.3s ease, background-color 0.3s ease;
      /* Transition for hover effect */
      animation: float 3s ease-in-out infinite;
      /* Floating animation */
    }

    .whatsapp-icon img {
      width: 60px;
      /* Adjust the icon size as needed */
      height: auto;
      transition: transform 0.3s ease;
      /* Transition for hover effect */
    }

    /* Hover effect */
    .whatsapp-icon:hover {
      transform: scale(1.2);
      /* Scale the icon slightly on hover */
      /* Optional: Change background color on hover */
    }

    .whatsapp-icon:hover img {
      transform: scale(1.2);
      /* Flip horizontally and zoom in to 120% size on hover */
    }

    table {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid #ccc;
      margin: 0 auto;
      text-align: center;
    }

    thead {
      background-color: #0C7347;
      color: white;
    }

    th,
    td {
      padding: 8px;
      border: 1px solid #ccc;

    }

    /* Responsive table */
    .table-container {
      overflow-x: auto;
    }

    @media (max-width: 600px) {

      th,
      td {
        padding: 5px !important;
        /* Adjust padding for smaller screens */
        font-size: 14px !important;
        /* Adjust font size for smaller screens */
      }
    }

    .tree ul {
      padding-top: 20px;
      position: relative;
      list-style-type: none;
      /* Remove default list styling */
      padding-left: 0;
      /* Remove default left padding for nested lists */
      font-size: 18px;
      /* Increase font size */
    }

    .tree li {
      display: inline-block;
      /* Display list items inline */
      text-align: center;
      position: relative;
      padding: 20px 5px 0 5px;
      transition: all 0.5s;
    }

    .tree li::before,
    .tree li::after {
      content: '';
      position: absolute;
      top: 0;
      right: 50%;
      border-top: 2px solid #ccc;
      width: 50%;
      height: 20px;
    }

    .tree li::after {
      right: auto;
      left: 50%;
      border-left: 2px solid #ccc;
    }

    .tree li:only-child::after,
    .tree li:only-child::before {
      display: none;
    }

    .tree li:only-child {
      padding-top: 0;
    }

    .tree li:first-child::before,
    .tree li:last-child::after {
      border: 0 none;
    }

    .tree li:last-child::before {
      border-right: 2px solid #ccc;
      border-radius: 0 5px 0 0;
    }

    .tree li:first-child::after {
      border-radius: 5px 0 0 0;
    }

    .tree ul ul::before {
      content: '';
      position: absolute;
      top: 0;
      left: 50%;
      border-left: 2px solid #ccc;
      width: 0;
      height: 20px;
    }

    .tree li a {
      border: 2px solid #ccc;
      padding: 10px 20px;
      /* Adjust padding for links */
      text-decoration: none;
      color: #666;
      font-family: arial, verdana, tahoma;
      font-size: 14px;
      /* Increase font size */
      display: inline-block;
      border-radius: 5px;
      transition: all 0.5s;
    }

    .tree li a:hover,
    .tree li a:hover+ul li a {
      background: #0C7347;
      color: white !important;
      border: 2px solid #94a0b4;
    }

    .tree li a:hover+ul li::after,
    .tree li a:hover+ul li::before,
    .tree li a:hover+ul::before,
    .tree li a:hover+ul ul::before {
      border-color: #94a0b4;

    }

    .image-button {
      display: inline-block;
      /* Ensures the button respects image size */
    }

    .image-button a {
      display: block;
      /* Makes the entire link clickable */
      text-decoration: none;
      /* Removes underline from the link */
      position: relative;
      /* Allows positioning of pseudo-elements */
    }

    .image-button a:hover::after {
      content: 'Download Form.pdf';
      /* Text to show on hover */
      position: absolute;
      /* Position relative to link */
      bottom: -20px;
      /* Adjust position as needed */
      left: 50%;
      /* Center horizontally */
      transform: translateX(-50%);
      /* Center horizontally */
      background-color: rgba(0, 0, 0, 0.8);
      /* Background color */
      color: white;
      /* Text color */
      padding: 5px 10px;
      /* Padding around text */
      border-radius: 5px;
      /* Rounded corners */
      font-size: 12px;
      /* Font size */
      white-space: nowrap;
      /* Prevents text from wrapping */
    }

    .white-icon {
      color: white;
    }

    .info-table li.active {
      background-color: #009879;
      /* Change background color */
      color: white;
      /* Change text color */
      border: none;
    }


    .enhanced-logo img {
      width: 150px;
      height: auto;
    }

    .apply-now-btn {
      display: inline-flex;
      /* Ensures the button is an inline flex container */
      align-items: center;
      /* Vertically centers the text */
      justify-content: center;
      /* Horizontally centers the text */
      padding: 10px 20px;
      /* Add some padding for better appearance */
      font-size: 16px;
      /* Adjust font size if needed */
      white-space: nowrap;
      /* Ensure the text doesn't wrap */
      min-width: 120px;
      /* Ensures the button retains a minimum width */
      height: 40px;
      /* Set a consistent height */
      line-height: 1;
      /* Ensure the text doesn't wrap */
    }



    /* Ensure each image is displayed on a separate line */
    .img-item {
      width: 100%;
      margin-bottom: 20px;
      /* Adjust spacing between images as needed */
    }



    .tree {
      margin-right: -230px;
    }

    .apply-now-btn {
      font-size: 14px;
      padding: 8px 16px;
      display: flex;
      /* Use flexbox for centering */
      justify-content: center;
      /* Center horizontally */
      align-items: center;
      /* Center vertically */
    }


    /* .navbar-collapse {
        display: none; 
        position: absolute;
        top: 60px; 
        left: 0;
        right: 0;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        z-index: 1000;
        width: auto; 
    }

    
    .navbar-collapse.show {
        display: block;
    } */

    .toggle-btn {
      background: transparent;
      border: none;
      cursor: pointer;
      outline: none;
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
      justify-content: space-around;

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
      width: 100% !important;
      height: 359px !important;
      object-fit: cover !important;

    }

    .career-intro {
      background-color: white;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      height: 359px;
      margin-top: -20px;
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
      /* Ensure it's above other content */
    }

    .preloader .loader {
      border: 6px solid #f3f3f3;
      /* Light grey */
      border-top: 6px solid #009879;
      /* Blue */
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

    /* Further adjust for very small screens */
    @media (max-width: 480px) {
      .img-item {
        margin-bottom: 10px;
      }
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 10000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5);
    }
    .modal-content {
      background-color: #fefefe;
      margin: 5% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 90%;
      max-width: 500px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }
    .close:hover,
    .close:focus {
      color: black;
      text-decoration: none;
    }
    .modal-tabs {
      display: flex;
      margin-bottom: 20px;
    }
    .tab-btn {
      flex: 1;
      padding: 10px;
      background-color: #f1f1f1;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }
    .tab-btn.active {
      background-color: #0c7347;
      color: white;
    }
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: block;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    .form-control {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }
    .job-fair-button {
      width: 100%;
      padding: 10px;
      background-color: #0c7347;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    .job-fair-button:hover {
      background-color: #0a5a3a;
    }
    .modal-icon {
      width: 24px;
      height: 24px;
      margin-right: 10px;
      vertical-align: middle;
    }
    .switch-to-login {
      color: #0c7347;
      text-decoration: none;
    }
    .switch-to-login:hover {
      text-decoration: underline;
    }
  </style>
 <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '2090741101663728');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=2090741101663728&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
</head>

<body>
  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar new-navbar">
    <?php include 'navbar.php'; ?>
  </div>

<?php
if (!empty($_SESSION['error'])) {
    $error = htmlspecialchars($_SESSION['error']);
    $error_type = !empty($_SESSION['error_type']) ? htmlspecialchars($_SESSION['error_type']) : 'Error';
    echo "<script>document.addEventListener('DOMContentLoaded', function() { showMessage('$error', '$error_type', 'error'); });</script>";
    unset($_SESSION['error'], $_SESSION['error_type']);
}
if (!empty($_SESSION['success'])) {
    $success = htmlspecialchars($_SESSION['success']);
    $success_type = !empty($_SESSION['success_type']) ? htmlspecialchars($_SESSION['success_type']) : '';
    echo "<script>document.addEventListener('DOMContentLoaded', function() { showMessage('$success', 'Success', 'success', '$success_type'); });</script>";
    unset($_SESSION['success'], $_SESSION['success_type']);
}
?>

  <div class="section best-deal career">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading services"><br>
            <h3>Career Services & Industrial Linkages Office</h3>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row industrial">
          <div class="col-lg-8 mt-1">
            <div class="image-container linkages">
              <img src="assets/img/cso.png" alt="img">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card career-intro">
              <div class="card-body industrial-sidebar">
                <div class="info-table cso-sidebar">
                  <ul class="career-sidebar">
                    <li class="list-group-item" data-target="intro">Introduction</li>
                    <li class="list-group-item" data-target="qec-flow-chart">Objectives</li>
                    <li class="list-group-item" data-target="advisory">Active Industrial Advisory</li>
                    <li class="list-group-item" data-target="industry">Industrial Partner</li>
                    <li class="list-group-item" onclick="window.location.href='job_fair_main_page.php'">Job Fair</li>
                    <li class="list-group-item" data-target="qec-functions">Downloads</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="container">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-12">

            <h2 class="green-color">Introduction</h2>
            <p>
              The Career Services & Industrial Linkages Office at Barani Institute of Information Technology (BIIT), Rawalpindi, is dedicated to helping students and graduates succeed in their career and bridging the curriculum of CS with IT industry. As the oldest and best computer science institution in the area, BIIT has always been a prime target for potential employers. Historically, BIIT collaborated with ROSE IT Park in Rawalpindi to assist fresh graduates. In 2022, Prof. Dr. Jamil Sawar, the Director of BIIT, established the Career Services & Industrial Linkages Office to approach the software industry for internship program of our students. Now, Careers Services Department & Industrial Linkage engages students in comprehensive career planning and counselling activities. These include arranging lectures, workshops, and seminars on career counselling, as well as organizing on-campus recruitment drives with introductory sessions, tests, and interviews.
            </p>

            <div class="img-container cso-content">
              <div class="img-item cso-intro">
                <img src="assets/img/fyp1.jpg" alt="Gaming Image 1" class="responsive-img">
              </div>
              <div class="img-item cso-obj">
                <img src="assets/img/fyp3.jpg" alt="Gaming Image 2" class="responsive-img">
              </div>
            </div>

          </div>

        </div>
      </div>


      <div id="qec-flow-chart-content" class="container hidden">
        <div id="qec-flow-chart" class="content">
          <h4 class="title text-center text-success my-4 cso-content-font"><strong> Objectives</strong></h4>
          <p class="text-justify">The main objective of the Career Services & Industrial Linkages Office is to facilitate and support students and enhance the curriculum of Computer Science for the requirement of IT industry. This office also facilitates alumni in the career planning that will lead them to a successful future. Here are our main objectives:

          </p>

          <ul class="custom-bullets">
            <p> To organize meetings with industrial partners to create internship programs that will facilitate BIIT's students and contribute to improve curriculum to meet the requirements of IT industry.</p>
            <p>To help BIIT's graduates and current students find internships and attend career-building workshops across the country.</p>
            <p>To set up on-campus recruitment events where BIIT's graduates and current students can meet potential employers.</p>
            <p> To provide career advice to BIIT's students, including resume writing workshops, interview preparation, and career development sessions.</p>
            <p>To assist BIIT's students in applying for national and international scholarships for higher studies.</p>
          </ul>


        </div>
      </div>
      <div id="advisory-content" class="container hidden">
        <div id="advisory" class="content">
          <h4 class="title text-center text-success my-4 cso-content-font"><strong> Industrial Advisory Board</strong></h4>
          <!-- <p class="text-justify">The following members are nominated for the Industry Advisory committee as required:</p> -->
         <table border="1" cellspacing="0" cellpadding="8" style="border-collapse: collapse; width: 100%; text-align: left;">
  <thead>
    <tr>
      <th>Name </th>
      <th>Organization </th>
      <th>Role</th>
    </tr>
  </thead>
  <tbody>
    <tr><td>Assistant Director Industrial Linkage</td><td>BIIT</td><td>Chair</td></tr>
    <tr><td>HOD (CS) </td><td>BIIT</td><td>Member</td></tr>
    <tr><td>Assistant Director Academics</td><td>BIIT</td><td>Member</td></tr>
    <tr><td>Deputy Director - Administration</td><td>BIIT</td><td>Member</td></tr>
    <tr><td>Dr. Hassan Nazeer</td><td>BIIT</td><td>Member</td></tr>
    <tr><td>Shahid Jamil</td><td>BIIT</td><td>Member</td></tr>
    <tr><td>Syed Ahmed</td><td>CEO, DPL</td><td>Industry Member</td></tr>
    <tr><td>Muhammad Farrukh Mahmood</td><td>CEO, 11 Values</td><td>Industry Member</td></tr>
    <tr><td>Dr. Sher Afghan Khan</td><td>Ministry of Planning Development and Special Initiatives, Islamabad</td><td>Industry Member</td></tr>
    <tr><td>Waji Ul Hassan</td><td>CEO, Fonzo Technologies</td><td>Industry Member</td></tr>
    <tr><td>Muhammad Nabeel</td><td>CEO, Healthwire</td><td>Industry Member</td></tr>
    <tr><td>Amir Khan</td><td>CEO, DevNatives</td><td>Industry Member</td></tr>
    <tr><td>Qazi Danish</td><td>CTO, DevNatives</td><td>Industry Member</td></tr>
    <tr><td>Syed Hasnain Haider</td><td>CEO, Excelorithm</td><td>Industry Member</td></tr>
    <tr><td>Zafar Iqbal Khanzada</td><td>Development Manager, Veroke</td><td>Industry Member</td></tr>
    <tr><td>Hammad Ahmed Tariq</td><td>COO, CartelSols</td><td>Industry Member</td></tr>
    <tr><td>Muhammad Awais Awan</td><td>Founder/CTO, EmperorDen</td><td>Industry Member</td></tr>
    <tr><td>Muhammad Kazmi</td><td>Software Engineer, Komatsu Pakistan Soft (Pvt) Ltd</td><td>Industry Member</td></tr>
    <tr><td>Abubakar</td><td>Sr. Developer, Billing Care Solutions</td><td>Industry Member</td></tr>
    <tr><td>Muhammad Saad Iqbal</td><td>Sr. Front End Developer, Veroke</td><td>Industry Member</td></tr>
  </tbody>
</table>

        </div>
      </div>

      <div id="industry-content" class="container hidden">
        <div id="industry" class="content col-lg-12">
          <h4 class="title text-center text-success my-4 cso-content-font"><strong> Industrial Partners</strong></h4>
          <p>
            At BIIT, we proudly collaborate with leading industrial partners to bridge the gap between academia and industry. Our partnerships foster a dynamic exchange of knowledge, resources, and opportunities, empowering students with real-world experience and innovation. In addition, our Student Job Fair provides a platform for students to connect directly with industry leaders, explore career opportunities, and showcase their talents. Together, we drive excellence, create impactful career pathways, and contribute to the growth and success of the tech industry.
          </p>
         <div class="container">
            <div class="row justify-content-center">
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/9D.webp" class="img-thumbnail" alt="9D">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/AKSA.webp" class="img-thumbnail" alt="AKSA">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/ba.webp" class="img-thumbnail" alt="ba">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/CODATA.webp" class="img-thumbnail" alt="CODATA">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/CS.webp" class="img-thumbnail" alt="CS">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Cursa.webp" class="img-thumbnail" alt="Cursa">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Dev.webp" class="img-thumbnail" alt="Dev">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/DPI.webp" class="img-thumbnail" alt="DPI">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/excelo.webp" class="img-thumbnail" alt="excelo">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Fonzo.webp" class="img-thumbnail" alt="Fonzo">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Future.webp" class="img-thumbnail" alt="Future">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Geek.webp" class="img-thumbnail" alt="Geek">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Highbrow.webp" class="img-thumbnail" alt="Highbrow">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Hive.webp" class="img-thumbnail" alt="Hive">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Invo.webp" class="img-thumbnail" alt="Invo">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Khast.webp" class="img-thumbnail" alt="Khast">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3 industrial-content">
                <img src="assets/img/JOB FAIR/Khastech.webp" class="img-thumbnail" alt="Khastech">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Luminary.webp" class="img-thumbnail" alt="Luminary">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/MtBC.webp" class="img-thumbnail" alt="MtBC">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/RockVilla.webp" class="img-thumbnail" alt="RockVilla">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Swift.webp" class="img-thumbnail" alt="Swift">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Synergy.webp" class="img-thumbnail" alt="Synergy">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/Valentiate.webp" class="img-thumbnail" alt="Valentiate">
              </div>
              <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <img src="assets/img/JOB FAIR/check.webp" class="img-thumbnail" alt="Veroke">
              </div>

            </div>
          </div>
          <p class="text-justify cso-fyp"><strong>Industrial FYP's in progress:</strong></p>

          <ul class="custom-bullets">
            <p> Plagiarism Checker for English & Urdu Documents</p>
            <p>Sarcasm Detection with Aspect Segmentation and Sentiment Analysis</p>
            <p>Learning Management system (LMS)</p>
            <p>A computer vision based trash separating conveyor belt</p>

            <p>Disaster Management with Drone</p>
            <p>Drone Autonomous Flight Control</p>
            <p>Internet of Things (IOT) based Smart Home</p>
            <p>Multi-modal biometric system using Gait</p>

            <p>Face and voice, Vehicle: Motorbike Safety violation System for police</p>
            <p>AR Guidance Support for Visually Impaired</p>
            <p>Letter & Words to Picture association for slow learner</p>
            <p>Chatbot with Customer's whatsapp history</p>

            <p>Social App with Whatsapp New features</p>
            <p>Photo Gallery: Geotagging with Windows Interface</p>
            <p>Deep fake Detection and Authentication Tool</p>
          </ul>
        </div>
      </div>

      <div id="qec-functions-content" class="container hidden">
        <div id="qec-functions" class="content col-lg-12">
          <h4 class="title text-center text-success my-4 cso-content-font"><strong> Download Forms</strong></h4>
          <div class="row">
            <div class="col-md-4 mb-4">
              <div class="item text-center">
                <h4 class="title green-color">Resume Format</h4>
                <a href="assets/Resume-Format.docx" download>
                  <img src="assets/icons/file2.png" alt="Admission Icon" class="icon" />
                </a>
              </div>
            </div>

            <div class="col-md-4 mb-4">
              <div class="item text-center">
                <h4 class="title green-color">Sample Resume</h4>
                <a href="assets/Sample-Resume.pdf" download>
                  <img src="assets/icons/file.png" alt="Prospectus Icon" class="icon" />
                </a>
              </div>
            </div>

            <div class="col-md-4 mb-4">
              <div class="item text-center">
                <h4 class="title green-color">Writing Instructions</h4>
                <a href="assets/Resume-Writing-Instruction.pdf" download>
                  <img src="assets/icons/file.png" alt="Prospectus Icon" class="icon" />
                </a>
              </div>
            </div>
          </div>

          <p><strong class="text-success">Note:</strong> You can upload your latest resume at <strong class="green-color"><a href="https://forms.gle/QudmRCH8becmfu2Y7" target="_blank">https://forms.gle/QudmRCH8becmfu2Y7</a></strong> by following the guidelines mentioned above and using the provided resume format. The BIIT Career Services Officer will contact you as soon as an opportunity surfaces.</p>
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

      // Activate the 'intro' list item and show its content by default
      const introListItem = $("ul li[data-target='intro']");
      introListItem.addClass('active').css({
        'background-color': '#0C7347',
        'color': 'white',

      });

      // Show the intro content by default
      $("#intro-content").show();

      // Smooth scroll to the intro content on page load
      $('html, body').animate({
        scrollTop: $("#intro-content").offset().top - 100
      }, 500);

      $('#qec-flow-chart ul li a').hover(
        function() {
          $(this).closest('li').find('a').addClass('highlight');
        },
        function() {
          $(this).closest('li').find('a').removeClass('highlight');
        }
      );

      $("ul li").click(function() {
        var targetId = $(this).data("target");

        // Remove 'active' class from all list items within the same ul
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

        // Smooth scrolling to the top of the content section
        $('html, body').animate({
          scrollTop: $("#" + targetId + "-content").offset().top - 100
        }, 500);

        return false;
      });
    });
  </script>
  <div>
    <script>
      // show/hide toggle for all password fields
      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toggle-password').forEach(function(toggle) {
          toggle.addEventListener('click', function() {
            const inputId = this.id.replace('toggle', '');
            const passwordInput = document.getElementById(inputId);
            if (!passwordInput) return; // Prevent errors if id is wrong
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.src = type === 'text' ? 'assets/icons/eye.svg' : 'assets/icons/eye-slash.svg';
          });
        });
      });
    </script>
<!-- Student Modal -->
<div id="studentModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" id="closeStudentModal">&times;</span>
    <div class="modal-tabs">
      <button class="tab-btn active" id="loginTab">Login</button>
      <button class="tab-btn" id="registerTab">Register</button>
    </div>
    <div id="loginForm" class="tab-content">
      <h3><img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon"> Sign In as Student</h3>
      <form action="job_fair_login.php" method="POST">
        <div id="student-login-error-container"></div>
        <input type="hidden" name="form_type" value="student">
        <div class="form-group">
          <label for="student-login-email">Email Address</label>
          <input type="email" id="student-login-email" name="login_id" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="student-login-password">Password</label>
          <div style="position:relative;">
            <input type="password" id="student-login-password" name="login_password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-login-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <button type="submit" class="job-fair-button">Login</button>
      </form>
    </div>
    <div id="registerForm" class="tab-content" style="display:none;">
      <h3><img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon"> Sign Up as Student</h3>
      <form action="assets/student_operations.php" method="POST">
        <div id="student-register-error-container"></div>
        <div class="form-group">
          <label for="student-register-arid-no">Arid No</label>
          <input type="text" id="student-register-arid-no" name="student-register-arid-no" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="student-register-email">Email</label>
          <input type="email" id="student-register-email" name="student-register-email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="student-register-name">Name</label>
          <input type="text" id="student-register-name" name="student-register-name" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="student-register-password">Password</label>
          <div style="position:relative;">
            <input type="password" id="student-register-password" name="student-register-password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-register-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <div class="form-group">
          <label for="student-register-confirm-password">Confirm Password</label>
          <div style="position:relative;">
            <input type="password" id="student-register-confirm-password" name="student-register-confirm-password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglestudent-register-confirm-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <button type="submit" class="job-fair-button">Register</button>
      </form>
      <p style="margin-top:10px; text-align:center;">Already have an account? <a href="#" id="student-switch-login" class="switch-to-login">Sign in here</a></p>
    </div>
  </div>
</div>

<!-- Company Modal -->
<div id="companyModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" id="closeCompanyModal">&times;</span>
    <div class="modal-tabs">
      <button class="tab-btn active" id="companyLoginTab">Login</button>
      <button class="tab-btn" id="companyRegisterTab">Register</button>
    </div>
    <div id="companyLoginForm" class="tab-content">
      <h3><img src="assets/icons/company.svg" alt="Company Icon" class="modal-icon"> Sign In as Company</h3>
      <form action="job_fair_login.php" method="POST">
        <div id="company-login-error-container"></div>
        <input type="hidden" name="form_type" value="company">
        <div class="form-group">
          <label for="company-login-email">Email Address</label>
          <input type="text" id="company-login-name" name="login_id" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="company-login-password">Password</label>
          <div style="position:relative;">
            <input type="password" id="company-login-password" name="login_password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-login-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <button type="submit" class="job-fair-button">Login</button>
      </form>
    </div>
    <div id="companyRegisterForm" class="tab-content" style="display:none;">
      <h3><img src="assets/icons/company.svg" alt="Company Icon" class="modal-icon"> Sign Up as Company</h3>
      <form action="assets/company_operations.php" method="POST">
        <div id="company-register-error-container"></div>
        <div class="form-group">
          <label for="company-register-name">Company Name</label>
          <input type="text" id="company-register-name" name="company-register-name" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="company-register-email">Email</label>
          <input type="email" id="company-register-email" name="company-register-email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="company-register-password">Password</label>
          <div style="position:relative;">
            <input type="password" id="company-register-password" name="company-register-password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-register-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <div class="form-group">
          <label for="company-register-confirm-password">Confirm Password</label>
          <div style="position:relative;">
            <input type="password" id="company-register-confirm-password" name="company-register-confirm-password" class="form-control" required minlength="6">
            <img src="assets/icons/eye-slash.svg" id="togglecompany-register-confirm-password" class="toggle-password" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); width:22px; cursor:pointer;">
          </div>
        </div>
        <button type="submit" class="job-fair-button">Register</button>
      </form>
      <p style="margin-top:10px; text-align:center;">Already have an account? <a href="#" id="company-switch-login" class="switch-to-login">Sign in here</a></p>
    </div>
  </div>
</div>
<!-- Message Popup -->
<div id="messagePopup" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9999; background-color: #fff; padding: 25px; border-radius: 15px; box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15); max-width: 400px; width: 100%;">
    <p id="messageText" style="font-size: 18px; line-height: 1.6; font-family: Arial, sans-serif; text-align: center; color: #333;"></p>
    <button onclick="closeMessagePopup()" style="margin-top: 20px; padding: 8px 16px; background-color: #0c7347; color: #fff; border: none; border-radius: 5px; display: block; width: 100%; cursor: pointer; font-size: 16px;">Close</button>
</div>

<script>
function showMessage(message, title, type, successType) {
    // If it's a success message about registration, show a custom popup that opens the login modal
    if (type === 'success' && message.toLowerCase().includes('registration successful')) {
        let modalToOpen = null;
        if (successType === 'student' || message.toLowerCase().includes('student')) {
            modalToOpen = 'student';
        } else if (successType === 'company' || message.toLowerCase().includes('company')) {
            modalToOpen = 'company';
        } else {
            // fallback to student modal when no explicit type is present
            modalToOpen = 'student';
        }
        const popupDiv = document.createElement('div');
        popupDiv.id = 'customPopup';
        popupDiv.style.cssText = 'position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); z-index:9999; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.15); max-width:400px; width:90%; text-align:center;';
        popupDiv.innerHTML = `
            <strong>${title}</strong><br><br>
            <p>${message}</p>
            <button id="popupOkBtn" style="margin-top:15px; padding:8px 20px; background-color:#0c7347; color:#fff; border:none; border-radius:5px; cursor:pointer;">OK</button>
        `;
        document.body.appendChild(popupDiv);
        document.getElementById('popupOkBtn').addEventListener('click', function() {
            popupDiv.remove();
            if (modalToOpen === 'student') {
                $('#studentModal').fadeIn(200);
                $('#loginTab').click(); // activate login tab
            } else if (modalToOpen === 'company') {
                $('#companyModal').fadeIn(200);
                $('#companyLoginTab').click();
            }
        });
        return;
    }
    // Default popup for other messages
    document.getElementById('messageText').innerHTML = '<strong>' + title + ':</strong><br>' + message;
    document.getElementById('messagePopup').style.display = 'block';
}
function closeMessagePopup() {
    document.getElementById('messagePopup').style.display = 'none';
}
$(document).ready(function() {
    // Close modal on click
    $('#closeStudentModal, #closeCompanyModal').click(function() {
        $(this).closest('.modal').fadeOut(200);
    });
    // Tab switching for student modal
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
    // Tab switching for company modal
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
    // Switch from register to login
    $('#student-switch-login').click(function(e) {
        e.preventDefault();
        $('#loginTab').click();
    });
    $('#company-switch-login').click(function(e) {
        e.preventDefault();
        $('#companyLoginTab').click();
    });
    // Close modals on outside click
    $('#studentModal, #companyModal').on('click', function(e) {
        if (e.target === this) {
            $(this).fadeOut(200);
        }
    });
});
</script>
</body>

</html>