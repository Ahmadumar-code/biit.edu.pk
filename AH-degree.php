<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Join the Department of Allied Health at BIIT. Offering BS Biochemistry, BS Biotechnology, BS Microbiology and BS Medical Laboratory Technology (MLT) programs." />
    <title>Department of Allied Health | Barani Institute of Information Technology</title>

    <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">

    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
    <link rel="apple-touch-icon" href="assets/img/about/BIIT_logo.png">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        /* ---------- preloader & animations ---------- */
        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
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

        .whatsapp-icon:hover { transform: scale(1.2); }
        .whatsapp-icon:hover img { transform: scale(1.2); }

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
            border-top: 6px solid #0c7347;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .white-icon { color: white; }
        .enhanced-logo img { width: 150px; height: auto; }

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

        /* ---------- INTRO SECTION ---------- */
        #eng-container {
            line-height: 1.6;
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
        }

        .best-deal {
            background-color: transparent !important;
            padding: 40px 0px !important;
            margin-top: 0 !important;
        }

        .eng-intro-section {
            background-color: white;
            padding: 0px 0;
            text-align: center;
            color: #000;
        }

        .eng-intro-section p { font-size: 15pt !important; }

        .eng-intro-heading {
            color: #0c7347;
            text-align: center;
            margin-top: 20px !important;
            margin-bottom: 20px !important;
            padding-top: 40px;
        }

        /* ========== FIXED: TAB DESIGN - NO GAPS ========== */
        /* Remove ALL gaps between tabs */
        .programs-degree {
            display: flex !important;
            padding: 0 !important;
            margin: 0 !important;
            border: 1px solid #0c7347 !important;
            border-radius: 0px !important;
            overflow: hidden;
            width: 100%;
            background-color: #ffffff !important;
        }

        .programs-degree .tab-items-row {
            display: flex !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            gap: 0 !important;
        }

        .programs-degree .nav-item {
            flex: 1 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            list-style: none !important;
        }

        .programs-degree .nav-link {
            border: none !important;
            border-right: 1px solid #e0e0e0 !important;
            border-radius: 0 !important;
            margin: 0 !important;
            padding: 12px 8px !important;
            text-align: center;
            width: 100%;
            transition: all 0.3s ease;
            color: #333333 !important;
            background-color: #ffffff !important;
            font-weight: 500;
            display: block;
            outline: none !important;
            box-shadow: none !important;
        }

        /* Remove right border from last tab */
        .programs-degree .nav-item:last-child .nav-link {
            border-right: none !important;
        }

        /* Active tab styling */
        body .programs-degree .nav-link.active,
        body .programs-degree .nav-link.active:hover,
        body .programs-degree .nav-link.active:focus,
        body .programs-degree .nav-link.active:active {
            background-color: #0c7347 !important;
            background: #0c7347 !important;
            color: #ffffff !important;
            border: none !important;
            border-right: 1px solid #0c7347 !important;
            font-weight: 600 !important;
            outline: none !important;
            box-shadow: none !important;
        }

        body .programs-degree .nav-item:last-child .nav-link.active {
            border-right: none !important;
        }

        /* Hover state */
        body .programs-degree .nav-link:hover {
            background-color: #f5f5f5 !important;
            color: #000000 !important;
            border: none !important;
            border-right: 1px solid #e0e0e0 !important;
        }

        body .programs-degree .nav-item:last-child .nav-link:hover {
            border-right: none !important;
        }

        /* ===== FIXED: Navbar padding and margin issues ===== */
        .fixed-navbar {
            border-bottom: 2px solid #0c7347;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;
            padding: 5px 10px !important;
            z-index: 1000;
            width: 100%;
        }

        .degree-bs { 
            color: #0c7347; 
            font-size: medium; 
        }

        .degree-head { 
            margin-bottom: 5px !important; 
            padding-bottom: 0 !important; 
        }
        .degree-head h3 { 
            margin-bottom: 0 !important; 
        }
        .course-container { 
            padding-top: 0 !important; 
            margin-top: -5px !important; 
        }
        .nav-wrapper { 
            margin-top: 0 !important; 
            padding-top: 0 !important; 
        }

        .degree-section .degree-head + .course-container {
            margin-top: -10px !important;
        }

        body {
            padding-top: 70px !important;
        }

        /* RESPONSIVE */
        @media (min-width: 768px) and (max-width: 991px) {
            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin-top: 25px;
                width: 730px;
            }
            #eng-container p { font-size: 18px !important; }
            .fixed-navbar {
                border-bottom: 2px solid #0c7347;
                position: fixed;
                top: 0;
                left: 0;
                background-color: white;
                padding: 5px 15px !important;
                z-index: 1000;
                width: 100% !important;
                margin-left: 0 !important;
            }
        }

        @media (max-width: 768px) {
            .apply-now-btn { font-size: 14px; padding: 8px 16px; }
            .footer-area, .custom-container-footer {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .widget_about .details, .widget_nav_menu, .widget_contact {
                text-align: center !important;
            }
            .programs-degree .nav-link { font-size: 11px !important; padding: 10px 2px !important; }
            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin-top: 25px;
                width: 100%;
            }
            #eng-container p { font-size: 16px !important; }
            .fixed-navbar {
                width: 100% !important;
                margin-left: 0 !important;
                padding: 5px 10px !important;
            }
        }

        @media (max-width: 480px) {
            .fixed-navbar {
                width: 100% !important;
                margin-left: 0 !important;
                padding: 5px 10px !important;
            }
            #main-head { font-size: 24px !important; }
            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin-top: 25px;
                width: 100%;
            }
            #eng-container p { font-size: 16px !important; }
            body {
                padding-top: 60px !important;
            }
            .programs-degree .nav-link { font-size: 9px !important; padding: 8px 2px !important; }
        }

        .degree-navbar .navbar { padding: 0 !important; }
        .degree-navbar { margin-top: 0 !important; }
        .degree-navbar .navbar-area {
            margin-top: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        .degree-navbar .navbar-area .nav-container {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .degree-navbar .navbar-area .navbar-shape {
            top: 0 !important;
            margin-top: 0 !important;
        }
        .degree-navbar .navbar-area .enhanced-logo,
        .degree-navbar .navbar-area .logo a img {
            margin-top: 0 !important;
            height: 55px !important;
            width: auto !important;
        }
        .degree-navbar .navbar-area .navbar-shape { display: block !important; }
        .section.best-deal { padding: 20px 0 !important; margin-top: 0 !important; }
        .degree-navbar {
            margin-top: 0 !important;
            margin-left: 0 !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            position: fixed !important;
        }
        .degree-navbar .navbar, .degree-navbar .navbar-area, .degree-navbar .nav-container {
            margin: 0 !important;
            padding: 0 !important;
        }
        .degree-navbar .navbar-shape {
            display: block !important;
            margin: 0 !important;
            top: 0 !important;
            left: 0 !important;
        }
    </style>

    <!-- Meta Pixel Code -->
    <script>
        !function(f, b, e, v, n, t, s) {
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
</head>

<body>
    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="preloader">
        <div class="loader"></div>
    </div>

    <!-- ===== INTRO SECTION ===== -->
    <div class="section best-deal">
        <div class="container">
            <section class="intro-section eng-intro-section">
                <h1 class="eng-intro-heading fs-1" id="main-head">Department of Allied Health</h1>
                <div class="container rounded-3 shadow h-100" id="eng-container">
                    <div class="green-background bg-white py-3 px-4" id="content">
                        <p>
                            The Department of Allied Health at Barani Institute of Information Technology (BIIT) is dedicated to cultivating healthcare professionals who are well-prepared to make substantial contributions to the medical field. Our programs combine rigorous academic training with hands-on clinical and laboratory experience, ensuring students meet the highest standards in patient care, diagnostics, and medical technology.
                        </p>
                        <p>
                            Students in this department gain practical expertise in both clinical and laboratory environments, building skills that support long-term personal and professional growth in the healthcare sector.
                        </p>
                        <p><strong>Department of Allied Health is currently offering the following programs:</strong><br /></p>
                        <p class="ps-3">
                            I. BS Biochemistry <br />
                            II. BS Biotechnology <br />
                            III. BS Microbiology <br />
                            IV. BS Medical Laboratory Technology (MLT) <br />
                        </p>
                        <p>The above-mentioned programs have been approved by the Higher Education Commission (HEC) of Pakistan.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- ===== PROGRAMS SECTION ===== -->
    <div class="section best-deal degree-section">
        <div class="container">
            <div class="row justify-content-center degree-head" style="margin-bottom: 5px !important;">
                <h3 class="green-color" style="margin-bottom: 0 !important;">Explore Allied Health Programs at BIIT!</h3>
            </div>

            <div class="container course-container scroll-behavior" style="padding-top: 0 !important; margin-top: -5px !important;">
                <div class="nav-wrapper" style="margin-top: 0 !important; padding-top: 0 !important;">
                    <ul class="nav nav-tabs programs-degree" role="tablist">
                        <div class="tab-items-row" style="display: flex; width: 100%; margin: 0; padding: 0;">
                            <li class="nav-item" role="presentation" style="flex: 1; margin: 0; padding: 0; list-style: none;">
                                <a href="#biochemistry" class="nav-link active" id="biochemistry-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="biochemistry" aria-selected="true">
                                    BS Biochemistry
                                </a>
                            </li>
                            <li class="nav-item" role="presentation" style="flex: 1; margin: 0; padding: 0; list-style: none;">
                                <a href="#biotechnology" class="nav-link" id="biotechnology-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="biotechnology" aria-selected="false">
                                    BS Biotechnology
                                </a>
                            </li>
                            <li class="nav-item" role="presentation" style="flex: 1; margin: 0; padding: 0; list-style: none;">
                                <a href="#microbiology" class="nav-link" id="microbiology-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="microbiology" aria-selected="false">
                                    BS Microbiology
                                </a>
                            </li>
                            <li class="nav-item" role="presentation" style="flex: 1; margin: 0; padding: 0; list-style: none;">
                                <a href="#mlt" class="nav-link" id="mlt-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="mlt" aria-selected="false">
                                    BS MLT
                                </a>
                            </li>
                        </div>
                    </ul>
                </div>
            </div>
            <br/>

            <div id="main-content" class="container"></div>
        </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include "footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const $container = $('.section.best-deal.degree-section');
            let currentProgram = 'BIOCHEMISTRY';

            function showLoader() { $('.preloader').fadeIn(200); }
            function hideLoader() { $('.preloader').fadeOut(200); }

            function getActiveProgram() {
                const hash = window.location.hash.substring(1).toUpperCase();
                const urlParam = new URLSearchParams(window.location.search).get('program');
                const validPrograms = ['BIOCHEMISTRY', 'BIOTECHNOLOGY', 'MICROBIOLOGY', 'MLT'];
                const program = (hash || urlParam || '').toUpperCase();
                return validPrograms.includes(program) ? program : 'BIOCHEMISTRY';
            }

            const programMap = {
                'BIOCHEMISTRY': {
                    tabId: 'biochemistry-tab',
                    content: 'biochemistry-content.html',
                    title: 'BS Biochemistry'
                },
                'BIOTECHNOLOGY': {
                    tabId: 'biotechnology-tab',
                    content: 'biotechnology-content.html',
                    title: 'BS Biotechnology'
                },
                'MICROBIOLOGY': {
                    tabId: 'microbiology-tab',
                    content: 'bsmicrobiology-content.html',
                    title: 'BS Microbiology'
                },
                'MLT': {
                    tabId: 'mlt-tab',
                    content: 'bsMLT-content.html',
                    title: 'BS Medical Laboratory Technology'
                }
            };

            function loadContent(program, callback) {
                showLoader();
                if (!programMap[program]) {
                    console.error('Invalid program:', program);
                    hideLoader();
                    return;
                }
                $.ajax({
                    url: programMap[program].content,
                    method: 'GET',
                    success: function(response) {
                        $container.find('#main-content').html(response);
                        if (typeof callback === 'function') callback();
                        scrollToContent();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading content:', error);
                        $container.find('#main-content').html('<div class="alert alert-danger">Failed to load content. Please try again later.</div>');
                        hideLoader();
                    }
                });
            }

            function setActiveTab(program) {
                if (!programMap[program]) return;
                $container.find('.nav-link').removeClass('active');
                $('#' + programMap[program].tabId).addClass('active');
                history.replaceState(null, null, '#' + program.toLowerCase());
                currentProgram = program;
                document.title = programMap[program].title + ' | Barani Institute of Information Technology';
            }

            function scrollToContent() {
                $('html, body').animate({
                    scrollTop: $container.find('#main-content').offset().top - 20
                }, 300);
            }

            function showTabContent(program) {
                setActiveTab(program);
                loadContent(program, hideLoader);
            }

            $(window).on('load', function() {
                const activeProgram = getActiveProgram();
                showTabContent(activeProgram);

                $container.find('.tab-items-row .nav-link').click(function(e) {
                    e.preventDefault();
                    const tabId = $(this).attr('id');
                    let program;
                    if (tabId === 'biochemistry-tab') program = 'BIOCHEMISTRY';
                    else if (tabId === 'biotechnology-tab') program = 'BIOTECHNOLOGY';
                    else if (tabId === 'microbiology-tab') program = 'MICROBIOLOGY';
                    else if (tabId === 'mlt-tab') program = 'MLT';
                    
                    if (program && program !== currentProgram) {
                        showTabContent(program);
                    }
                });

                $(window).on('hashchange', function() {
                    const newProgram = window.location.hash.substring(1).toUpperCase();
                    if (['BIOCHEMISTRY', 'BIOTECHNOLOGY', 'MICROBIOLOGY', 'MLT'].includes(newProgram) && newProgram !== currentProgram) {
                        showTabContent(newProgram);
                    }
                });
            });
        });
    </script>
    <script src="assets/js/main.js"></script>
</body>

</html>