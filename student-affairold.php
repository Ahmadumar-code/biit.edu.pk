<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Explore the Student Affairs Office at Barani Institute of Information Technology (BIIT) - supporting student development, well-being, and campus life." />
    <title>Student Affairs Office | Barani Institute of Information Technology</title>
    <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/student_affairs.php">

    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
    <link rel="apple-touch-icon" href="assets/img/about/BIIT_logo.png" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css?v=1.0">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        .list-group-item.active {
            border-color: transparent;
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

        .table-container {
            overflow-x: auto;
        }

        @media (max-width: 600px) {

            th,
            td {
                padding: 5px !important;
                font-size: 14px !important;
            }
        }

        .white-icon {
            color: white;
        }

        .info-table li.active {
            background-color: #0C7347;
            color: white;
            border: none;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(12, 115, 71, 0.2);
        }

        .enhanced-logo img {
            width: 150px;
            height: auto;
        }

        .apply-now-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            font-size: 16px;
            white-space: nowrap;
            min-width: 120px;
            height: 40px;
            line-height: 1;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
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
            border-bottom: 2px solid #0C7347 !important;
            padding-bottom: 10px;
            padding-top: 10px;
            cursor: pointer;
            text-align: left;
            margin-bottom: 10px;
            color: black;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.2px;
        }

        .info-table li:hover {
            background-color: #f1f1f1;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hidden {
            display: none;
        }

        h2 {
            text-align: center;
            color: #0C7347;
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
            border-top: 6px solid #0C7347;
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

        .green-color {
            color: #0C7347;
        }

        .blue {
            color: #0C7347;
        }

        .main-head {
            font-weight: 700;
        }

        /* ---- Mission & Vision (plain style, matching Northern reference) ---- */
        #mission-vision-content h3 {
            color: #0C7347;
            margin-top: 0;
        }

        #mission-vision-content .desc {
            text-align: justify;
        }

        #mission-vision-content ol#carreer {
            list-style-type: disc;
            color: #333333;
            padding-left: 22px;
        }

        #mission-vision-content ol#carreer li {
            margin-bottom: 10px;
        }

        /* ---- Societies Section (Societies Page CSS ported, green theme) ---- */
        :root {
            --primary-color: #0C7347;
            --primary-dark: #08512f;
            --primary-light: #159763;
            --secondary-color: #d4a017;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 15px 50px rgba(0, 0, 0, 0.15);
            --gradient: linear-gradient(135deg, #0C7347 0%, #159763 100%);
        }

        .societies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .society-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .society-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .society-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .society-card:hover::before {
            transform: scaleX(1);
        }

        .society-card-icon {
            height: 120px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--white);
            position: relative;
            overflow: hidden;
            border-radius: 10px 10px 0 0;
        }

        .society-card-icon::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .society-card:hover .society-card-icon::after {
            right: -100%;
        }

        .society-card-content {
            padding: 30px;
            text-align: left;
        }

        .society-card-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 12px;
        }

        .society-card-cp {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        .society-card-cp strong {
            color: var(--text-dark);
        }

        .society-card-link {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s ease;
        }

        .society-card-link:hover {
            gap: 15px;
        }

        /* ---- Content Modal (matches Northern reference sizing) ---- */
        .content-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            overflow-y: auto;
            animation: fadeIn 0.3s ease;
        }

        .content-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .modal-content {
            background: var(--white);
            border-radius: 20px;
            max-width: 1000px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.4s ease;
        }

        .modal-header {
            position: sticky;
            top: 0;
            background: var(--gradient);
            color: var(--white);
            padding: 26px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .modal-title {
            font-size: 1.7rem;
            margin: 0;
            color: white;
            text-align: left;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: var(--white);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.4rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 40px 36px;
        }

        .modal-image-container {
            margin-bottom: 30px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .modal-image-container img {
            width: 100%;
            height: auto;
            max-height: 340px;
            object-fit: cover;
            display: block;
        }

        .modal-image-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 30px;
        }

        .modal-image-grid img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-section {
            margin-bottom: 32px;
        }

        .modal-section-title {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--primary-color);
            text-align: left;
        }

        .modal-text {
            font-size: 1rem;
            line-height: 1.8;
            color: var(--text-dark);
            text-align: justify;
            margin-bottom: 15px;
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(12, 115, 71, 0.05) 0%, rgba(21, 151, 99, 0.05) 100%);
            border-left: 4px solid var(--primary-color);
            padding: 22px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .modal-list {
            list-style: none;
            padding-left: 0;
        }

        .modal-list li {
            padding: 10px 0 10px 32px;
            position: relative;
            line-height: 1.7;
            color: black;
            text-align: left;
        }

        .modal-list li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #0C7347;
            font-size: 1.05rem;
        }

        .modal-list li strong {
            color: var(--primary-color);
            min-width: 140px;
            display: inline-block;
        }

        /* ---- Events highlight blocks (ported from NU reference, green theme) ---- */
        .events-highlight {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 22px;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .main-event {
            background: white;
            padding: 18px 20px;
            border-radius: 10px;
            margin-bottom: 18px;
            border: 1px solid #e0e0e0;
        }

        .main-event:last-child {
            margin-bottom: 0;
        }

        .main-event h4 {
            color: #0C7347;
            margin-bottom: 10px;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .main-event h4 i {
            color: #0C7347;
        }

        .main-event p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .placeholder-note {
            font-style: italic;
            color: #888;
            background: #f5f5f5;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            text-align: left;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .modal-header {
                padding: 20px;
            }

            .modal-title {
                font-size: 1.3rem;
            }

            .modal-body {
                padding: 25px 20px;
            }

            .modal-section-title {
                font-size: 1.25rem;
            }

            .society-card-content {
                padding: 20px;
            }

            .societies-grid {
                gap: 20px;
            }

            .modal-image-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---- Schedule ---- */
        .schedule-section {
            margin: 15px 0 35px;
            padding: 22px;
            background: #f4faf7;
            border-radius: 12px;
            border-left: 5px solid #0C7347;
        }

        .schedule-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .schedule-title {
            color: #0C7347;
            font-size: 1.5rem;
            margin-bottom: 4px;
        }

        .schedule-subtitle {
            color: #666;
            margin: 2px 0;
            text-align: center;
        }

        .day-schedule {
            margin-bottom: 18px;
            padding: 16px 18px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
        }

        .day-title {
            color: #0C7347;
            font-size: 1.15rem;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #eee;
            font-weight: 600;
            text-align: left;
        }

        .society-name-block {
            color: #08512f;
            font-weight: 600;
            background: #eefaf3;
            padding: 6px 12px;
            border-radius: 8px;
            border-left: 4px solid #0C7347;
            margin-bottom: 6px;
            display: inline-block;
            font-size: 0.92rem;
        }

        .event-list {
            list-style: none;
            padding-left: 4px;
            margin: 4px 0 14px;
        }

        .event-list li {
            padding: 4px 0;
            position: relative;
            padding-left: 16px;
            text-align: left;
            color: black;
        }

        .event-list li:before {
            content: "•";
            color: #0C7347;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* ---- Rules ---- */
        .rule-section-title {
            font-size: 1.15rem;
            color: #0C7347;
            margin: 22px 0 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #0C7347;
            font-weight: 600;
            text-align: left;
        }

        .rule-section-title:first-child {
            margin-top: 0;
        }

        .rule-section p {
            margin-bottom: 6px;
            line-height: 1.6;
            text-align: left;
        }

        .rule-section p strong {
            color: #0C7347;
        }

        .sub-points {
            list-style: none;
            padding-left: 22px;
            margin: 6px 0 12px;

        }

        .sub-points li {
            position: relative;
            padding-left: 18px;
            margin-bottom: 5px;
            text-align: left;

        }

        .sub-points li:before {
            content: "•";
            color: #0C7347;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .rules-list {
            list-style: none;
            padding-left: 0;
        }

        .rules-list li {
            padding: 7px 0 7px 26px;
            position: relative;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .rules-list li:before {
            content: "✓";
            color: #0C7347;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* ---- Team ---- */
        .team-profile {
            background: #f4faf7;
            border-radius: 12px;
            padding: 20px;
            margin: 18px 0;
            border-left: 5px solid #0C7347;
        }

        /* ===== Society Events & Competition Cards Styling ===== */
        /* Add this to your site's CSS file (e.g. style.css) so the
   .events-highlight / .main-event / .sports-grid / .sport-item
   markup used inside the society modals renders as cards. */

        .events-highlight {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 25px;
            border-left: 5px solid #0c7347;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .main-event {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
        }

        .main-event h4 {
            color: #0c7347;
            margin-bottom: 12px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-event h4 i {
            color: #ff6b6b;
        }

        .main-event p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .sports-events h4 {
            color: #0c7347;
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sports-events h4 i {
            color: #4ecdc4;
        }

        .sports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .sport-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .sport-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .sport-item i {
            font-size: 2.5rem;
            color: #3e4095;
            margin-bottom: 15px;
        }

        .sport-item h5 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .sport-item p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sports-grid {
                grid-template-columns: 1fr;
            }

            .events-highlight {
                padding: 15px;
            }
        }
    </style>

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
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
        }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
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

    <div class="section best-deal mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading services"><br>
                        <h3>Student Affairs Office</h3>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row" id="sa-row">
                    <div class="col-lg-7 mt-1">
                        <div class="image-container" id="sa-img-cont">

                            <img src="assets/img/Environmental2.webp"
                                alt="Student Affairs Office at BIIT - supporting student development and well-being">
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="info-table">
                                    <ul class="sa-sidebar">
                                        <li class="list-group-item" data-target="intro">Introduction</li>
                                        <li class="list-group-item" data-target="mission-vision">Mission &amp; Vision</li>
                                        <li class="list-group-item" data-target="societies">Societies</li>
                                        <li class="list-group-item" data-target="students-week">Students Week</li>
                                        <li class="list-group-item" data-target="societies-rules">Societies Rules</li>
                                        <li class="list-group-item" data-target="finance-committee">Finance Committee</li>
                                        <li class="list-group-item" data-target="team">Our Team</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">

                <!-- Introduction -->
                <div id="intro-content" class="container">
                    <div id="intro" class="content col-lg-11">
                        <h2 class="green-color">Introduction</h2>
                        <p>
                            The Student Affairs Office at Barani Institute of Information Technology (BIIT) is dedicated to enhancing student development, well-being, and success through comprehensive support services and enriching campus experiences. Our office serves as a central hub for student support, providing guidance, resources, and programs that complement academic learning and foster personal growth. Through a vibrant network of student societies, structured events, and dedicated support staff, we work to create a campus community where every BIIT student can thrive academically, socially, and personally.
                        </p>
                    </div>
                </div>

                <!-- Mission & Vision -->
                <div id="mission-vision-content" class="container hidden">
                    <div id="mission-vision" class="content col-lg-11">
                        <h2 class="green-color main-head">Mission &amp; Vision</h2><br>

                        <h3 class="blue">Mission</h3>
                        <p class="desc">To empower students to learn, lead, and serve. We advance student success by cultivating wellbeing, inclusion, engagement, and leadership through transformative programs, services, and partnerships. It also ensures the mental health, counseling, and health services, and prepares graduates who contribute to society.</p>

                        <h3 class="blue mt-4">Vision</h3>
                        <p class="desc">To be the catalyst for a university experience where every student feels valued, empowered, and prepared to lead with purpose. We envision a campus community that is inclusive, healthy, and globally engaged, where students develop the knowledge, character, and skills to solve complex problems and shape a better future. Students graduate as ethical leaders and change-makers.</p>
                    </div>
                </div>

                <!-- Societies -->
                <div id="societies-content" class="container hidden">
                    <div id="societies" class="content col-lg-11">
                        <h2 class="green-color">Our Vibrant Societies</h2>
                        <p style="text-align:center;">BIIT's student societies bring together passionate students dedicated to excellence, creativity, service, and making a positive impact on campus and beyond.</p>

                        <div class="societies-grid">

                            <!-- BIIT Adventure Society -->
                            <div class="society-card" onclick="openModal('adventureModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-mountain"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Adventure Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Azeem Mushtaq</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Artificial Intelligence Society -->
                            <div class="society-card" onclick="openModal('aiModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-robot"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Artificial Intelligence Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Shafqat Ullah</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Cultural & Festival Society -->
                            <div class="society-card" onclick="openModal('culturalModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-globe"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Cultural & Festival Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Dr. Saeed Iqbal</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Information & Cyber Security Society -->
                            <div class="society-card" onclick="openModal('cyberModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-shield-alt"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Information & Cyber Security Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Muhammad Ahsan</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Debating & Content Writing Society -->
                            <div class="society-card" onclick="openModal('debateModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-comments"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Debating, Content & Literary Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Ms. Roma Pervaiz</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Electronics & DLD Society -->
                            <div class="society-card" onclick="openModal('electronicsModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-microchip"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Electronics & DLD Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mrs. Noor ul Ain</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Environmental & Social Services Society -->
                            <div class="society-card" onclick="openModal('environmentModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-leaf"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Environmental & Social Services Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mrs. Nadia Arif</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Mathematical Society -->
                            <div class="society-card" onclick="openModal('mathModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-calculator"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Mathematical Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Zohaib Sagheer</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Movie Society -->
                            <div class="society-card" onclick="openModal('movieModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-film"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Movie Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Ihtesham Saleem</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Programming & Database Society -->
                            <div class="society-card" onclick="openModal('programmingModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-code"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Programming & Database Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Umar Farooq</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Religious Society -->
                            <div class="society-card" onclick="openModal('religiousModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-mosque"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Religious Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. M. Qasim Shehzad</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Software Engineering Society -->
                            <div class="society-card" onclick="openModal('softwareModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-laptop-code"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Software Engineering Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Ms. Zer Afshan Goher</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Sports & E-Gaming Society -->
                            <div class="society-card" onclick="openModal('sportsModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-trophy"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Sports & E-Gaming Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Rao M. Waseem Ashraf</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Startup Society -->
                            <div class="society-card" onclick="openModal('startupModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-rocket"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Startup Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Nouman Iqbal</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Web Society -->
                            <div class="society-card" onclick="openModal('webModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-laptop-code"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Web Society</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. M Aftab Khan</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                            <!-- BIIT Societies Finance Committee -->
                            <div class="society-card" onclick="openModal('financecommModal')" style="cursor:pointer;">
                                <div class="society-card-icon"><i class="fas fa-money-bill-wave"></i></div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">BIIT Societies Finance Committee</h3>
                                    <p class="society-card-cp"><strong>Chairperson:</strong> Mr. Shahid Rashid</p>
                                    <span class="society-card-link">Learn More <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div id="adventureModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Adventure Society</h2>
                            <button class="modal-close" onclick="closeModal('adventureModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/Adventure.jpg" alt="BIIT Adventure Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">Welcome to the Adventure Society, your gateway to exhilarating outdoor experiences and unforgettable journeys. At our core, we are a passionate community of students and faculty dedicated to exploring the natural world, challenging our limits, and fostering a spirit of camaraderie and adventure.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To be the premier university adventure society, inspiring every student to explore nature, embrace challenges, and become confident, responsible, and environmentally conscious leaders.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To enrich students' lives through outdoor adventures, promoting fitness, teamwork, environmental awareness, and personal development while creating memorable experiences in nature.</p>
                                </div>
                            </div>
                            
                            <div class="modal-section">
                                <h3 class="modal-section-title">What We Do</h3>
                                <ol class="modal-list">
                                    <li><strong>Hiking and Trekking:</strong> From day hikes to multi-day treks, we explore diverse trails and breathtaking landscapes, offering something for everyone, from beginners to seasoned hikers.</li>
                                    <li><strong>Organise Day Trips:</strong> Experience the thrill of discovering remote locations, while learning essential outdoor skills and survival techniques.</li>
                                    <li><strong>Organize BBQ Dinner:</strong> We host a BBQ dinner, filled with delicious food, great company, and unforgettable memories under the stars.</li>
                                </ol>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Events & Adventures</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> One Day Trip to Pipeline Track & Ayubia Moto Tunnel</h4>
                                        <p>In Spring 2024, over three hundred students hiked the scenic pipeline track, visited the historic Ayubia moto tunnel, and toured Saint Mathews Church, bordered by lush green meadows, blending learning with adventure.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> One Day Hiking to Trail 5, Margalla Hills</h4>
                                        <p>In Spring 2024, students set off early for Trail 5, taking in sweeping views of Islamabad, diverse wildlife, and guided insights into the local flora and fauna before reaching a rewarding panoramic summit.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> One Day Trip to Soon Valley</h4>
                                        <p>In Fall 2023, students explored the lush greenery and tranquil lakes of Soon Valley, including Uchhali Lake and the ancient Kabeki Lake, with boat rides and stories of the region's history and ecology.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Chairperson:</strong> Mr. Azeem Mushtaq</li>
                                    <li><strong>President:</strong> Kashan Fayyaz</li>
                                    <li><strong>Vice President (Male):</strong> Tayyaba Kausar</li>
                                    <li><strong>Vice President (Female):</strong> Haris </li>
                                    <li><strong>General Secretary (Boys):</strong>Tallal Kiani</li>
                                    <li><strong>Mentors:</strong>Mrs.Nadia Arif , Mr. Muhammad Mustafa Khattak, Mr. Nadeem Akhtar, Mrs. Beenish Abbasi, Mr. Sohail Adil, Mr. Syed Ali Hussain Rizvi, Mr.Shafqat Ullah, Ms. Farhana Tanveer, Ms. Summrish Ijaz </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="aiModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Artificial Intelligence Society</h2>
                            <button class="modal-close" onclick="closeModal('aiModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/ai.jpg" alt="BIIT Artificial Intelligence Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">We stand at the precipice of an extraordinary era defined by rapid advancements in artificial intelligence. The AI Society was founded in January 2022 to create an inclusive learning environment where students explore the latest technologies and techniques in AI, with a strong focus on ethical considerations and responsible innovation.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">AI has transformed industries, revolutionised communication, and enhanced our capacity to address some of the world's most pressing challenges &mdash; from healthcare to education, agriculture to environmental sustainability. With that power comes responsibility, and the Society is committed to harnessing AI for the benefit of everyone.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Learning Journey & Milestones</h3>
                                <ol class="modal-list">
                                    <li><strong>Seminar on Artificial General Intelligence (AGI):</strong> Introduced students to the importance and everyday use of AI, led by Dr. Sadaf Gull.</li>
                                    <li><strong>Hands-on ML Workshop:</strong> Practical experience with machine learning algorithms using Python.</li>
                                    <li><strong>Month-long ML/DL/NLP/IP Workshop:</strong> Covered the foundational theories of Machine Learning, Deep Learning, Natural Language Processing and Image Processing, supervised by Dr. Hassan Nazir Chaudhary.</li>
                                    <li><strong>Seminar on Quantum Computers & Programming (QCP):</strong> Explored their limitations and future potential.</li>
                                    <li><strong>Generative AI Workshop:</strong> Hands-on training in designing chatbots using different AI techniques.</li>
                                    <li><strong>Seminar on Transformers:</strong> Covered the basics of transformer architecture, uses and applications, led by Mr. Adnan Karamat.</li>
                                </ol>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Founding Chairperson:</strong> Dr. Sadaf Gull</li>
                                    <li><strong>Mentors:</strong> Dr. Jamil Sawar, Dr. Hassan Nazir Chaudhary, Mr. Adnan Karamat</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="culturalModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Cultural & Festival Society</h2>
                            <button class="modal-close" onclick="closeModal('culturalModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/Csociety.jpg" alt="BIIT Cultural & Festival Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Cultural and Festival Society of BIIT is the heartbeat of our campus, bringing together students, faculty, and staff through vibrant events and celebrations. The society is dedicated to showcasing the rich cultural diversity of our students and fostering a sense of community and inclusivity.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">Our vision is to build a vibrant and inclusive university community where every student feels empowered to express, explore, and celebrate their cultural identity and creativity. We aspire to become a platform that brings students together through diversity, unity, and shared experiences. We envision a community where talent is encouraged, creativity is celebrated, and cultural values are respected. Through our efforts, we aim to create lasting memories, meaningful connections, and a strong sense of belonging among students. Ultimately, we strive to make our university a place where every culture and talent is valued and celebrated.</p>
                                </div>
                            </div>
                             <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">Our mission is to create a vibrant, inclusive, and diverse platform where students can explore, express, and celebrate their cultural identities, creativity, and talents. We aim to promote cultural awareness, unity, harmony, and mutual respect among students by organizing engaging cultural events, festivals, competitions, and creative activities. Our society is committed to providing every student with equal opportunities to showcase their unique talents and abilities in a supportive and encouraging environment. We strive to develop students' confidence, leadership, teamwork, communication, and organizational skills through active participation in various activities. We also aim to preserve and appreciate our rich cultural heritage while encouraging innovation, creativity, and the exchange of ideas. Through our efforts, we seek to bring students from diverse backgrounds together, strengthen friendships, and create a sense of belonging within the university community. Ultimately, our mission is to make university life more memorable, meaningful, inclusive, and culturally enriching while empowering students to become confident and responsible individuals.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Events & Celebrations</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Annual Gala</h4>
                                        <p>A highlight of the academic year, where students set up food stalls, handmade crafts and games, competing for the best stall awards and sharing their talents with the BIIT community.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Cultural Day</h4>
                                        <p>A celebration of Pakistan's diverse heritage as students from Punjab, Sindh, Khyber Pakhtunkhwa and Balochistan present traditional attire, dances, skits and provincial food and craft stalls, with faculty and the Director visiting each stall to appreciate the students' efforts.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Saeed Iqbal</li>
                                    <li><strong>President:</strong> Muhammad Fawad Ahmad</li>
                                    <li><strong>Vice President:</strong> Wali Muhammad</li>
                                    <li><strong>General Secretary (Boys):</strong> Muhammad Ali Sajid</li>
                                    <li><strong>General Secretary (Girls):</strong> Rabia Mehboob</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="cyberModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Information & Cyber Security Society</h2>
                            <button class="modal-close" onclick="closeModal('cyberModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/Cyber.png" alt="BIIT Information & Cyber Security Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Information & Cyber Security Society at BIIT is a group for students interested in exploring the various aspects of cyber security. Members learn about attacks, build home labs, take part in capture-the-flag ethical hacking challenges, or simply discuss ethical hacking together.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To build a premiere student community that shapes the next generation of ethical cyber leaders, innovators, and defenders of the digital frontier.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To bridge the gap between academic theory and industry practice through hands-on hackathons, CTF (Capture the Flag) competitions, and technical workshops.</p>
                                </div>
                        </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Why Join</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">It's a great opportunity to meet people passionate about cybersecurity while learning about the real-world cyber-attacks organisations face today, through challenges, workshops and seminars by guest speakers.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Forums & Workshops</h3>
                                <ol class="modal-list">
                                    <li><strong>Guest Speaker Talks:</strong> Industry experts and ethical hackers share the latest trends, threats and best practices &mdash; including a seminar, "Training and Practicing Cybersecurity Made Available," by Dr. Muhammad Mudassar Yamin (BIIT alumnus).</li>
                                    <li><strong>Capture the Flag (CTF) Competitions:</strong> Members practice hacking and defensive skills in structured challenges.</li>
                                    <li><strong>Workshops & Training:</strong> Hands-on sessions including "Ethical Hacking Basics" and "Firewall Router Design using pfSense," both led by Shahid Abid.</li>
                                    <li><strong>Cybersecurity Conferences:</strong> Keeping members up to date with industry developments.</li>
                                    <li><strong>Red Team vs Blue Team Exercises:</strong> Simulated attack-and-defence scenarios.</li>
                                    <li><strong>Movie Nights:</strong> Screenings related to cybersecurity themes.</li>
                                    <li><strong>Ethical Hacking Competitions:</strong> Students represented BIIT at an event organised by the Cyber Security Department, FAST University.</li>
                                </ol>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Chairperson:</strong> Mr.Muhammad Ahsan</li>
                                    <li><strong>President:</strong> Ahmed Raza Adnan</li>
                                    <!-- <li><strong>Vice President:</strong> Zargham Abbas</li> -->
                                    <li><strong>General Secretary:</strong> Rumaisa Jalil</li>
                                    <!-- <li><strong>General Secretary (Female):</strong> Ume Tayyaba</li> -->
                                    <!-- <li><strong>Mentors:</strong> Mr.Muhammad Mustafa khattak, Mr.Muhammad Khaild, Mr.Zohaib Sagheer, Mr.Shafqat Ullah, Mr.Shahid Abid, Mr.Ihtesham Saleem</li> -->
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="debateModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Debating,Content  &amp; Literary Society</h2>
                            <button class="modal-close" onclick="closeModal('debateModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/debating.jpg" alt="BIIT Debating & Content Writing Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The BIIT Debating, Content & Literary Society is a platform dedicated to nurturing critical thinking, public speaking, and writing skills among students. Through regular debates on academic, national, and international topics, workshops on debate techniques and argumentation, and participation in inter-university competitions, the society equips its members with the confidence and clarity to become effective communicators and leaders in the field of IT and computer science. Beyond debating, the society also fosters creative expression and strong writing abilities, preparing members for careers in writing, journalism, and related fields.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To establish the BIIT Debating, Content & Literary Society as a leading platform for developing confident, articulate, and skilled communicators, empowering students to excel in debating, public speaking, and writing at national and international levels while shaping the next generation of thoughtful leaders in IT and beyond.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">The BIIT Debating, Content & Literary Society is a premier platform "Where Intellect Meets Expression." Our mission is to empower students to learn to lead with their words by mastering three core pillars: the intellectual bravery of debating, the creative impact of modern content creation, and the rich heritage of the literary arts.

By providing a vibrant space for competitive discourse, engaging storytelling, and poetic expression, we nurture diverse talents and build a community of confident communicators. Driven by our official motto—"Articulating Ideas, Crafting Narratives, Shaping the Future"—we invite you to join our legacy and transform passionate thoughts into visionary leadership.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Events</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Kahuta Law College National Debating Competition</h4>
                                        <p>Represented BIIT in a national-level debating competition, with participation recognized by the host institution.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Kashmir Day Event</h4>
                                        <p>Organized an event to commemorate Kashmir Day, reflecting on the region's history and struggle for self-determination.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> International Student Convention</h4>
                                        <p>Participated in both debating and content writing competitions, representing BIIT at the convention.</p>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Upcoming Events</h3>
                                <p class="modal-text">To continue building a strong culture of debate and literary expression, the society is planning the following:</p>
                                <div class="events-highlight">
                                    <div class="sports-events">
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-feather-alt"></i>
                                                <h5>Literary League 2026</h5>
                                                <p>An upcoming competition featuring poetry, debating, and content writing events.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Achievements</h3>
                                <p class="modal-text">As a newly established society, achievements are yet to come &mdash; the team looks forward to building a strong track record starting with Literary League 2026 and future competitions.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Chairperson:</strong> MS. Roma Pervaiz</li>
                                    <li><strong>President:</strong> Mah Noor</li>
                                    <li><strong>Vice President:</strong> Zargham Abbas</li>
                                    <li><strong>General Secretary (Male):</strong> Muhammad Habib Baigh</li>
                                    <li><strong>General Secretary (Female):</strong> Ume Tayyaba</li>
                                    <li><strong>Mentors:</strong> Mr.Muhammad Mustafa khattak, Mr.Muhammad Khaild, Mr.Zohaib Sagheer, Mr.Shafqat Ullah, Mr.Shahid Abid, Mr.Ihtesham Saleem</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="electronicsModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">BIIT Electronics & DLD Society</h2>
                            <button class="modal-close" onclick="closeModal('electronicsModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/about/DLD31.jpg" alt="BIIT Electronics & DLD Society" class="modal-image">
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The BIIT Electronics & DLD Society is a student-driven community at BIIT, dedicated to fostering passion for Digital Logic Design (DLD) and related electronics technologies. It provides a platform for students and professionals to enhance their knowledge and skills through workshops, seminars, and hands-on projects, while encouraging innovative research and problem-solving in the field.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">To foster a community of learners and innovators passionate about digital logic design and related technologies, providing a platform for students and professionals to enhance their knowledge and skills through workshops, seminars, and hands-on projects, while encouraging innovative research and problem-solving.</p>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">To become a leading and transformative force in digital logic design, establishing the DLD Society as a premier centre of excellence for digital logic design education and research, recognised globally for its contributions to the field.</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Events</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> DLD Project Exhibition &mdash; Fall 2023</h4>
                                        <p>(10th January, 2024 | BIIT Round Stairs)<br>An annual showcase dedicated to presenting innovative projects in Digital Logic Design, bringing together students, faculty, and technology enthusiasts to celebrate and explore advancements in digital electronics and logic design.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> DLD Project Exhibition &mdash; Spring 2024</h4>
                                        <p>(14th June, 2024 | BIIT Round Stairs)<br>The second edition of our flagship exhibition, featuring advanced DLD projects and wider participation from students and faculty. The event provided a platform for knowledge sharing, project demonstrations, and interactive sessions.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> DLD Circuit Designing &amp; Quiz Competition</h4>
                                        <p>(7th November, 2025 | BIIT)<br>A competitive event featuring both a practical circuit designing challenge and a theoretical quiz competition. The event tested students' technical skills, problem-solving abilities, and conceptual knowledge in digital logic design, encouraging innovation and healthy competition among participants.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> DLD Project Exhibition</h4>
                                        <p>(22nd December, 2025 | BIIT)<br>A grand exhibition showcasing the most innovative and creative projects in Digital Logic Design by students. The event attracted a large audience of students, faculty, and technology enthusiasts, providing a platform for learning, networking, and celebrating technological advancements.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> DLD Exhibition Prize Distribution Ceremony</h4>
                                        <p>(2nd February, 2026 | BIIT)<br>A ceremony held to recognize and reward outstanding projects and contributions from the DLD Exhibition. Winners were honored with prizes and certificates, motivating students to pursue excellence and innovation in their academic and project work.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Circuit Designing Competition</h4>
                                        <p>(9th March, 2026 | BIIT)<br>A practical competition that challenged students to apply their theoretical knowledge to real-world circuit design problems. The event fostered creativity, problem-solving, and technical proficiency among participants.</p>
                                    </div>
                                    <div class="main-event">
                                        <h4><i class="fas fa-star"></i> Team Lunch &amp; Appreciation Event</h4>
                                        <p>(8th January, 2026 | BIIT)<br>A social gathering organized to appreciate and celebrate the efforts of society members. It served as a platform for bonding, networking, and strengthening teamwork among the executive body and participants.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Purpose of the Exhibition</h3>
                                <ol class="modal-list">
                                    <li><strong>Knowledge Sharing:</strong> Facilitates the exchange of ideas among students, faculty, and industry professionals.</li>
                                    <li><strong>Encouragement &amp; Recognition:</strong> Recognises and rewards outstanding projects in digital logic design.</li>
                                    <li><strong>Educational Outreach:</strong> Educates attendees on the latest trends, technologies, and applications through demonstrations and interactive sessions.</li>
                                </ol>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Membership &amp; Benefits</h3>
                                <ol class="modal-list">
                                    <li>Membership desks are set up at the BIIT Main Gate at the start of every Spring/Fall semester.</li>
                                    <li><strong>Educational Enhancement:</strong> Exclusive workshops, seminars and guest lectures from industry leaders and academicians.</li>
                                    <li><strong>Hands-on Experience:</strong> Project development, competitions, and access to well-equipped labs.</li>
                                    <li><strong>Career Advancement:</strong> Resume-building opportunities, mentorship, and career guidance.</li>
                                    <li><strong>Recognition &amp; Awards:</strong> Competitions, hackathons, and certificates for participation.</li>
                                    <li><strong>Resource Access:</strong> Learning materials, research papers, and specialised software tools.</li>
                                    <li><strong>Leadership Opportunities:</strong> Roles in organising events, leading project teams, and managing workshops.</li>
                                </ol>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ul class="modal-list">
                                    <li><strong>Society Cp:</strong> Ms. Noor ul Ain</li>
                                    <li><strong>Mentors:</strong> Mr. Ali Bin Tahir, Mr. Hamza Sakhi, Ms. Purwa Tariq</li>
                                    <li><strong>President:</strong> Hamza Ramzan</li>
                                    <li><strong>Co President:</strong> Muhammad Haris Khan Yousifi</li>
                                    <li><strong>General Secretary:</strong> Mehak Fatima</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="environmentModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Environmental & Social Services Society</h2>
                        <button class="modal-close" onclick="closeModal('environmentModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/Environmental1.jpg" alt="BIIT Environmental & Social Services Society" class="modal-image" style="object-position: center 5%;">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">At BIIT, we are committed to fostering a healthy environment and supporting our community through impactful events and activities. The Environmental and Social Services Society promotes awareness, education, and positive action, believing that together we can create a thriving society that benefits everyone.</p>
                        </div>
                        
                        <div class="modal-section">
                            <h3 class="modal-section-title">Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">An institutional community that is environmentally responsible, socially aware, and actively committed to building a healthier, safer, and more compassionate society.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission</h3>
                            <p class="modal-text">The Environmental and Social Services Society is dedicated to building a responsible and compassionate institutional community. We promote environmental sustainability through plantation drives, waste management, and garbage collection initiatives. We raise social awareness through peaceful walks for anti-drug advocacy, Pink Ribbon Day seminars, and health campaigns. We also strengthen community safety by organizing 1122 rescue training sessions for students. Our goal is to empower students with civic responsibility, leadership, and service values, enabling them to contribute to a healthier environment and a more aware, caring society through meaningful action and engagement.</p>
                        </div>

                        <div class="modal-section">
                            <h3 class="modal-section-title">Events & Initiatives</h3>
                            <div class="events-highlight">
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Training with the 1122 Rescue Team</h4>
                                    <p>Hands-on training in emergency response and first aid, preparing students to keep themselves and others safe in critical situations.</p>
                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Awareness Campaigns</h4>
                                    <p>Campaigns marking World Cancer Day, World Earth Day, Water Preservation Day, and Anti-Drug Day, educating the community on prevention, conservation, and healthy, drug-free lifestyles.</p>
                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Serving Society</h4>
                                    <p>Daily distribution of lunch boxes and iftar boxes to students and the general public throughout the year, providing nutritious meals to those in need.</p>
                                </div>
                                <div class="modal-section">
                            <h3 class="modal-section-title">Achievements</h3>
                            <ol class="modal-list">
                                <li><strong>Rescue 1122 Basic Life Support (BLS) Training:</strong> One of the society's most notable achievements is the successful organization of a Rescue 1122 Basic Life Support (BLS) Training Session. Attended by a large number of students, the training provided practical knowledge of first aid, emergency response, and life-saving techniques, preparing participants to respond effectively during emergencies.</li>
                                <li><strong>Health Awareness Initiatives:</strong> The society actively promotes public health awareness by organizing educational seminars and campaigns. On Pink Ribbon Day, a special seminar was conducted for female students to raise awareness about breast cancer, highlighting the importance of early diagnosis, regular screening, and preventive healthcare.</li>
                                <li><strong>Drug Awareness Campaign:</strong> To support a healthy and drug-free society, the society launched the campaign "Drugs are the Termite of Our Society." As part of this initiative, a Peace Walk was organized to mark the International Day Against Drug Abuse. The event was conducted in collaboration with the Police Department and Rescue 1122, encouraging students to reject drug abuse and become responsible members of society.</li>
                                <li><strong>Environmental Conservation Activities:</strong> Environmental protection remains one of the society's primary objectives. Under the Clean Pakistan, Green Pakistan campaign, students participated in educational visits and cleanliness drives by collecting litter from public places and promoting responsible waste management. The society also organized a plantation drive at Mushkpuri Top, where students planted trees and learned about the importance of afforestation, biodiversity, and environmental conservation.Environmental protection remains one of the society's primary objectives. Under the Clean Pakistan, Green Pakistan campaign, students participated in educational visits and cleanliness drives by collecting litter from public places and promoting responsible waste management. The society also organized a plantation drive at Mushkpuri Top, where students planted trees and learned about the importance of afforestation, biodiversity, and environmental conservation.</li>
                                <li><strong>Disability Awareness and Community Outreach:</strong>On the International Day of Persons with Disabilities, the society arranged a visit to a special education school for children with disabilities. Students interacted with the children, learned about their daily challenges, and developed greater empathy, respect, and understanding of the importance of an inclusive society.</li>
                                <li><strong>International Labour Day Visit:</strong>To raise awareness about workers' rights and the dignity of labor, the society organized an educational visit to a construction site on International Labour Day. Students observed the working conditions of laborers, gained first-hand knowledge of the challenges they face, and developed a deeper appreciation for their dedication and contribution to national development.</li>
                                <li><strong>Student Development and Community Engagement:</strong>Through its diverse programs and activities, the BIIT Environmental and Social Services Society provides students with opportunities to develop leadership, teamwork, communication, and social responsibility. By engaging in environmental campaigns, health awareness initiatives, and community service projects, students become active contributors to society while gaining valuable life experiences.</li>
                            </ol>
                        </div>
                                <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body</h3>
                            <ol class="modal-list">
                                <!-- <li><strong>Visionary:</strong> Director BIIT, Dr. Muhammad Jamil Sawar</li> -->
                                <li><strong>Chairperson:</strong> Mrs. Nadia Arif</li>
                                <li><strong>President:</strong> Abdullah Ibrahim</li>
                                <li><strong>Vice President:</strong>Malik Umer Hassan Awan (Boys)</li>
                                <li><strong>Vice President:</strong>Areeba Bibi (Girls)</li>
                                <li><strong>Team Leader</strong>Hafiz Arif Satti (Blood Donation) </li>
                                <li><strong>Mentors:</strong> Mr.Adeel sohail, Mr.Nadeem Akhtar, Mr.Syed Ali Hussain Rizvi, Ms.Rubab Fatima, Ms.Sana liaqat, Ms.Hina Afzal, Ms.Laiba Zafar</li>
                            </ol>
                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="mathModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Mathematical Society</h2>
                        <button class="modal-close" onclick="closeModal('mathModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/Math.jpg" alt="BIIT Mathematical Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The BIIT Mathematical Society was created in 2022, inspired by the vision of BIIT's Director, Professor Dr. Muhammad Jamil Sawar, to connect Mathematics with Computer Science, and established under the guidance of Dr. Muhammad Zeeshan Muzaffar. The society helps students understand and appreciate mathematics, especially its importance in computer science, AI, and software engineering, through workshops, seminars, and Mathematical Riddles competitions each semester.</p>
                        </div>
                        <div class="modal-section">
    <h3 class="modal-section-title">Vision</h3>
    <div class="highlight-box">
        <p class="modal-text" style="margin-bottom:0;">
            To cultivate a vibrant community of mathematical thinkers, innovators, and problem-solvers at BIIT by promoting excellence in mathematics, fostering analytical reasoning, and inspiring students to apply mathematical knowledge to real-world challenges and technological advancements.
        </p>
    </div>
</div>

<div class="modal-section">
    <h3 class="modal-section-title">Mission</h3>
    <p class="modal-text">
        The <strong>BIIT Mathematical Society</strong> is dedicated to advancing the appreciation and understanding of mathematics through academic, professional, and extracurricular activities. We aim to:
    </p>

    <ul class="modal-text" style="padding-left: 20px; margin-top: 10px;">
        <li>Promote mathematical excellence through seminars, workshops, competitions, and research initiatives.</li>
        <li>Encourage critical thinking, logical reasoning, and problem-solving skills among students.</li>
        <li>Bridge the gap between theoretical mathematics and its practical applications in computing, data science, artificial intelligence, engineering, and industry.</li>
        <li>Foster collaboration among students, faculty, and professionals to create a supportive learning environment.</li>
        <li>Inspire innovation, leadership, and lifelong learning while preparing students to contribute meaningfully to academia, industry, and society.</li>
    </ul>
</div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Objectives</h3>
                            <ol class="modal-list">
                                <li>Help students deeply understand and appreciate mathematics, showing its importance in computer science, artificial intelligence, and software engineering.</li>
                                <li>Bridge the gap between theoretical mathematics and practical applications through hands-on learning, problem-solving, and real-world exposure.</li>
                                <li>Build critical thinking and problem-solving skills through activities like Mathematical Riddles competitions, preparing students for careers in the IT industry.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Membership</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">Membership opens during the first two weeks of the Spring and Fall semesters for anyone interested in learning how mathematics strengthens their understanding of computer science.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Events</h3>
                            <div class="events-highlight">

                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Quiz Competition</h4>
                                    <p>An engaging mathematics quiz competition was organized to enhance students' analytical thinking, problem-solving abilities, and mathematical knowledge through healthy academic competition.</p>
                                </div>

                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Seminar on "Implementation of Regression Analysis for Computer Scientists"</h4>
                                    <p>The seminar explored the practical applications of regression analysis in computer science, highlighting its significance in data analysis, predictive modeling, and machine learning.</p>
                                </div>

                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Seminar on "Principal Component Analysis: An Application of Linear Algebra"</h4>
                                    <p>Students gained valuable insights into Principal Component Analysis (PCA), learning how concepts of linear algebra are applied in dimensionality reduction, data visualization, and artificial intelligence.</p>
                                </div>

                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Workshop on "Game Theory and Cryptography"</h4>
                                    <p>An interactive workshop introduced participants to the fundamentals of game theory and cryptography, demonstrating their applications in cybersecurity, strategic decision-making, and secure communication systems.</p>
                                </div>

                            </div>
                        </div>
                        <div class="modal-section">
    <h3 class="modal-section-title">Executive Body</h3>
    <ol class="modal-list">
        <li><strong>Chairperson:</strong>Mr.Zohaib Sagheer </li>
        <li><strong>President:</strong> Shariq Saeed</li>
        <li><strong>Vice President:</strong> Qazi Huzaifa</li>
        <li><strong>General Secretary:</strong> Muhammad Awais</li>
        <li><strong>Girls General Secretary:</strong> Ume Tayyaba</li>
        <li><strong>Member:</strong> Saim Iftikhar</li>
        <li><strong>Member:</strong> Zohaib Akhtar</li>
        <li><strong>Mentors:</strong> Mr.Muhammad Qasim Shehzad, Mr.Muhammad Irfan, Mr.Daniyal Chohan, Ms. Mailah Tariq</li>
    </ol>
</div>
                    </div>
                </div>
            </div>

            <div id="movieModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Movie Society</h2>
                        <button class="modal-close" onclick="closeModal('movieModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/movie.jpg" alt="BIIT Movie Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The BIIT Movie Society is a dynamic community dedicated to fostering creativity, innovation, and learning through the magic of cinema &mdash; from filmmaking and storytelling to sci-fi films that explore emerging technology and enhance English language proficiency.</p>
                        </div>
                        <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">​To serve as an innovative bridge between cinematic storytelling and modern technology, empowering students to explore the intersection of narrative art, digital media, and artificial intelligence. We aspire to cultivate a forward-thinking creative community where future tech leaders leverage visual literacy, digital tools, and computational creativity to reshape how stories are told, analyzed, and experienced.</p>
                                </div>
                        </div>
                        <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text" style="margin-bottom:0;">​The BIIT Movie Society is dedicated to promoting film culture by hosting curated screenings, critical discussions, and interactive workshops. Our goal is to provide students with a collaborative platform to appreciate global and local cinema, analyze visual narratives, and develop practical media production skills, enriching campus life through the power of cinematic storytelling. ​Moreover, the BIIT Movie Society is dedicated to enriching campus life by exploring cinema through both artistic and technological lenses. We aim to inspire technical innovation while fostering critical thinking, cultural appreciation, and creative collaboration.</p>
                                </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Events</h3>
                            <div class="events-highlight">
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Short Video Competition on Palestine (Spring 2024)</h4>
                                    <p>Students created impactful 2-minute videos on Palestine's current affairs, honing storytelling, scripting and video production skills while raising awareness and fostering empathy.</p>
                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Movie Evening</h4>
                                    <p>Students gathered for a screening of a popular movie followed by dinner &mdash; a relaxed, enjoyable evening of entertainment and community bonding.</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong>Mr.Ihtesham Saleem</li>
                                <li><strong>President:</strong> </li>
                                <li><strong>Vice President:</strong> </li>
                                <li><strong>General Secretary:</strong> </li>
                                <li><strong>General Secretary:</strong></li>
                                <li><strong>Mentors:</strong> Mr.Afrasiab Kaikoabad, Ms.Sumayya Rashid, Ms.Sammrish Ijaz, Mr. Syed Ali Hussain Rizvi </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div id="programmingModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Programming & Database Society</h2>
                        <button class="modal-close" onclick="closeModal('programmingModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/about/PSociety.png" alt="BIIT Programming & Database Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The Programming and DB Society (PS) is the official student-led technical society of BIIT, established in 2021. It serves as a platform where students enhance their technical knowledge, practical skills, and leadership abilities beyond the classroom. Through competitions, workshops, seminars, industrial visits, and collaborations with industry and developer communities, PS prepares students for academic excellence and professional careers.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">To be a platform where students can learn, collaborate, and contribute in programming and database technologies, promoting innovation and teamwork among students.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission</h3>
                            <ol class="modal-list">
                                <li>To provide opportunities for students to contribute through projects, workshops, and technical events.</li>
                                <li>To encourage learning and knowledge sharing in programming and databases.</li>
                                <li>To help students develop skills for their studies and future careers.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Major Events</h3>
                            <div class="events-highlight">
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> TechFest &mdash; Scavenger Hunt (Flagship Event)</h4>
                                    <p>Our signature event designed to test students' logical thinking, teamwork, problem-solving, and programming skills through multiple challenging stages.</p>
                                </div>
                                <div class="sports-events">
                                    <h4><i class="fas fa-trophy"></i> TechFest Competitions</h4>
                                    <div class="sports-grid">
                                        <div class="sport-item">
                                            <i class="fas fa-database"></i>
                                            <h5>Database Competition</h5>
                                            <p>A technical competition focused on SQL, database design, normalisation, and query optimisation.</p>
                                        </div>
                                        <div class="sport-item">
                                            <i class="fas fa-mobile-alt"></i>
                                            <h5>App Development Competition</h5>
                                            <p>Students design and develop innovative applications while applying UI/UX principles and software development practices.</p>
                                        </div>
                                        <div class="sport-item">
                                            <i class="fas fa-laptop-code"></i>
                                            <h5>Coding Competition</h5>
                                            <p>Competitive programming event that enhances coding efficiency, algorithms, data structures, and problem-solving abilities.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Seminars & Hands-on Workshops</h3>
                            <p class="modal-text">Programming Society regularly organises seminars and workshops that give students practical exposure to current technologies, development practices, and industry expectations, including:</p>
                            <ol class="modal-list">
                                <li>Industry expert seminars</li>
                                <li>Hands-on technical workshops</li>
                                <li>Career guidance sessions</li>
                                <li>Emerging technology sessions</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Industrial Visits</h3>
                            <p class="modal-text">To bridge the gap between academia and industry, Programming Society has organised educational visits to leading software companies, including Telenor and DPL, allowing students to experience real software development environments, corporate culture, modern technologies, and professional workflows.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Collaborations</h3>
                            <p class="modal-text">Programming Society actively collaborates with technology communities such as Google Developer Groups (GDG) to provide learning opportunities for students, including:</p>
                            <ol class="modal-list">
                                <li>Technical workshops</li>
                                <li>Developer sessions</li>
                                <li>Community events</li>
                                <li>Hands-on learning experiences</li>
                                <li>Industry networking opportunities</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Achievements</h3>
                            <ol class="modal-list">
                                <li><strong>6th International Student Convention & Expo:</strong> 1st Position &amp; 3rd Position &mdash; Speed Programming Competition.</li>
                                <li>Regular student participation in prestigious national events such as NASCON, DevCon, Technology Fellowships, and other national conferences, competitions, and developer events.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body</h3>
                            <ol class="modal-list">
                                <li><strong>Visionary:</strong> Director BIIT, Dr. Muhammad Jamil Sawar</li>
                                <li><strong>Chairperson:</strong> Mr. Umar Farooq</li>
                                <li><strong>President:</strong> Syed Ali Hassan</li>
                                <li><strong>Vice President:</strong> Muhammad Irtaza</li>
                                <li><strong>General Secretary:</strong> Muhammad Fasih</li>
                                <li><strong>General Secretary:</strong> Hina Fatima</li>
                                <li><strong>Mentors:</strong> Dr. Munir Ahmed, Dr. Naseer Ahmed Sajid, Dr. Ayesha Manzoor, Mr. Muhammad Nauman Iqbal, Mr. Zahid Ahmed, Ms. Farhana Tanveer, Ms. Zahida, Ms. Iqra Sarwar, Ms. Sadia Murtaza</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div id="religiousModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Religious Society</h2>
                        <button class="modal-close" onclick="closeModal('religiousModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/religious1.jpg" alt="BIIT Religious Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The Religious Society at BIIT is dedicated to fostering an environment that promotes religious education, spiritual growth, and ethical conduct among its members, through lectures, seminars, and discussions that deepen students' understanding of their faith.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission & Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">To provide a comprehensive platform for students to deepen their understanding of faith through engaging lectures, enlightening seminars, and thought-provoking discussions led by knowledgeable speakers and scholars.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">What We Do</h3>
                            <ol class="modal-list">
                                <li><strong>Religious Events & Celebrations:</strong> Organised throughout the academic year to enhance participation and build a strong sense of community.</li>
                                <li><strong>Encouraging Ethical Behaviour:</strong> Guidance and resources that help students align their actions with the moral values of their faith.</li>
                                <li><strong>Interfaith Dialogue & Inclusivity:</strong> Events that bring students from different religious traditions together for meaningful conversation, mutual respect, and a harmonious campus atmosphere.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body (2026&ndash;2027)</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Mr. Muhammad Qasim Shahzad</li>
                                <li><strong>President:</strong> Usman Khan</li>
                                <li><strong>Vice President:</strong> Irtaza</li>
                                <li><strong>Mentors:</strong> Dr.Muhammad Zeeshan Muzaffar, Mr.Shafiq Gondal, Mr. Muhammad Mustafa Khattak, Mr. Qari Abdul Hameed, Mrs. Zahida Khalid, Ms.Hina Afzal, Ms.Sana Liaqat, Ms.Ribab Fatima, Ms.Laiba Zafar, Mr. Muhammad Amir Abbas </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div id="softwareModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Software Engineering Society</h2>
                        <button class="modal-close" onclick="closeModal('softwareModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/about/se.png" alt="BIIT Software Engineering Society" class="modal-image">
                        </div>
                        <div class="modal-section">
    <h3 class="modal-section-title">Introduction</h3>
    <p class="modal-text">
        The <strong>Software Engineering Society (SES)</strong> at BIIT is a student-led community dedicated to promoting innovation, technical excellence, and professional development among aspiring software engineers. The society provides a platform for students to enhance their knowledge through workshops, seminars, coding competitions, hackathons, and industry interactions. By fostering collaboration, creativity, and continuous learning, the Software Engineering Society bridges the gap between academic concepts and real-world software development, preparing students to become skilled, ethical, and industry-ready professionals.
    </p>
</div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission & Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">The BIIT Software Engineering Society is dedicated to nurturing a vibrant and inclusive community that bridges academic theory and real-world practice &mdash; providing hands-on learning, industry engagement, and collaborative innovation to prepare visionary leaders for the global technology landscape.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Key Objectives</h3>
                            <ol class="modal-list">
                                <li>Empower through hands-on learning</li>
                                <li>Strengthen industry connections</li>
                                <li>Drive collaborative innovation</li>
                                <li>Foster joint research and development</li>
                                <li>Uphold professional and ethical standards</li>
                                <li>Cultivate leadership and community spirit</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Highlights from Recent Semesters</h3>
                            <ol class="modal-list">
                                <li><strong>In-Depth Exploration:</strong> Automate with Selenium Seminar</li>
                                <li><strong>Mastering DevOps:</strong> Seamlessly bridging development and operations</li>
                                <li><strong>Creative Excellence:</strong> Design mastery with Figma workshop</li>
                                <li><strong>Advanced IT Solutions:</strong> ServiceNow masterclass on ITSM and automation</li>
                                <li><strong>Celebrating Success:</strong> ServiceNow Achievers certificate awards ceremony</li>
                                <li><strong>Efficient Workflows:</strong> Kanban in Action seminar</li>
                                <li><strong>Innovative Journey:</strong> Digital Excellence seminar, from design to entrepreneurship</li>
                            </ol>
                        </div>

                        <div class="modal-section">
                            <h3 class="modal-section-title">Members</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Ms. Zer Afshan Gohar</li>
                                <li><strong>President:</strong> Ali Ibrar</li>
                                <li><strong>Vice President:</strong> Muhammad Ashir</li>
                                <li><strong>General Secretary:</strong> Zia-un-Noor</li>
                                <li><strong>Member:</strong> Dr. Irum Ilyas</li>
                                <li><strong>Member:</strong> Mrs. Tayyaba Baseer</li>
                                <li><strong>Member:</strong> Ms. Mona Shafqat</li>
                                <li><strong>Member:</strong> Ms. Haleema Sagheer</li>
                            </ol>
                        </div>


                    </div>
                </div>
            </div>

            <div id="sportsModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Sports & E-Gaming Society</h2>
                        <button class="modal-close" onclick="closeModal('sportsModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/cricket.jpg" alt="BIIT Sports & E-Gaming Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The Sports Society of BIIT fosters a vibrant and dynamic sports culture on campus, promoting physical fitness, teamwork, and sportsmanship through a diverse range of sports and recreational activities for every skill level.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Vison</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">Empowering students through sports, leadership, and competitive excellence.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">BIIT Sports Society is committed to promoting a vibrant sports culture at the Barani Institute of Information Technology by organizing inclusive and competitive events such as Cricket T-10 League, Futsal League, Snooker, Table Tennis, Ludo, Chess, Tug of War, Races, Badminton, and other athletic activities. The society aims to develop students’ physical fitness, leadership, sportsmanship, and teamwork while identifying and supporting talented athletes to represent BIIT in competitions hosted by universities and sports organizations across the country.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Activities</h3>
                            <ol class="modal-list">
                                <li><strong>Inter-BIIT Sports Competitions:</strong> Cricket, Table Tennis, Futsal, Tug of War, Race, Arm Wrestling, Volleyball, Chess, Snooker, and Badminton.</li>
                                <li><strong>Sports Week:</strong> A week-long, highly anticipated event featuring a wide range of athletic competitions.</li>
                                <li><strong>Workshops & Training Sessions:</strong> Professional coaches enhance the skills of student athletes.</li>
                                <li><strong>Friendly Matches:</strong> With teams from other universities and colleges to build camaraderie.</li>
                                <li><strong>Fitness Programs:</strong> Regular sessions encouraging a healthy, active lifestyle.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Achievements</h3>
                            <ol class="modal-list">
                                <li><strong>Championship Titles:</strong> Inter-university wins in Cricket, Table Tennis, Futsal, Race, Chess, and Badminton.</li>
                                <li><strong>Individual Awards:</strong> Recognition for outstanding student performance across sports.</li>
                                <li><strong>Infrastructure Development:</strong> Upgraded courts and gym equipment for a better training environment.</li>
                            </ol>
                        </div>

                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body (2025&ndash;2026)</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Mr.Rao Muhammad Waseem Ashraf</li>
                                <li><strong>President:</strong>Rehan Shakeel </li>
                                <li><strong>Vice President:</strong> Ihtesham Shifa </li>
                                <li><strong>Female Vice President:</strong> Ihtesham Shifa </li>
                                <li><strong>General Secretary:</strong>Reham Shahid Abbasi</li>
                                <li><strong>Mentors:</strong> Dr.Naseer Sajjid, Mr.Adeel Sohail, Mr.Afrasiab Kaikobad, Mr.Muhmmad hamza Sakhi, Mr.Muhammad Irfan, Mr.Syed Ali hussan Rizvi, Mr.Muhammad Amir Abbas </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div id="webModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Web Society</h2>
                        <button class="modal-close" onclick="closeModal('webModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/WebSociety.jpg" alt="BIIT Web Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The BIIT Web Society is a student-led academic society dedicated to promoting knowledge, innovation, and practical skills in modern web technologies. The society provides students with opportunities to enhance their technical expertise through workshops, seminars, competitions, collaborative projects, and industry-oriented learning activities. By fostering creativity, teamwork, and problem-solving skills, the Web Society aims to prepare students for successful careers in web development and software engineering.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">To create a lively and inclusive community where students and faculty come together to explore and advance web technologies, staying current with industry trends through engaging workshops, insightful seminars, and exciting web competitions.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">The mission of the BIIT Web Society is to promote learning and innovation in web technologies by providing students with practical exposure to modern web development tools, frameworks, and industry practices. The society aims to enhance students' technical and creative abilities through workshops, coding competitions, collaborative projects, and knowledge-sharing sessions, while fostering a community of aspiring web developers committed to continuous learning and professional growth.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Workshops</h3>
                            <ol class="modal-list">
                                <li>Freelancing Workshop</li>
                                <li>WordPress Training Workshop</li>
                                <li>MERN Stack Workshop</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Seminars</h3>
                            <ol class="modal-list">
                                <li>Blogging Seminar &mdash; Part I</li>
                                <li>Blogging Seminar &mdash; Part II</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Activities</h3>
                            <div class="events-highlight">
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Web Competition &mdash; BIIT TechFest</h4>
                                    <p>Successfully organised during BIIT TechFest, giving students an opportunity to demonstrate their creativity, technical expertise, and problem-solving abilities in web development.</p>
                                </div>
                            </div>
                            <ol class="modal-list">
                                <li>Conducted technical guidance and mentoring sessions for students interested in frontend and full-stack web development.</li>
                                <li>Organised collaborative activities aimed at enhancing programming, UI/UX design, and modern web application development skills.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Upcoming Events</h3>
                            <p class="modal-text">To continue promoting hands-on learning and industry-relevant skills, the Web Society is planning the following workshops:</p>
                            <div class="events-highlight">
                                <div class="sports-events">
                                    <div class="sports-grid">
                                        <div class="sport-item">
                                            <i class="fab fa-angular"></i>
                                            <h5>Angular and JavaScript Workshop</h5>
                                            <p>Covering modern frontend development, component-based architecture, and best practices in JavaScript and Angular.</p>
                                        </div>
                                        <div class="sport-item">
                                            <i class="fab fa-laravel"></i>
                                            <h5>PHP Laravel Workshop</h5>
                                            <p>Introducing students to Laravel framework fundamentals, MVC architecture, routing, authentication, and full-stack web application development.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="modal-text" style="margin-top:20px;">Additional technical sessions, coding activities, and community engagement events will be announced throughout the academic year.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Achievements</h3>
                            <ol class="modal-list">
                                <li>Successfully organised the Web Competition during BIIT TechFest, promoting competitive learning and innovation in web technologies.</li>
                                <li>Provided students with practical learning opportunities through technical workshops and mentoring activities.</li>
                                <li>Contributed to developing students' professional skills by creating an environment that supports collaboration, knowledge sharing, and continuous learning.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body (2025&ndash;2026)</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Muhammad Aftab Khan</li>
                                <li><strong>President:</strong> Saad Rehman</li>
                                <li><strong>Vice President:</strong> Syed Saad Hassan</li>
                                <li><strong>General Secretary:</strong> Muhammad Ramzan</li>
                                <li><strong>Mentors:</strong> Mr. Amir Rasheed, Ms. Iqra Ijaz, Ms.Mailah Tariq, Mr.Rizwan Siddique</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

         <div id="startupModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Startup Society</h2>
                        <button class="modal-close" onclick="closeModal('startupModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-container">
                            <img src="assets/img/FYP.jpg" alt="BIIT Startup Society" class="modal-image">
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The BIIT Startup Society is a student-led organization committed to fostering innovation, entrepreneurship, and leadership among students. It is a community where students, innovators, and aspiring entrepreneurs come together to share ideas, learn new skills, and turn their creative ideas into real businesses &mdash; through mentorship, workshops, networking opportunities, and access to resources.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Vision</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">To establish BIIT Startup Society as a leading university entrepreneurship community that inspires innovation, nurtures startup talent, and connects students with industry, investors, and the broader startup ecosystem to create sustainable impact.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Mission</h3>
                            <p class="modal-text">To cultivate a vibrant entrepreneurial ecosystem at Barani Institute of Information Technology (BIIT) by empowering students with the knowledge, skills, mentorship, and opportunities needed to innovate, solve real-world problems, and transform ideas into impactful startups. Through workshops, competitions, networking events, and industry collaborations, the BIIT Startup Society strives to inspire the next generation of entrepreneurs and technology leaders.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">What We Do</h3>
                            <ol class="modal-list">
                                <li><strong>Seminars & Workshops:</strong> Sessions on startups, success stories, and financial models to build practical entrepreneurial knowledge.</li>
                                <li><strong>Startup Competitions:</strong> Students pitch innovative ideas; winners receive funding, mentorship, and resources to bring their ideas to life.</li>
                                <li><strong>Incubation Center:</strong> A dedicated space, tools, and guidance for students to develop business ideas and gain hands-on experience.</li>
                                <li><strong>Networking & Talk Sessions:</strong> Interactive sessions connecting students, faculty, and experienced entrepreneurs for mentorship and collaboration.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Recent Activities</h3>
                            <div class="events-highlight">
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Foundations of Startups for Students</h4>
                                    <p>Introductory seminar covering entrepreneurship, startup lifecycle, business models, and idea validation.</p>
                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Startup Awareness Campaign</h4>
                                    <p>A campus initiative promoting entrepreneurship among students.</p>

                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Networking Sessions</h4>
                                    <p>Informal meetups connecting students with entrepreneurs and professionals.</p>
                                </div>
                                <div class="main-event">
                                    <h4><i class="fas fa-star"></i> Team Formation Activities</h4>
                                    <p>Encouraging interdisciplinary collaboration for startup development.</p>
                                </div>
                            </div>

                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Upcoming Events</h3>
                            <p class="modal-text">To continue building a strong entrepreneurship culture at BIIT, the Startup Society is planning the following:</p>
                            <div class="events-highlight">
                                <div class="sports-events">
                                    <div class="sports-grid">
                                        <div class="sport-item">
                                            <i class="fas fa-lightbulb"></i>
                                            <h5>BIIT Shark Tank Competition</h5>
                                            <p>Students will pitch innovative business ideas before judges, mentors, and industry experts.</p>
                                        </div>
                                        <div class="sport-item">
                                            <i class="fas fa-rocket"></i>
                                            <h5>Startup Bootcamp</h5>
                                            <p>Intensive training on idea validation, MVP development, branding, marketing, finance, and fundraising.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="modal-text" style="margin-top:20px;">Additional sessions include the <strong>Founder Talk Series</strong> featuring successful entrepreneurs sharing their startup journeys, the <strong>Innovation & Business Idea Challenge</strong> &mdash; a university-wide competition encouraging students to solve real-world problems &mdash; and the <strong>Startup Networking Meetup</strong>, connecting students with incubators, investors, alumni, and startup founders.</p>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Achievements</h3>
                            <ol class="modal-list">
                                <li>Established an active entrepreneurship community at BIIT.</li>
                                <li>Successfully organized startup awareness and educational seminars.</li>
                                <li>Increased student participation in innovation and entrepreneurship activities.</li>
                                <li>Promoted leadership, teamwork, and problem-solving skills among students.</li>
                                <li>Created networking opportunities with entrepreneurs and industry professionals.</li>
                                <li>Encouraged students to pursue startup ideas and participate in entrepreneurship competitions.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Objectives</h3>
                            <ol class="modal-list">
                                <li>Promote entrepreneurship and innovation across BIIT.</li>
                                <li>Develop students' leadership, communication, and business skills.</li>
                                <li>Encourage innovative thinking and problem-solving.</li>
                                <li>Bridge the gap between academia and industry.</li>
                                <li>Connect students with mentors, investors, incubators, and entrepreneurs.</li>
                                <li>Organize workshops, seminars, competitions, hackathons, and networking events.</li>
                                <li>Support students in transforming ideas into successful startups.</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Core Values</h3>
                            <ol class="modal-list">
                                <li>Innovation</li>
                                <li>Leadership</li>
                                <li>Collaboration</li>
                                <li>Integrity</li>
                                <li>Creativity</li>
                                <li>Inclusivity</li>
                                <li>Continuous Learning</li>
                                <li>Community Impact</li>
                            </ol>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Executive Body (2026&ndash;2027)</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Sir Nouman</li>
                                <li><strong>President:</strong> Abdul Wasay</li>
                                <li><strong>Vice President:</strong> M. Ebad</li>
                                <li><strong>General Secretary:</strong> Laiba Javaid</li>
                                <li><strong>Management Head:</strong> Rabia Mehboob</li>
                                <li><strong>Media & Design Lead:</strong> Zargham Abbas</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <div id="financecommModal" class="content-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">BIIT Societies Finance Committee</h2>
                        <button class="modal-close" onclick="closeModal('financecommModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-section">
                            <h3 class="modal-section-title">Introduction</h3>
                            <p class="modal-text">The Societies Finance Committee oversees the Societies Finance Fund &mdash; comprising the extracurricular fee submitted by each enrolled student and any revenue generated by the societies &mdash; reviewing and approving funding requests from all student societies.</p>
                        </div>
                        <div class="modal-section">
    <h3 class="modal-section-title">Vision</h3>
    <div class="highlight-box">
        <p class="modal-text" style="margin-bottom:0;">
            To be the catalyst for a university experience where every student feels valued, empowered, and prepared to lead with purpose. We envision an inclusive, healthy, and globally engaged campus community where students develop the knowledge, character, and skills to solve complex challenges and graduate as ethical leaders and change-makers.
        </p>
    </div>
</div>

<div class="modal-section">
    <h3 class="modal-section-title">Mission</h3>
    <p class="modal-text">
        The Student Affairs Society is committed to empowering students to learn, lead, and serve by fostering wellbeing, inclusion, engagement, and leadership through transformative programs, services, and partnerships. We strive to support students' mental health, provide counseling and wellness services, encourage personal and professional growth, and prepare graduates who make meaningful contributions to society through responsible leadership and community engagement.
    </p>
</div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Learn More</h3>
                            <div class="highlight-box">
                                <p class="modal-text" style="margin-bottom:0;">Full details on fund approval criteria, revenue sharing, audits, and event logistics are available under the "Finance Committee" tab of the Student Affairs page.</p>
                            </div>
                        </div>
                        <div class="modal-section">
                            <h3 class="modal-section-title">Members</h3>
                            <ol class="modal-list">
                                <li><strong>Chairperson:</strong> Mr. Shahid Rashid</li>
                                <li><strong>Member:</strong> Dr. Munir Ahmad</li>
                                <li><strong>Member:</strong> Mr. Taha Sawar</li>
                                <li><strong>Member:</strong> Mr. Muhammad Ayub</li>
                                <li><strong>Member:</strong> Mr. Rao Muhammad Waseem Ashraf</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ============================================ -->
            <!-- STUDENTS WEEK ,Complete from Document -->
            <!-- ============================================ -->
            <div id="students-week-content" class="container hidden">
                <div id="students-week" class="content col-lg-11">
                    <h2 class="green-color">Students Week</h2>

                    <!-- ===== FALL 2025 SCHEDULE ===== -->
                    <div class="schedule-section">
                        <div class="schedule-header">
                            <h3 class="schedule-title">Student Week, Fall 2025</h3>
                            <p class="schedule-subtitle">10th November 2025 to 16th November 2025</p>
                            <p class="schedule-subtitle"><strong>Timing:</strong> 8:00 AM to 5:00 PM</p>
                        </div>

                        <!-- Monday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Monday</h4>
                            <span class="society-name-block">Cultural &amp; Festival Society</span>
                            <ul class="event-list">
                                <li>Gala with food stalls (list will be provided by the Chairperson of the society)</li>
                                <li>Concert by Nehal Naseem</li>
                            </ul>
                        </div>

                        <!-- Tuesday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Tuesday</h4>
                            <span class="society-name-block">Adventure Society</span>
                            <ul class="event-list">
                                <li>Trip Day, Mangla Dam</li>
                            </ul>
                        </div>

                        <!-- Wednesday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Wednesday</h4>
                            <span class="society-name-block">Software Engineering Society</span>
                            <ul class="event-list">
                                <li>Workshop</li>
                            </ul>
                            <span class="society-name-block">Religious Society</span>
                            <ul class="event-list">
                                <li>Quiz Competition (Indoor)</li>
                            </ul>
                            <span class="society-name-block">Web Society</span>
                            <ul class="event-list">
                                <li>Workshop on PHP Laravel, 9:00 AM to 5:00 PM</li>
                            </ul>
                        </div>

                        <!-- Thursday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Thursday</h4>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Sports activities</li>
                            </ul>
                            <span class="society-name-block">Open Slot</span>
                            <ul class="event-list">
                                <li>Seminars and competitions, if any society wants to organize</li>
                            </ul>
                        </div>

                        <!-- Friday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Friday</h4>
                            <span class="society-name-block">Career Services Office</span>
                            <ul class="event-list">
                                <li>Industrial Linkages &amp; Job Placement</li>
                                <li>4th Alumni Dinner</li>
                            </ul>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Outdoor &amp; indoor sports: Cricket, Football, Tug of War, Racing, Volleyball, Table Tennis, Arm Wrestling, Snooker, Badminton, Chess, Ludo (incl. Girls Tug of War)</li>
                            </ul>
                        </div>

                        <!-- Saturday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Saturday &amp; Sunday</h4>
                            <ul class="event-list">
                                <li>Reserved for any additional activities or make-up events if required</li>
                            </ul>
                        </div>
                    </div>

                    <!-- ===== SPRING 2024 SCHEDULE ===== -->
                    <div class="schedule-section">
                        <div class="schedule-header">
                            <h3 class="schedule-title">Student Week, Spring 2024</h3>
                            <p class="schedule-subtitle">6th May 2024 to 11th May 2024</p>
                            <p class="schedule-subtitle"><strong>Timing:</strong> 9:00 AM to 5:00 PM</p>
                        </div>

                        <!-- Monday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Monday</h4>
                            <span class="society-name-block">Cultural &amp; Festival Society</span>
                            <ul class="event-list">
                                <li>List of stalls will be allocated by Cultural and Festival Society</li>
                                <li>Seminar or cultural show on Palestine</li>
                                <li>No DJ stall or any musical stall</li>
                            </ul>
                            <span class="society-name-block">Programming &amp; Database Society</span>
                            <ul class="event-list">
                                <li>Scavenger Hunt</li>
                            </ul>
                        </div>

                        <!-- Tuesday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Tuesday</h4>
                            <span class="society-name-block">Adventure Society</span>
                            <ul class="event-list">
                                <li>Trip for Adventure Society, 7th May 2024, Nathiagali, Murree</li>
                            </ul>
                        </div>

                        <!-- Wednesday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Wednesday</h4>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Outdoor &amp; indoor sports: Cricket, Football, Tug of War, Racing, Volleyball, Table Tennis, Arm Wrestling, Snooker, Badminton, Chess, Ludo (incl. Girls Tug of War)</li>
                            </ul>
                            <span class="society-name-block">Environmental &amp; Social Services Society</span>
                            <ul class="event-list">
                                <li>Seminar on &ldquo;One Student One Tree, Forest Department (Divisional Forest Officer as Chief Guest)</li>
                            </ul>
                            <span class="society-name-block">AI Society / Information &amp; Cyber Security Society</span>
                            <ul class="event-list">
                                <li>All Seminars and Competitions</li>
                            </ul>
                        </div>

                        <!-- Thursday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Thursday</h4>
                            <span class="society-name-block">AI Society / Information &amp; Cyber Security Society</span>
                            <ul class="event-list">
                                <li>All Seminars and Competitions</li>
                            </ul>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Outdoor &amp; indoor sports: Cricket, Football, Tug of War, Racing, Volleyball, Table Tennis, Arm Wrestling, Snooker, Badminton, Chess, Ludo (incl. Girls Tug of War)</li>
                            </ul>
                        </div>

                        <!-- Friday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Friday</h4>
                            <span class="society-name-block">FYP &amp; Entrepreneurship Society</span>
                            <ul class="event-list">
                                <li>Posters Display of Final Year Projects</li>
                                <li>Job Fair and Industrial Linkages, BIIT 2nd Job Fair</li>
                            </ul>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Outdoor &amp; indoor sports: Cricket, Football, Tug of War, Racing, Volleyball, Table Tennis, Arm Wrestling, Snooker, Badminton, Chess, Ludo (incl. Girls Tug of War)</li>
                            </ul>
                        </div>

                        <!-- Saturday -->
                        <div class="day-schedule">
                            <h4 class="day-title">Saturday</h4>
                            <span class="society-name-block">Sports Society</span>
                            <ul class="event-list">
                                <li>Outdoor &amp; indoor sports: Cricket, Football, Tug of War, Racing, Volleyball, Table Tennis, Arm Wrestling, Snooker, Badminton, Chess, Ludo (incl. Girls Tug of War)</li>
                            </ul>
                            <span class="society-name-block">Open Slot</span>
                            <ul class="event-list">
                                <li>Remaining Seminars and Competitions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Societies Rules -->
            <div id="societies-rules-content" class="container hidden">
                <div id="societies-rules" class="content col-lg-11">
                    <h2 class="green-color">Societies Rules &amp; Regulations</h2>

                    <h4 class="rule-section-title">1. Chairperson of a Society</h4>
                    <div class="rule-section">
                        <p><strong>a.</strong> The Chairperson serves as the team leader of a Society and its associated mentors.</p>
                        <p><strong>b.</strong> The Chairperson serves as the main contact point for Student Affairs.</p>
                        <p><strong>c.</strong> The Chairperson is responsible for all activities and events of their society.</p>
                        <ol class="sub-points">
                            <li>The Chairperson must send a finalised list of their Society's event dates 20 days before the start of the Fall Semester to Student Affairs.</li>
                        </ol>
                        <p><strong>d.</strong> Once an event plan is finalised, the Chairperson shares the Event Requisition with Student Affairs via email to sa@biit.edu.pk.</p>
                        <ol class="sub-points">
                            <li>Student Affairs must receive the email at least 3 working days before the proposed event.</li>
                            <li>Student Affairs will reply via email within 3 working days.</li>
                            <li>Student Affairs will forward the email to the Deputy Director Admin for approval or disapproval.</li>
                            <li>If an event is disapproved, the Chairperson may contact the Deputy Director Admin, then the Director, for reconsideration.</li>
                            <li>Funds for an approved event are released only after approval.</li>
                            <li>Each Chairperson must ensure their attendance at all Society meetings, activities, and events.</li>
                            <li>All manual entry or participation fees are prohibited.</li>
                            <li>Entry/participation fees must be collected through an entry pass receipt book provided by Student Affairs.</li>
                            <li>Expense records without bills are strongly discouraged; if unavoidable, the Chairperson must explain them to the Finance Committee.</li>
                            <li>Maintaining the record of the entry pass receipt book is compulsory and must be submitted to the Chairperson of the BIIT Finance Committee along with the closing sheet.</li>
                        </ol>
                        <p><strong>e.</strong> An individual can only be Chairperson of a single society at one time.</p>
                        <p><strong>f.</strong> The Chairperson compiles a detailed report on each mentor's contribution by the end of the academic year and shares it with Student Affairs via email to sa@biit.edu.pk.</p>
                        <ol class="sub-points">
                            <li>Student Affairs compiles a KPI-based report identifying the top 3 societies.</li>
                            <li>Student Affairs, two additional observers, and the Deputy Director Admin present this report to the Director at year-end for the final decision.</li>
                        </ol>
                        <p><strong>g.</strong> Procedure to change the Chairperson of a Society:</p>
                        <ol class="sub-points">
                            <li>If a 2/3 majority of society mentors feel a change is needed, voting can be conducted among the mentors.</li>
                            <li>If a 2/3 majority votes in favour of a new Chairperson, the new Chairperson can be appointed.</li>
                            <li>At least one Student Affairs representative should be present at the appointment meeting.</li>
                            <li>A Society Chairperson can only be changed once per year unless indicated by Student Affairs, the Deputy Director Office, or the Director Office.</li>
                        </ol>
                    </div>

                    <h4 class="rule-section-title">2. Members of the Society</h4>
                    <div class="rule-section">
                        <p><strong>a.</strong> Professors, Associate Professors, Assistant Professors, and Assistant Directors can only be a member of a single society at one time.</p>
                        <p><strong>b.</strong> Lecturers, Junior Lecturers, and admin staff can only be members of two societies at one time.</p>
                        <p><strong>c.</strong> All personnel above may join more societies with approval from the Assistant Director Student Affairs or the Deputy Director Admin.</p>
                    </div>

                    <h4 class="rule-section-title">3. Logistics Related to Events</h4>
                    <div class="rule-section">
                        <p><strong>a.</strong> Society Registration:</p>
                        <ol class="sub-points">
                            <li>Chairpersons must ensure their Society's registration desk is present during the first week of classes in both Fall and Spring semesters.</li>
                            <li>Chairpersons must record member details (Arid #, Name, Phone #, Semester #, Section) in an Excel sheet and submit to sa@biit.edu.pk by the end of the 6th week of the semester.</li>
                        </ol>
                        <p><strong>b.</strong> The Social Media Manager shares BIIT's Brand Guidelines with Society Chairpersons via email.</p>
                        <p><strong>c.</strong> For design assistance, Chairpersons should contact the Social Media Manager at least 4 working days before the design is required.</p>
                        <p><strong>d.</strong> Banner Design:</p>
                        <ol class="sub-points">
                            <li>Finalised banner designs must be submitted to Student Affairs at least 4 working days before the event for printing.</li>
                            <li>Student Affairs forwards the design to the printer after Social Media Manager feedback.</li>
                            <li>If changes are required, Student Affairs contacts the Society Chairperson.</li>
                        </ol>
                        <p><strong>e.</strong> Pictures &amp; Videos:</p>
                        <ol class="sub-points">
                            <li>Student Affairs appoints a designated individual for photography &amp; videography of each event.</li>
                            <li>Media is submitted to Student Affairs for archiving in a Google Drive.</li>
                            <li>Chairpersons may request event media from Student Affairs.</li>
                            <li>Student Affairs does not share media directly with students; media personnel should not be approached directly.</li>
                        </ol>
                        <p><strong>f.</strong> Information on WhatsApp:</p>
                        <ol class="sub-points">
                            <li>Information regarding activities/events may only be shared on official WhatsApp groups after Student Affairs approval.</li>
                            <li>Student Affairs will CC the Assistant Director Administration in event approval emails, who ensures resource availability.</li>
                        </ol>
                    </div>

                    <h4 class="rule-section-title">4. Student Involvement in Societies</h4>
                    <div class="rule-section">
                        <p><strong>a.</strong> Students may join any number of societies from their 1st semester onward; membership forms are available from Reception or the concerned Chairperson.</p>
                        <p><strong>b.</strong> Any student can participate in any event of any society.</p>
                        <p><strong>c.</strong> Each student may serve as an Executive Committee Member of only one society at a time (President, Vice President, Secretary), roles which the Chairperson may redefine. Event organiser cards must be available in the Administration Office during events.</p>
                    </div>

                    <h4 class="rule-section-title">5. Prohibited and Banned Events</h4>
                    <div class="rule-section">
                        <ol class="sub-points">
                            <li>The Director or Deputy Director Admin may cancel or ban any event without justification.</li>
                            <li>Events with political or extremist religious themes are strongly banned.</li>
                            <li>Events that involve negative sentiment toward any religion or culture, or that create conflict, are discouraged and banned.</li>
                            <li>Elections or voting for "Mr. BIIT" and "Mrs. BIIT" are temporarily banned.</li>
                        </ol>
                    </div>

                    <h4 class="rule-section-title">General Guidelines</h4>
                    <ol class="rules-list">
                        <li>All societies must be registered with the Student Affairs Office.</li>
                        <li>Each society must have faculty mentors approved by the university administration.</li>
                        <li>Society activities must not conflict with academic schedules and priorities.</li>
                        <li>Societies must maintain accurate financial records and submit reports as required.</li>
                        <li>Membership is open to all registered BIIT students.</li>
                        <li>Societies must promote inclusivity, diversity, and respect for all members.</li>
                        <li>Societies must adhere to BIIT's code of conduct and ethical standards.</li>
                    </ol>
                </div>
            </div>

            <!-- Finance Committee -->
            <div id="finance-committee-content" class="container hidden">
                <div id="finance-committee" class="content col-lg-11">
                    <h2 class="green-color">Societies Finance Committee</h2>

                    <div class="mv-block">
                        <h3>Members</h3>
                        <ol class="modal-list">
                            <li><strong>Chairperson:</strong> Mr. Shahid Rashid</li>
                            <li><strong>Member:</strong> Dr. Munir Ahmad</li>
                            <li><strong>Member:</strong> Mr. Taha Sawar</li>
                            <li><strong>Member:</strong> Mr. Muhammad Ayub</li>
                        </ol>
                    </div>

                    <div class="rule-section">
                        <h4 class="rule-section-title">Chairperson of the Societies Finance Committee</h4>
                        <p>The Chairperson is the team leader of the Societies Finance Committee, which holds the Societies Finance Fund , comprising the extracurricular fee submitted by each enrolled student and any revenue generated by the societies.</p>
                        <p>The Chairperson maintains a permanent hard and soft record of all financial requisitions received for events, along with original receipts, bills, and associated material.</p>
                        <ol class="sub-points">
                            <li>Event Requisitions are submitted by the specific Society's Chairperson to Student Affairs at least 6 working days before the proposed event.</li>
                            <li>Student Affairs submits it to the Finance Committee Chairperson after due scrutiny.</li>
                            <li>The Committee can scrutinize, approve, reject, object, revisit, and suggest amendments by consensus.</li>
                        </ol>

                        <p><strong>Fund approval criteria:</strong></p>
                        <ol class="sub-points">
                            <li>Up to Rs. 5,000 , Chairperson can allocate individually or by committee consensus (within the society's approved budget).</li>
                            <li>Rs. 5,001 – 20,000 ,requires consensus of all committee members present (quorum: at least 2 members).</li>
                            <li>Rs. 20,001 – 50,000 ,requires consensus of all committee members (quorum: all members).</li>
                            <li>Above Rs. 50,000 ,requires consensus of all committee members and the Director.</li>
                        </ol>

                        <p>After approval, the Finance Committee Chairperson contacts the specific society's Chairperson for release and return of funds. Within 5 working days after the event, all original receipts, bills, and associated material (including printed banners/standees) must be submitted. Transactions above Rs. 10,000 must be made by cheque.</p>
                    </div>

                    <div class="rule-section">
                        <h4 class="rule-section-title">Revenue Generated in Events</h4>
                        <p>Revenue includes entry, participation, and registration fees. It is the Society Chairperson's responsibility to record all revenue and submit it to the Finance Committee Chairperson. Revenue is split as follows:</p>
                        <ol class="sub-points">
                            <li>50% deposited into the Societies Finance Fund</li>
                            <li>30% (of the above 50%) added to the specific society's budget for the following year</li>
                            <li>20% for refreshment of organisers of the specific society</li>
                        </ol>
                    </div>

                    <div class="rule-section">
                        <h4 class="rule-section-title">Audit</h4>
                        <p>After every event, the Society's Chairperson updates the Audit Form with vendor receipts (or the Receipt Form if a voucher is unavailable). The Finance Committee may audit any society's finances through Student Affairs. Revenue must be stated in full, without deduction of expenses. Unused allocated funds roll over to the next academic year for that society.</p>
                    </div>

                    <div class="rule-section">
                        <h4 class="rule-section-title">Logistics</h4>
                        <p><strong>Refreshments:</strong> Per-head refreshment for organisers is capped at Rs. 1,000 for the academic year and must be part of the event approval requisition. No society may arrange a post-event meal for organisers.</p>
                        <p><strong>Inter-University Competitions:</strong> The Finance Committee attempts, within a reasonable budget, to cover registration/participation fees for inter-university competitions. Transportation within 50km of BIIT is funded by the Committee.</p>
                        <p>The Finance Committee ensures all event assets (stages, speakers, banners, standees, etc.) are properly maintained.</p>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div id="team-content" class="container hidden">
                <div id="team" class="content col-lg-11">
                    <h2 class="green-color">Our Team</h2>
                    <h3 class="green-color" style="text-align:left;">Student Affairs Team</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Designation</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Deputy Director Admin</td>
                                <td>Competent and final approval authority</td>
                            </tr>
                            <tr>
                                <td>Assistant Director Student Affairs</td>
                                <td>Planning and overseeing all activities and complaints; manages all societies and finance matters for co-curricular activities</td>
                            </tr>
                            <tr>
                                <td>Coordinator Student Affairs</td>
                                <td>Coordinates with societies and supporting staff; prepares the audit report of finance matters for co-curricular activities</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include 'footer.php'; ?>

    <!-- main js -->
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
    <script src="assets/js/main.js"></script>

    <script>
        // Modal Functions
        // Track which modal (if any) was opened via deep-link from the home page.
        // When that modal is closed (cross button, outside click, or ESC), we send the user back to the home page.
        window.deepLinkedModalId = null;
        window.SA_HOME_URL = 'index.php'; // change this if your home page has a different filename

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            // If the user is closing the modal that was deep-linked from the home page,
            // take them back to the home page.
            if (window.deepLinkedModalId === modalId) {
                window.deepLinkedModalId = null;
                window.location.href = window.SA_HOME_URL;
            }
        }

        // Close modal on outside click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.content-modal').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeModal(this.id);
                    }
                });
            });
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.content-modal.active').forEach(modal => {
                    closeModal(modal.id);
                });
            }
        });

        // ---- Deep-link handler: open a specific society modal when arriving from the home page ----
        // Home page links look like: student_affairs.php?society=dld
        // We map the ?society= key to the corresponding modal id on this page, switch to the
        // Societies tab, and open the modal. Closing that modal sends the user back to the home page.
        (function() {
            var societyToModal = {
                'dld': 'electronicsModal', // BIIT DLD Society -> BIIT Electronics & DLD Society
                'culture': 'culturalModal', // BIIT Cultural Society -> BIIT Cultural & Festival Society
                'program': 'programmingModal', // BIIT Programming Society
                'software': 'softwareModal' // BIIT Software Engineering Society
            };

            function activateSocietiesTab() {
                // Trigger the same logic as clicking the "Societies" sidebar item.
                var $sidebarItem = $("ul.sa-sidebar li[data-target='societies']");
                if ($sidebarItem.length) {
                    $sidebarItem.trigger('click');
                } else {
                    // Fallback: hide all content divs, show societies
                    $("#intro-content, #mission-vision-content, #societies-content, #students-week-content, #societies-rules-content, #finance-committee-content, #team-content").hide();
                    $("#societies-content").show();
                }
            }

            function openSocietyFromUrl() {
                var params = new URLSearchParams(window.location.search);
                var key = params.get('society');
                if (!key) return;

                var modalId = societyToModal[key];
                if (!modalId) return;

                // Make sure preloader is gone and tab is visible before opening the modal.
                setTimeout(function() {
                    activateSocietiesTab();
                    setTimeout(function() {
                        openModal(modalId);
                        window.deepLinkedModalId = modalId;

                        // Clean the ?society= param from the URL so a refresh after closing
                        // does not re-open the modal.
                        var cleanUrl = window.location.origin + window.location.pathname;
                        history.replaceState({}, document.title, cleanUrl);
                    }, 350);
                }, 350);
            }

            document.addEventListener('DOMContentLoaded', openSocietyFromUrl);
        })();
    </script>

    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            const introListItem = $("ul.sa-sidebar li[data-target='intro']");
            introListItem.addClass('active').css({
                'background-color': '#0C7347',
                'color': 'white',
            });

            $("#intro-content").show();

            $('html, body').animate({
                scrollTop: $("#intro-content").offset().top - 150
            }, 500);

            $("ul.sa-sidebar li").click(function() {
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

                $(".container.hidden, #intro-content, #mission-vision-content, #societies-content, #students-week-content, #societies-rules-content, #finance-committee-content, #team-content").hide();
                $("#" + targetId + "-content").show();

                $('html, body').animate({
                    scrollTop: $("#" + targetId + "-content").offset().top - 150
                }, 500);

                return false;
            });
        });
    </script>
</body>

</html>