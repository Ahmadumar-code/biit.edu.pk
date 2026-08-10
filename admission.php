<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (for Bootstrap 5, no need for jQuery) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Join us to experience academic excellence and innovation at BIIT." />
    <title>Barani Institute of Information Technology</title>
    <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">

    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
    <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-DM0WFBF03L"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-DM0WFBF03L');
    </script>
    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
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

        #custom-list {
            color: black;
            list-style-type: disc !important;
            /* Use disc bullets, using !important to ensure it applies */
            margin-left: 20px;
            /* Adjust margin as needed */
        }

        .bullet-text {
            color: #0C7347;
            font-size: 15pt;
            display: inline-flex;
            align-items: left;
        }

        .bullet-text::before {
            content: '•';
            margin-right: 8px;
            /* Adjust the space between the bullet and the text */
        }

        .position-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ccc;
        }

        .position-table th,
        .position-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        .position-table th {
            background-color: #f2f2f2;
            color: #333;
        }

        .position-table td:first-child {
            font-weight: bold;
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

        @media (max-width: 768px) {
            .image-container {
                position: relative;
                width: 100%;
                /* Make the container responsive */
                padding-bottom: 56.25%;
                /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
                overflow: hidden;
                /* Hide any overflow */
            }

            .image-container img {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 100%;
                /* Ensure the image scales with the container */
                height: auto;
                /* Maintain aspect ratio */
                transform: translate(-50%, -50%);
                /* Center the image within the container */
                object-fit: contain;
                /* Ensure the entire image is visible without cropping */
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

            /* FEE STRUCTURE SCROLLABLE & RESPONSIVE FIX */
            .fee-table-wrapper,
            .sroll {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-bottom: 1rem;

            }

            .fee-table-wrapper table,
            .sroll table {
                min-width: 480px;
                width: 100%;
                /* white-space: nowrap; */
            }

            .fee-table-wrapper table td,
            .fee-table-wrapper table th,
            .sroll table td,
            .sroll table th {
                white-space: normal;
                word-break: break-word;
            }

            /* NEW: Prevent numbers and currency from breaking onto new lines */
            .fee-table-wrapper table td,
            .sroll table td {
                white-space: nowrap;
            }

            /* Allow ONLY the first column (Degree names) to wrap if it gets too long */
            .fee-table-wrapper table td:first-child,
            .sroll table td:first-child {
                white-space: normal;
            }
            /* For better readability on small devices, allow text wrapping but keep table scrollable horizontally */
            @media (max-width: 576px) {
                .fee-table-wrapper table {
                    min-width: 420px;
                }

                .fee-table-wrapper table td,
                .fee-table-wrapper table th {
                    font-size: 13px;
                    padding: 10px 8px;
                }

                .title-h1 {
                    font-size: 28px !important;
                }

                .admission-box .adm-title {
                    font-size: 24px;
                }
            }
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

            padding-bottom: 10px;
            padding-top: 10px;
            cursor: pointer;
            text-align: left;
            margin-bottom: 10px;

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

        .title-h1 {
            font-size: 36px;
            text-align: center;
            margin-top: 0;
            /* Adjusted to ensure there's no negative margin causing collapse */
            font-weight: bold;
            line-height: 1.2;
            /* margin-bottom: 0.67em; */
            color: #0c7347;
        }

        /* table base style remain consistent */
        .table-col {
            background-color: #f9f9f9;
        }

        .fee-table-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .fee-table-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .fee-table-wrapper::-webkit-scrollbar-thumb {
            background: #0c7347;
            border-radius: 10px;
        }
    </style>
    <!-- Meta Pixel Code -->
    <!-- <script>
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
        fbq('init', '2389046301230263');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript> -->
    <!-- End Meta Pixel Code -->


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

    <div class="section best-deal admis-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-13">
                    <div class="section-heading top-head">
                        <h3>Embark on Your Academic Journey: Explore the Admissions Process at BIIT!</h3>
                    </div>
                </div>
            </div>


            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8 mt-1">
                        <div class="image-container admis-img">
                            <img src="assets1/images/admis.jpg" alt="img">
                        </div>
                    </div>

                    <div class="col-lg-4 mt-md-2 mt-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="info-table card-style">
                                    <ul class="side-bar">

                                        <li class="list-group-item" data-target="admission-form">Admission Form</li>
                                        <li class="list-group-item" data-target="eligibility">Eligibility Criteria</li>
                                        <li class="list-group-item" data-target="fee-structure">Fee Structure</li>
                                        <li class="list-group-item" data-target="migration">Migration / Transfer of Students</li>
                                        <li class="list-group-item" data-target="scholarship">Financial Aid / Scholarships</li>
                                        <li class="list-group-item" data-target="foreign-applicants">Foreign Applicants</li>
                                        <li class="list-group-item" data-target="rules">Rules and Regulations</li>
                                        <li class="list-group-item" data-target="faqs">Admission FAQ's</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container">
                <div>
                    <div id="ad-desc" class="content mt-md-0 mt-4 ">
                        <h2 class="title title-h1 fs-1 text-center">Admission Procedure</h2>
                        <p>Individuals interested in joining BIIT can begin by visiting our office to obtain an application form or by downloading it from our website and completing it. Once the form is filled out, they can either submit it in person or post it to us along with the required documents. Alternatively, they can opt for the online application process by filling out the form available on our website and attaching the necessary documents..</p>

                        <p>After submitting the application, they will need to wait for further communication from us. This could involve receiving a call from our admission team or being included in the merit list.</p>

                        <p>Upon acceptance, successful candidates will be officially enrolled in our institution. They will then be provided with a fee payment form, which must be completed by a specified deadline to secure their position. Failure to meet this deadline may result in the cancellation of their enrollment and a seat will be offered to the next candidate on the waiting list.
                        </p>
                    </div>
                </div>
            </div>

            <div class="container " id="admission-form-content">
    <div id="admission-form" class="content col-lg-12">
        <h2 class="title title-h1 fs-1 text-center">Admission Form</h2>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 admis-apply">
                    <div class="admission-box">
                        <h2 class="adm-title">Fall 2026</h2>
                        <p class="adm-sub">Admissions Open</p>
                        <p class="adm-line"><strong>Last Date to Apply:</strong> 26th August, 2026</p>
                        <p class="adm-line"><strong>Merit List & Fee Submission:</strong> 27th August, 2026</p>
                        <p class="adm-line"><strong>Classes Begin:</strong> 31st August, 2026</p>
                    </div>
                </div>
            </div>
            
<div class="col-sm-5 align-items-start ms-4" id="offline-apply">
    <!-- Apply Online Button -->
    <a class="btn btn-base mt-0 border-radius-10 apply-now-btn" target="_blank" href="https://forms.gle/6pUwUTAKynFEhEE79" onclick="handleClick()" style="width:200px; height:50px; display: inline-flex; align-items: center; justify-content: center;">Apply Online</a>
    
    <!-- Download PDF Form Button -->
</div>

            <style>
                .admis-apply {
                    width: 100%;
                }

                .admission-box {
                    color: #fff;
                    padding: 25px;
                    border-radius: 10px;
                    text-align: center;
                    margin-bottom: 25px;
                    width: 100%;
                    padding-top: 0px;
                }

                .adm-title {
                    font-size: 30px;
                    font-weight: 700;
                    margin-bottom: 10px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                }

                .adm-sub {
                    font-size: 20px;
                    font-weight: 500;
                    margin-bottom: 18px;
                }

                .adm-line {
                    font-size: 16px;
                    margin: 5px 0;
                }

                .admission-box p {
                    margin: 6px 0;
                }

                @media (max-width: 768px) {
                    .adm-title {
                        font-size: 26px;
                    }

                    .adm-sub {
                        font-size: 18px;
                    }

                    .adm-line {
                        font-size: 15px;
                    }
                }
            </style>
        </div>
    </div>

    <div class="container hidden content-1" id="fee-structure-content">
        <div id="fee-structure" class="content">
            <h2 id="admin-head" class="title title-h1 fee">Fee Structure of ADP Degree Programs</h2>
            <div class="sroll">
                <table class="table table-bordered text-center" style="font-size: 13pt; border: 1px solid #0c7347;">
                    <tr class="table-colored-row" style="background-color: #0c7347 !important;">
                        <th class="table-col" style="color:#fff;">Degree</th>
                        <th class="table-col" style="color:#fff;">Admission Fee</th>
                        <th class="table-col" style="color:#fff;">Semester Fee</th>
                        <th class="table-col" style="color:#fff;">Total Fee</th>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">ADP (Artificial Intelligence)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">60,000/-</td>
                        <td class="table-col">75,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">ADP CS (Mobile App Development)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">60,000/-</td>
                        <td class="table-col">75,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">ADP CS (Web Development)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">60,000/-</td>
                        <td class="table-col">75,000/-</td>
                    </tr>
                </table>
            </div>

            <h2 id="admin-head" class="title title-h1 fee">Fee Structure of BS Allied Health Degree Programs</h2>
            <div class="sroll">
                <table class="table table-bordered text-center" style="font-size: 13pt; border: 1px solid #0c7347;">
                    <tr class="table-colored-row" style="background-color: #0c7347 !important;">
                        <th class="table-col" style="color:#fff;">Degree</th>
                        <th class="table-col" style="color:#fff;">Admission Fee</th>
                        <th class="table-col" style="color:#fff;">Semester Fee</th>
                        <th class="table-col" style="color:#fff;">Total Fee</th>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BS Biotechnology</td>
                        <td class="table-col">10,000/-</td>
                        <td class="table-col">60,000/-</td>
                        <td class="table-col">70,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BS Biochemistry</td>
                        <td class="table-col">10,000/-</td>
                        <td class="table-col">55,000/-</td>
                        <td class="table-col">65,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BS Microbiology</td>
                        <td class="table-col">10,000/-</td>
                        <td class="table-col">55,000/-</td>
                        <td class="table-col">65,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BS Medical Laboratory Technology</td>
                        <td class="table-col">10,000/-</td>
                        <td class="table-col">65,000/-</td>
                        <td class="table-col">75,000/-</td>
                    </tr>
                </table>
            </div>

            <h2 id="admin-head" class="title title-h1 fee">Fee Structure of BSCS Degree Programs</h2>
            <div class="sroll">
                <table class="table table-bordered text-center" style="font-size: 13pt;">
                    <tr class="table-colored-row" style="background-color: #0c7347 !important;border: 1px solid #0c7347;">
                        <th class="table-col" style="color:#fff;">Degree</th>
                        <th class="table-col" style="color:#fff;">Admission Fee</th>
                        <th class="table-col" style="color:#fff;">Semester Fee</th>
                        <th class="table-col" style="color:#fff;">Total Fee</th>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BSCS (Artificial Intelligence)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">119,000/-</td>
                        <td class="table-col">134,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BSCS (General Computing)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">119,000/-</td>
                        <td class="table-col">134,000/-</td>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BSCS (Software Engineering)</td>
                        <td class="table-col">15,000/-</td>
                        <td class="table-col">119,000/-</td>
                        <td class="table-col">134,000/-</td>
                    </tr>
                </table>
            </div>

            <h2 id="admin-head" class="title title-h1 fee">Fee Structure of BET Degree Programs</h2>
            <div class="sroll">
                <table class="table table-bordered text-center" style="font-size: 13pt;">
                    <tr class="table-colored-row" style="background-color: #0c7347 !important; border: 1px solid #0c7347;">
                        <th class="table-col" style="color:#fff;">Degree</th>
                        <th class="table-col" style="color:#fff;">Admission Fee</th>
                        <th class="table-col" style="color:#fff;">Semester Fee</th>
                        <th class="table-col" style="color:#fff;">Total Fee</th>
                    </tr>
                    <tr style="border: 1px solid #0c7347;">
                        <td class="table-col">BET (Information)</td>
                        <td class="table-col">10,000/-</td>
                        <td class="table-col">80,000/-</td>
                        <td class="table-col">90,000/-</td>
                    </tr>
                   
                </table>
            </div>
        </div>
    </div>
</div>


        </div>
    </div>

    <div class="container hidden" id="foreign-applicants-content">
        <div id="foreign-applicants" class="content col-lg-12 appli">
            <h1 class="title fs-1 text-center">Foreign Applicants</h1>
            <p>The credentials of an undergraduate applicant who holds a foreign nationality and who wishes to attend the University
                are evaluated in accordance with the general regulations governing admission of foreign nationals as approved by the
                Ministry of Foreign Affairs and the Ministry of Education, Government of Pakistan.
                <br> Candidates from foreign countries
                should send their applications through the Embassies of their countries in Islamabad, and these must be routed through
                the Ministries of Foreign Affairs and Education, Government of Pakistan.
                <br>No foreign student will be admitted in the
                University unless his/her admission after due scrutiny of his/her application, is confirmed by the University.
            </p>
        </div>
    </div>

    <div class="container hidden" id="migration-content">
        <div id="migration" class="content">
            <h2 class="title title-h1 fs-1 text-center">Migration / Transfer of Students</h2>
            <p><strong>
                    The students from other educational institutions who intend to migrate to this university shall be required to
                    fulfil the following conditions:</strong>
            <p>
                <li>Reasons for migration must be genuine and plausible.</li>
                <li>The applicant must fall within our admission merit of first semester of the year in which the student had sough</li>
                <li>Production of a certificate of good conduct and behaviour from the parent institution.</li>
                <li>Provide detailed marks certificate, courses studied at the previous institution, and course syllabi for equivalence.</li>
                <li>Migration is not allowed from institutes/universities situated in Rawalpindi or Islamabad area.</li>
            </p>
            The application along with the above documents be routed through the administrative department of the institution and
            forwarded to the PMAS Arid Agriculture University, Rawalpindi.<br>
            <strong> Migration is not allowed in the first semester of any degree program.</strong>
            </p>
        </div>
    </div>

    <div class="container hidden" id="scholarship-content">
        <div id="scholarship" class="content">
            <h2 class="title title-h1 fs-1 text-center">Financial Aid / Scholarships</h2>
            <p>BIIT offers scholarships to support and recognize academic achievement and success. We are dedicated to celebrating outstanding accomplishments and providing financial assistance to students on their educational journey.</p>

            <p>Students who achieve a score of 90% or higher in their intermediate exams may qualify for an 80% reduction in their semester fees <strong>(one-time award)</strong>.</p>

            <p>Additionally, students with scores between 80% and 89% may be eligible for scholarships or fee reductions according to the following criteria:
            <div class="table-overflow" style="overflow-x: auto;">
                <table class="position-table" style="min-width: 300px;">
                    <thead>
                        <tr>
                            <th>Position (Merit List)</th>
                            <th>Fee</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1<sup>st</sup></td>
                            <td rowspan="4">Rs. 110,000</td>
                            <td> 36.36%*</td>
                        </tr>
                        <tr>
                            <td>2<sup>nd</sup></td>
                            <td>18.18%*</td>
                        </tr>
                        <tr>
                            <td>3<sup>rd</sup></td>
                            <td>13.64%*</td>
                        </tr>
                        <tr>
                            <td>4<sup>th</sup></td>
                            <td>9.09%*</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center; padding-left: 20px; font-size: 0.9em;">*: Rules Apply</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="scholarship-types mt-4">
                <h3 style="margin-top: 60px;">Merit-Based Scholarship</h3>
                <p>Top students in each section are eligible for merit-based support. The first, second and third top positions are considered, and applicants must maintain a minimum CGPA of 3.75. Awards are granted based on academic standing and committee review.</p>

                <h3>Need-Based Scholarship</h3>
                <p>This support is available to BIIT students who are orphaned, low-income, or otherwise needy, with a minimum CGPA of 2.5. Students may apply in any semester, and the scholarship committee reviews each case before approving or rejecting the request.</p>

                <h3>Skill-Based Scholarship</h3>
                <p>Students with a CGPA of 2.5 or above who demonstrate strong practical skills in domains such as graphic design, content creation, web development, or other professional areas may qualify. Applicants should submit evidence of their skill and will be evaluated by the committee.</p>
            </div>
            <br />
            <!-- Moreover, students with a GPA of 3.75 or above have the opportunity to receive scholarships for up to eight semesters (top 3 students of each section).</p> -->

            <p>Prospective applicants are encouraged to apply and be acknowledged for their hard work and dedication. For more information, please contact the scholarship committee. We look forward to supporting students on their journey to success.
            </p>
        </div>
    </div>

    <!-- FAQS ACCORDION -->
    <div class="container1 hidden content-1" id="faqs-content">
        <div id="faqs" class="content">
            <div class="nu-accordion" id="nuAccordion" data-single-open="true">
                <div class="nu-acc-item" aria-expanded="false">
                    <button class="nu-acc-button" type="button" aria-expanded="false" aria-controls="nu-panel-1" id="nu-trigger-1">
                        <span class="nu-acc-icon">+</span>
                        <span class="nu-acc-title">What are the eligibility criteria for scholarships offered by the institution?</span>
                    </button>
                    <div class="nu-acc-panel" id="nu-panel-1" role="region" aria-labelledby="nu-trigger-1">
                        <div class="nu-acc-panel-inner">
                            <p>We provide scholarship as per the given criteria:</p>
                            <p>
                                <li>Merit scholarship is awarded to students who get 80% Marks or above.</li>
                                <li>Need based scholarship is awarded to some students after the process.</li>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="nu-acc-item" aria-expanded="false">
                    <button class="nu-acc-button" type="button" aria-expanded="false" aria-controls="nu-panel-2" id="nu-trigger-2">
                        <span class="nu-acc-icon">+</span>
                        <span class="nu-acc-title">Is it possible to submit the semester fee through installment payments?</span>
                    </button>
                    <div class="nu-acc-panel" id="nu-panel-2" role="region" aria-labelledby="nu-trigger-2">
                        <div class="nu-acc-panel-inner">
                            <p>Yes, students can submit their fee through installment payments.</p>
                        </div>
                    </div>
                </div>
                <div class="nu-acc-item" aria-expanded="false">
                    <button class="nu-acc-button" type="button" aria-expanded="false" aria-controls="nu-panel-3" id="nu-trigger-3">
                        <span class="nu-acc-icon">+</span>
                        <span class="nu-acc-title">Is the institute affiliated with Arid Agriculture University?</span>
                    </button>
                    <div class="nu-acc-panel" id="nu-panel-3" role="region" aria-labelledby="nu-trigger-3">
                        <div class="nu-acc-panel-inner">
                            <p> Yes, our institute is affiliated with Arid Agriculture University, and the degree offered is accredited by Arid Agriculture University Rawalpindi.</p>
                        </div>
                    </div>
                </div>
                <div class="nu-acc-item" aria-expanded="false">
                    <button class="nu-acc-button" type="button" aria-expanded="false" aria-controls="nu-panel-4" id="nu-trigger-4">
                        <span class="nu-acc-icon">+</span>
                        <span class="nu-acc-title">How can students access the class timetable or schedule for the semester?</span>
                    </button>
                    <div class="nu-acc-panel" id="nu-panel-4" role="region" aria-labelledby="nu-trigger-4">
                        <div class="nu-acc-panel-inner">
                            <p> Students can access the class timetable or schedule for the semester through several channels.
                                Firstly, the administration sends the timetable to students' respective official Whatsapp groups established by the university. Additionally, the schedule is prominently displayed on notice boards across campus.</p>
                        </div>
                    </div>
                </div>
                <div class="nu-acc-item" aria-expanded="false">
                    <button class="nu-acc-button" type="button" aria-expanded="false" aria-controls="nu-panel-5" id="nu-trigger-5">
                        <span class="nu-acc-icon">+</span>
                        <span class="nu-acc-title">How many degree programs are offered by your institute?</span>
                    </button>
                    <div class="nu-acc-panel" id="nu-panel-5" role="region" aria-labelledby="nu-trigger-5">
                        <div class="nu-acc-panel-inner">
                            Degree Programs offered:
            </br>
            <p>
    <li>ADP (Artificial Intelligence)</li>
    <li>ADP CS (Mobile App Development)</li>
    <li>ADP CS (Web Development)</li>
    <li>BBA (Finance)</li>
    <li>BBA (HR)</li>
    <li>BBA (Marketing)</li>
    <li>BET (Information)</li>
    <li>BS Accounting & Finance</li>
    <li>BS Biochemistry</li>
    <li>BS Biotechnology</li>
    <li>BS Microtechnology</li>
    <li>BS MLT</li>
    <li>BSCS (Artificial Intelligence)</li>
    <li>BSCS (General Computing)</li>
    <li>BSCS (Software Engineering)</li>
</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container hidden " id="eligibility-content">
        <div id="eligibility" class="content">
            <h2 class="title title-h1 fs-1 text-center">Eligibility</h2>
            <p>
                At least 50% marks in A-levels or Intermediate from recognized institutions, in any of the following areas:<br>
            <p class="custom-bullet-list">
                <li>F.Sc Pre-Engineering</li>
                <li> I.CS</li>
                <li> F.Sc with Mathematics</li>
                <li>F.Sc Pre-Medical</li>
            </p>
            </p>
        </div>
    </div>

    <div class="container hidden" id="rules-content">
        <div id="rules" class="content">
            <section id="container-about-sidebar" class="container-about-sidebar">
                <div class="shield-container">
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="title title-h1 fs-1 text-center">Rules and Regulations</h2><br>
                            <div align="left">
                                <p class="subtitle main-para">General Regulations Relating to the Degrees Awarded by the University:</p>
                            </div>
                            <ul>
                                <li><strong>
                                        <h5 class="title">Changes in the General University Regulations:</h5>
                                    </strong>
                                    <p class="rules-para">In addition to the general regulations given in the University Catalogue, the following regulations are also applicable to all the degrees. In these regulations, unless there is anything repugnant in the subject or context, a Credit Hour refers to the successful completion of a course of one semester hour in theory or <strong>3</strong> semester hours in practicals per week.</p>
                                </li>
                            </ul>
                            <ul>
                                <li><strong>
                                        <h5 class="title">The Regulations Relating to the Award of BSCS(GC), BSCS(AI), BSCS(SE):</h5>
                                    </strong>
                                    <font class="rules-para">Minimum Requirements for Award of Bachelor's Degree:</font>
                                    <ol id="custom-list">
                                        <li>
                                            <font class="rules-para">The minimum duration for completing the course for the degree of BSCS(GC), BSCS(AI), BSCS(SE) shall be 8 semesters and maximum 12 semesters.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">The course requirement will be 130 or more credit hours for BSCS(GC, AI, SE).</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">Full-time students shall be required to take courses not less than 16 credit hours in a semester.</font>
                                        </li>
                                    </ol>
                                </li><br />
                                <li><strong>
                                        <h5 class="title">Admission and Registration:</h5>
                                    </strong>
                                    <ol id="custom-list">
                                        <li>
                                            <font class="rules-para">Minimum Academic Requirements for BSCS(GC), BSCS(AI) and BSCS(SE): A person holding Intermediate Certificate ( FSC Pre Engg, FSC Pre Med, ICS, FSC Math ), A-level or an equivalent certificate from any recognized Institute with at least second division or overall 50% marks excluding N.C.C., Hafiz-e-Quran, or any other marks specified shall be eligible to apply for admission.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">Admission will be on open merit basis</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">Students with Computer Science background will be given preference.</font>
                                        </li>
                                    </ol><br /><strong>
                                        <h5 class="title">Authority for Admission:</h5>
                                    </strong>
                                    <font class="rules-para">The admitting authority shall be the Director of the Institute with the recommendation of the Admission Committee.</font>
                                </li><br />
                                <li><strong>
                                        <h5 class="title">Minimum and Maximum Credit Hours:</h5>
                                    </strong>
                                    <ol id="custom-list">
                                        <li>
                                            <font class="rules-para">Each student shall register himself/herself in the first and second semester for all the credit hours prescribed for these semesters.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">Subsequently he/she shall have to register for courses carrying not less than 15 and not more than 20 credit hours.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">In the last semester a student may register himself/herself for the courses carrying the remaining credit hours; provided that the maximum does not ordinarily exceed 24 credit hours; provided further that this limit may be extended by the Vice Chancellor up to 27 credit hours in 7th semester if no odd semester course is left behind and similarly he may be allowed to enroll up to 27 credit hours in 8th semester if no even semester course is left behind, in special circumstances to be determined carefully in each individual case. The same will be applicable to the 9th, 10th, 11th and 12th semester.</font>
                                        </li>
                                    </ol>
                                </li><br />
                                <li><strong>
                                        <h5 class="title">Improvement of Grade:</h5>
                                    </strong>
                                    <ol id="custom-list">
                                        <li>
                                            <font class="rules-para">During the specified minimum duration for completing the degree, a student may repeat those courses of the previous semester(s) in which he/she had secured the grade 'F', provided the course load does not exceed the maximum limit of credit hours in a semester. Repetition of lowest grade(s) will be allowed after completing 8th semester if the CGPA is less than 2.50 i.e., degree requirement.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">The course grades that a student earns in the repeated courses shall replace the previously earned course grades. However, the previous grade shall stand if the repeated grade is less than the previous one.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">The prerequisite courses in which the student has failed, will have to be cleared immediately at the next available opportunity, provided that his maximum workload, including the courses being repeated by the student, will not exceed the normal workload.</font>
                                        </li>
                                    </ol>
                                </li><br />
                                <li><strong>
                                        <h5 class="title">Academic Standing:</h5>
                                    </strong>
                                    <ol id="custom-list">
                                        <li>
                                            <font class="rules-para">Grade Point average (GPA):<br>(a) Maximum grade point average: 4.00<br>(b) Minimum grade point average: 2.50</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">To remain on the rolls of the university a student shall be required to maintain the following minimum CGPA in each semester:</font>
                                        </li>
                                        <table class="my-5 rules-table" style="width:100%; border-collapse:collapse;">
                                            <thead>
                                                <tr>
                                                    <th>Semester</th>
                                                    <th>CGPA</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1<sup>st</sup></td>
                                                    <td>0.75</td>
                                                </tr>
                                                <tr>
                                                    <td>2<sup>nd</sup></td>
                                                    <td>1.00</td>
                                                </tr>
                                                <tr>
                                                    <td>3<sup>rd</sup></td>
                                                    <td>1.25</td>
                                                </tr>
                                                <tr>
                                                    <td>4<sup>th</sup></td>
                                                    <td>1.50</td>
                                                </tr>
                                                <tr>
                                                    <td>5<sup>th</sup></td>
                                                    <td>1.75</td>
                                                </tr>
                                                <tr>
                                                    <td>6<sup>th</sup></td>
                                                    <td>2.00</td>
                                                </tr>
                                                <tr>
                                                    <td>7<sup>th</sup></td>
                                                    <td>2.25</td>
                                                </tr>
                                                <tr>
                                                    <td>8<sup>th</sup></td>
                                                    <td>2.50</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <li>
                                            <font class="rules-para">Student who does not meet the above requirement for promotion shall cease to be on the university rolls. However, he/she may repeat the whole semester only once.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">The course grades that a student earns in the repeated semester shall replace the previously earned course grades.</font>
                                        </li>
                                        <li>
                                            <font class="rules-para">In the 8th semester, if a student fails to achieve the 2.5 CGPA, he shall have to repeat the course/courses with lowest grades, so as to make CGPA of 2.5 within the maximum time period allowed for the degree.</font>
                                        </li>
                                    </ol>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    </div>
    </div>
    </div>
    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include 'footer.php'; ?>

    <script>
        (function() {
            const acc = document.getElementById('nuAccordion');
            const singleOpen = acc?.getAttribute('data-single-open') === 'true';

            function setMaxHeight(panel, expanded) {
                if (expanded) {
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                } else {
                    panel.style.maxHeight = '0px';
                }
            }

            function toggleItem(item) {
                const isOpen = item.getAttribute('aria-expanded') === 'true';
                const btn = item.querySelector('.nu-acc-button');
                const panel = item.querySelector('.nu-acc-panel');
                if (singleOpen) {
                    acc.querySelectorAll('.nu-acc-item[aria-expanded="true"]').forEach(other => {
                        if (other !== item) {
                            other.setAttribute('aria-expanded', 'false');
                            const b = other.querySelector('.nu-acc-button');
                            const p = other.querySelector('.nu-acc-panel');
                            b.setAttribute('aria-expanded', 'false');
                            setMaxHeight(p, false);
                        }
                    });
                }
                item.setAttribute('aria-expanded', String(!isOpen));
                btn.setAttribute('aria-expanded', String(!isOpen));
                setMaxHeight(panel, !isOpen);
            }
            acc.querySelectorAll('.nu-acc-item').forEach(item => {
                const panel = item.querySelector('.nu-acc-panel');
                setMaxHeight(panel, false);
                const btn = item.querySelector('.nu-acc-button');
                btn.addEventListener('click', () => toggleItem(item));
                btn.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleItem(item);
                    }
                });
            });
            const hash = location.hash && document.querySelector(location.hash);
            if (hash && hash.classList.contains('nu-acc-panel')) {
                const item = hash.closest('.nu-acc-item');
                toggleItem(item);
                setTimeout(() => hash.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                }), 100);
            }
            window.addEventListener('resize', () => {
                acc.querySelectorAll('.nu-acc-item[aria-expanded="true"] .nu-acc-panel').forEach(p => {
                    setMaxHeight(p, true);
                });
            });
        })();
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        function loadSectionFromHash() {
            var hash = window.location.hash.substring(1);
            if (hash) {
                var $targetLi = $('ul li[data-target="' + hash + '"]');
                if ($targetLi.length > 0) {
                    $targetLi.trigger('click');
                }
            }
        }
        $(document).ready(function() {
            setTimeout(hideLoader, 200);
            $('.back-to-top').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 150);
                return false;
            });
            $("ul li").click(function() {
                var targetId = $(this).data("target");
                $(this).siblings().removeClass('active');
                $(this).siblings().css({
                    'background-color': 'transparent',
                    'color': 'black'
                });
                $(this).addClass('active');
                $(this).css({
                    'background-color': '#0C7347',
                    'color': 'white'
                });
                $(".content").hide();
                $("#" + targetId).show();
                $("#" + targetId + "-content").show();
                $('html, body').animate({
                    scrollTop: $("#" + targetId + "-content").offset().top - 100
                }, 500);
                return false;
            });
            loadSectionFromHash();
            $(window).on('hashchange', function() {
                loadSectionFromHash();
            });
        });
    </script>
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
</body>

</html>