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
            color: var(--secondary-color);
            font-size: 1.05rem;
        }

        .modal-list li strong {
            color: var(--primary-color);
            min-width: 140px;
            display: inline-block;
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

        /* .sub-points ol {
            color: black #333333 !important;
        } */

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
                        <div class="societies-grid" id="societies-grid"></div>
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

                            <!-- <p class="placeholder-note"><strong>Note:</strong> Pass-out students, outsiders, siblings, or any other person who is not belonging to BIIT are strictly not allowed to participate in any event mentioned above.</p> -->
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

                            <!-- <p class="placeholder-note"><strong>Note:</strong> Pass-out students, outsiders, siblings, or any other person who is not belonging to BIIT are strictly not allowed to participate in any event mentioned above.</p> -->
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

                        <!-- <p class="placeholder-note">Note: A compulsory meeting with full quorum is necessary to discuss reallocation of society funds and any amendments to financial rules.</p> -->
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
                        <!-- <p class="placeholder-note">Names for each role can be added here once shared.</p> -->
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modals injected by JS -->
    <div id="modals-container"></div>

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
        const societies = [{
                id: "adventure",
                name: "BIIT Adventure Society",
                cp: "Mr. Azeem Mushtaq",
                icon: "fa-mountain",
                desc: "Encourages outdoor activities, exploration, and adventure through hiking, trips, and expeditions for BIIT students."
            },
            {
                id: "ai",
                name: "BIIT Artificial Intelligence Society",
                cp: "Mr. Shafqat Ullah",
                icon: "fa-robot",
                desc: "Explores artificial intelligence, machine learning, and emerging technologies through seminars and hands-on projects."
            },
            {
                id: "cultural",
                name: "BIIT Cultural & Festival Society",
                cp: "Dr. Saeed Iqbal",
                icon: "fa-globe",
                desc: "Celebrates diversity, heritage, and artistic expression through cultural festivals and campus events."
            },
            {
                id: "cyber",
                name: "BIIT Information & Cyber Security Society",
                cp: "Mr. Muhammad Ahsan",
                icon: "fa-shield-alt",
                desc: "Builds awareness and skills in information security, cryptography, and safe computing practices."
            },
            {
                id: "debate",
                name: "BIIT Debating & Content Writing Society",
                cp: "Ms. Roma Pervaiz",
                icon: "fa-comments",
                desc: "Sharpens public speaking, critical thinking, and writing skills through debates and content-writing activities."
            },
            {
                id: "electronics",
                name: "BIIT Electronics & DLD Society",
                cp: "Mrs. Noor ul Ain",
                icon: "fa-microchip",
                desc: "Encourages hands-on learning in electronics and digital logic design through workshops and projects."
            },
            {
                id: "environment",
                name: "BIIT Environmental & Social Services Society",
                cp: "Mrs. Nadia Arif",
                icon: "fa-leaf",
                desc: "Promotes environmental sustainability and community service through campaigns and awareness drives."
            },
            {
                id: "math",
                name: "BIIT Mathematical Society",
                cp: "Mr. Zohaib Sagheer",
                icon: "fa-calculator",
                desc: "Fosters appreciation for mathematics through seminars, workshops, and real-world applications."
            },
            {
                id: "movie",
                name: "BIIT Movie Society",
                cp: "Ms. Mamona Ashraf",
                icon: "fa-film",
                desc: "Brings students together around film appreciation, screenings, and creative storytelling."
            },
            {
                id: "programming",
                name: "BIIT Programming & Database Society",
                cp: "Mr. Umar Farooq",
                icon: "fa-code",
                desc: "Builds excellence in programming and database management through workshops and collaborative projects."
            },
            {
                id: "religious",
                name: "BIIT Religious Society",
                cp: "Mr. M. Qasim Shehzad",
                icon: "fa-mosque",
                desc: "Promotes Islamic values, spiritual growth, and ethical awareness through study circles and lectures."
            },
            {
                id: "software",
                name: "BIIT Software Engineering Society",
                cp: "Ms. Zer Afshan Goher",
                icon: "fa-laptop-code",
                desc: "Develops software engineering skills through structured workshops and collaborative development projects."
            },
            {
                id: "sports",
                name: "BIIT Sports & E-Gaming Society",
                cp: "Mr. Rao M. Waseem Ashraf",
                icon: "fa-trophy",
                desc: "Promotes physical fitness and healthy competition through sports and e-gaming tournaments."
            },
            {
                id: "web",
                name: "BIIT Web Society",
                cp: "Mr. M Aftab Khan",
                icon: "fa-laptop-code",
                desc: "Builds expertise in web development, UI/UX design, and modern web technologies through hands-on projects."
            },
            {
                id: "financecomm",
                name: "BIIT Societies Finance Committee",
                cp: "Mr. Shahid Rashid",
                icon: "fa-money-bill-wave",
                desc: "Oversees the Societies Finance Fund, reviewing and approving funding requests from all student societies."
            },
            {
                id: "startup",
                name: "BIIT Startup Society",
                cp: "Mr. Nouman Iqbal",
                icon: "fa-rocket",
                desc: "Supports student entrepreneurship through idea incubation, mentorship, and startup-focused events."
            }
        ];

        const grid = document.getElementById('societies-grid');
        const modalsContainer = document.getElementById('modals-container');
        const societyPageMap = {
            adventure: 'adventure',
            ai: 'ai',
            cultural: 'culture',
            cyber: 'cyber',
            debate: 'debate',
            electronics: 'dld',
            environment: 'enviroment',
            math: 'math',
            movie: 'movie',
            programming: 'program',
            religious: 'religion',
            software: 'software',
            sports: 'sports',
            web: 'web',
            startup: 'fyp'
        };

        societies.forEach(s => {
            const pageId = societyPageMap[s.id] || s.id;
            grid.innerHTML += `
        <div class="society-card" onclick="openModal('${s.id}Modal')">
          <div class="society-card-icon"><i class="fas ${s.icon}"></i></div>
          <div class="society-card-content">
            <h3 class="society-card-title">${s.name}</h3>
            <p class="society-card-cp"><strong>Chairperson:</strong> ${s.cp}</p>
            <a href="Society.php?society=${pageId}" class="society-card-link" onclick="event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>`;

            modalsContainer.innerHTML += `
        <div id="${s.id}Modal" class="content-modal">
          <div class="modal-content">
            <div class="modal-header">
              <h2 class="modal-title">${s.name}</h2>
              <button class="modal-close" onclick="closeModal('${s.id}Modal')">&times;</button>
            </div>
            <div class="modal-body">
              <div class="modal-section">
                <h3 class="modal-section-title">Introduction</h3>
                <p class="modal-text">${s.desc}</p>
              </div>
              <div class="modal-section">
                <h3 class="modal-section-title">Executive Body</h3>
                <ol class="modal-list">
                  <li><strong>Society CP:</strong> ${s.cp}</li>
                </ol>
              </div>
              <div class="highlight-box">
                <p class="modal-text" style="margin-bottom:0;">Vision, mission, mentors, executive committee members, and recent events for the ${s.name} can be added here once shared with Student Affairs.</p>
              </div>
            </div>
          </div>
        </div>`;
        });

        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('content-modal')) {
                closeModal(e.target.id);
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.content-modal.active').forEach(m => closeModal(m.id));
            }
        });
    </script>

    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            // Activate the 'intro' list item and show its content by default
            const introListItem = $("ul.sa-sidebar li[data-target='intro']");
            introListItem.addClass('active').css({
                'background-color': '#0C7347',
                'color': 'white',
            });

            // Show the intro content by default
            $("#intro-content").show();

            // Smooth scroll to the intro content on page load
            $('html, body').animate({
                scrollTop: $("#intro-content").offset().top - 150
            }, 500);

            $("ul.sa-sidebar li").click(function() {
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

                $(".container.hidden, #intro-content, #mission-vision-content, #societies-content, #students-week-content, #societies-rules-content, #finance-committee-content, #team-content").hide();
                $("#" + targetId + "-content").show();

                // Smooth scrolling to the top of the content section
                $('html, body').animate({
                    scrollTop: $("#" + targetId + "-content").offset().top - 150
                }, 500);

                return false;
            });
        });
    </script>
</body>

</html>