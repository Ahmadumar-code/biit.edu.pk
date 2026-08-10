<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Explore the Student Affairs Office at Barani Institute of Information Technology (BIIT) - supporting student development, well-being, and campus life." />
    <title>Library | Barani Institute of Information Technology</title>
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
                        <h2>Library</h2>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row" id="sa-row">
                    <div class="col-lg-7 mt-1">
                        <div class="image-container" id="sa-img-cont">

                            <img src="assets/img/library.webp"
                                alt="Library">
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="info-table">
                                    <ul class="sa-sidebar">
                                        <li class="list-group-item" data-target="intro">Introduction</li>
                                        <li class="list-group-item" data-target="library-portal">Library Portal</li>
                                        <!-- <li class="list-group-item" data-target="societies">Societies</li>
                                        <li class="list-group-item" data-target="students-week">Students Week</li>
                                        <li class="list-group-item" data-target="societies-rules">Societies Rules</li>
                                        <li class="list-group-item" data-target="finance-committee">Finance Committee</li>
                                        <li class="list-group-item" data-target="team">Our Team</li> -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">

<div id="intro-content" class="container">
    <div id="intro" class="content col-lg-11">
        <h2 class="green-color">Introduction</h2>
        <p>
            The library at <strong>Barani Institute of Information Technology (BIIT)</strong> is a dedicated learning and research facility designed to support students, faculty, and researchers in their academic pursuits. It provides a peaceful and welcoming environment where students can study, explore new ideas, enhance their knowledge, and engage in meaningful research activities.
        </p>

        <p>
            BIIT Library offers a comprehensive collection of academic resources, including books, journals, reference materials, and digital resources related to information technology, computer science, business, and other disciplines. These resources are carefully organized to help students with their coursework, assignments, projects, and research work.
        </p>

        <p>
            With a comfortable study environment and supportive library staff, the library ensures that students have convenient access to the facilities and resources needed for academic success. Computer facilities and internet access are also available to support digital learning, online research, and academic exploration.
        </p>

        <p>
            Whether students are preparing for examinations, completing academic projects, or developing new skills through reading and research, the <strong>Barani Institute of Information Technology Library</strong> serves as an essential center for learning, innovation, and intellectual growth.
        </p>

        <p>
            According to our current records, the library holds a total of <strong>4,195 books</strong> across various categories such as English Literature, Programming, Networking, Management, and Finance, alongside <strong>285 magazines</strong> to support diverse learning and research requirements.
        </p>
    </div>
</div>



                <!-- Societies -->
                <div id="library-portal-content" class="container hidden">
                    <div id="library-portal" class="content col-lg-11">
                        <h2 class="green-color main-head">Library Portal</h2><br>
                        <p class="desc">The Library Portal is a comprehensive online platform that provides students, faculty, and staff with access to a wide range of library resources and services. It serves as a gateway to the library's digital collections, including e-books, journals, databases, and multimedia materials. Users can search for and access academic content, manage their library accounts, reserve study spaces, and stay informed about library events and announcements. The portal is designed to enhance the research and learning experience by offering convenient access to information anytime and anywhere.</p>
                        <a href="https://librarymanagement.biit.edu.pk/"  class="btn btn-success mt-3" style="color: white !important;">Visit Library Portal</a>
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