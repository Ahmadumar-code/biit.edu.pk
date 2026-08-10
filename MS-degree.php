<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Join the Department of Business Administration at BIIT. Offering BBA and BS programs." />
    <title>Department of Business Administration| Barani Institute of Information Technology</title>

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

        /* ---------- TABS DESIGN - FIXED EQUAL WIDTH ---------- */
        ul.programs-degree {
            border: 1px solid #0c7347 !important;
            padding: 0 !important;
            background-color: #ffffff !important;
            border-radius: 0px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            overflow: hidden;
            display: flex !important;
            flex-wrap: wrap !important;
        }

        ul.programs-degree .nav-item {
            flex: 1 1 25% !important;
            min-width: 25% !important;
            max-width: 25% !important;
            text-align: center !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Inactive Tabs (Text Black) */
        body .programs-degree .nav-link {
            border: 1px solid #e0e0e0 !important;
            color: #333333 !important;
            background-color: #ffffff !important;
            background: #ffffff !important;
            font-weight: 500;
            padding: 12px 8px;
            text-align: center;
            border-radius: 0px !important;
            transition: all 0.3s ease;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
            margin: 0 !important;
            outline: none !important;
            box-shadow: none !important;
            font-size: 14px !important;
            min-height: 60px !important;
        }

        /* Hover on Inactive Tabs (Kept Black) */
        body .programs-degree .nav-link:hover {
            background-color: #f5f5f5 !important;
            color: #000000 !important;
        }

        /* ACTIVE TAB (Solid Green Fill with White Text) */
        body .programs-degree .nav-link.active,
        body .programs-degree .nav-link.active:hover,
        body .programs-degree .nav-link.active:focus,
        body .programs-degree .nav-link.active:active {
            background-color: #0c7347 !important;
            background: #0c7347 !important;
            color: #ffffff !important;
            border: 1px solid #0c7347 !important;
            font-weight: 600 !important;
            outline: none !important;
            box-shadow: none !important;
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
        .programs-degree { 
            padding-top: 0 !important; 
            margin-top: 0 !important; 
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





/* ---------- TABS DESIGN ---------- */
        ul.programs-degree {
            border: 1px solid #e2e2e2 !important;
            padding: 0 !important;
            background-color: #fafafa !important;
            border-radius: 8px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            overflow: hidden;
        }

        /* Inactive Tabs (Blue text, thin green underline, faint divider) */
        body .programs-degree .nav-link {
            border: none !important;
            border-right: 1px solid #e2e2e2 !important;
            border-bottom: 3px solid #0c7347 !important;
            color: #000 !important;
            background-color: #ffffff !important;
            background: #ffffff !important;
            font-weight: 500;
            padding: 14px 8px;
            text-align: center;
            border-radius: 0px !important;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            margin: 0 !important;
            outline: none !important;
            box-shadow: none !important;
        }

        /* Remove the divider after the last tab so it doesn't double up with the outer border */
        body .programs-degree .nav-item:last-child .nav-link {
            border-right: none !important;
        }

        /* Rounded outer corners on first and last tab to match the pill-style container */
        body .programs-degree .nav-item:first-child .nav-link {
            border-top-left-radius: 8px !important;
            border-bottom-left-radius: 8px !important;
        }

        body .programs-degree .nav-item:last-child .nav-link {
            border-top-right-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
        }

        /* Hover on Inactive Tabs */
        body .programs-degree .nav-link:hover {
            background-color: #f5f5f5 !important;
            color: #1a5276 !important;
        }

        /* ACTIVE TAB (Solid Green Fill with White Text, rounded corners) */
        body .programs-degree .nav-link.active,
        body .programs-degree .nav-link.active:hover,
        body .programs-degree .nav-link.active:focus,
        body .programs-degree .nav-link.active:active {
            background-color: #0c7347 !important;
            background: #0c7347 !important;
            color: #ffffff !important;
            border: none !important;
            border-bottom: 3px solid #0c7347 !important;
            font-weight: 700 !important;
            outline: none !important;
            box-shadow: none !important;
        }






        /* RESPONSIVE - Tablet */
        @media (max-width: 991px) and (min-width: 769px) {
            ul.programs-degree .nav-item {
                flex: 1 1 25% !important;
                min-width: 25% !important;
                max-width: 25% !important;
            }
            body .programs-degree .nav-link {
                font-size: 13px !important;
                padding: 12px 4px !important;
                min-height: 50px !important;
            }
        }

        /* RESPONSIVE - Mobile (2 tabs per row) */
        @media (max-width: 768px) {
            ul.programs-degree .nav-item {
                flex: 1 1 50% !important;
                min-width: 50% !important;
                max-width: 50% !important;
            }
            
            body .programs-degree .nav-link {
                font-size: 12px !important;
                padding: 10px 4px !important;
                min-height: 55px !important;
                word-wrap: break-word !important;
                white-space: normal !important;
                line-height: 1.3 !important;
            }
            
            /* Fix border issues when 2 items per row */
            ul.programs-degree .nav-item:nth-child(1) .nav-link,
            ul.programs-degree .nav-item:nth-child(3) .nav-link {
                border-right: 1px solid #e0e0e0 !important;
            }
            
            ul.programs-degree .nav-item:nth-child(2) .nav-link,
            ul.programs-degree .nav-item:nth-child(4) .nav-link {
                border-right: none !important;
            }
            
            ul.programs-degree .nav-item:nth-child(1) .nav-link,
            ul.programs-degree .nav-item:nth-child(2) .nav-link {
                border-bottom: 1px solid #e0e0e0 !important;
            }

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
            .apply-now-btn { font-size: 14px; padding: 8px 16px; }
            .footer-area, .custom-container-footer {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .widget_about .details, .widget_nav_menu, .widget_contact {
                text-align: center !important;
            }
        }

        /* RESPONSIVE - Small Mobile */
        @media (max-width: 480px) {
            ul.programs-degree .nav-item {
                flex: 1 1 50% !important;
                min-width: 50% !important;
                max-width: 50% !important;
            }
            body .programs-degree .nav-link {
                font-size: 11px !important;
                padding: 8px 2px !important;
                min-height: 50px !important;
            }
            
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
                <h1 class="eng-intro-heading fs-1" id="main-head">Department of Business Administration</h1>
                <div class="container rounded-3 shadow h-100" id="eng-container">
                    <div class="green-background bg-white py-3 px-4" id="content">
                        <p>
                            The Department of Business Administration at Barani Institute of Information Technology (BIIT) is committed to shaping future leaders who can navigate the complexities of the modern business world. Our programs blend contemporary management theory with real-world case studies, analytical tools, and ethical decision-making frameworks, ensuring graduates are ready to drive innovation and growth.
                        </p>
                        <p>
                            Students gain hands-on experience through industry projects, internships, and collaborative learning environments, equipping them with the strategic mindset and interpersonal skills necessary for success in diverse sectors from finance and marketing to human resources and entrepreneurship.
                        </p>
                        <p><strong>Department of Business Administration is currently offering the following programs:</strong><br /></p>
                        <p class="ps-3">
                            I. BS Accounting and Finance <br />
                            II. BBA (Finance) <br />
                            III. BBA (Marketing) <br />
                            IV. BBA (HR) 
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
            <div class="row justify-content-center degree-head" style="margin-bottom: 20px !important;">
                <h3 class="green-color" style="margin-bottom: 0 !important;">Empowering Leaders, Shaping Futures Explore Our Management Programs</h3>
            </div>

            <div class="container course-container scroll-behavior" style="padding-top: 0 !important; margin-top: 0 !important;">
                <div class="nav-wrapper" style="margin-top: 0 !important; padding-top: 0 !important;">
                    <!-- FIXED: Removed tab-items-row div, using ul directly with flex -->
                    <ul class="nav nav-tabs programs-degree" role="tablist" style="list-style: none; display: flex !important; flex-wrap: wrap !important; padding: 0 !important; margin: 0 !important;">

                        <li class="nav-item" role="presentation" style="flex: 1 1 25% !important; min-width: 25% !important; max-width: 25% !important; text-align: center; list-style: none; margin: 0 !important; padding: 0 !important;">
                            <a href="#bba-fin" class="nav-link active" id="bba-fin-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="bba-fin" aria-selected="true">
                                BBA (Finance)
                            </a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex: 1 1 25% !important; min-width: 25% !important; max-width: 25% !important; text-align: center; list-style: none; margin: 0 !important; padding: 0 !important;">
                            <a href="#bba-hr" class="nav-link" id="bba-hr-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="bba-hr" aria-selected="false">
                                BBA (HR)
                            </a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex: 1 1 25% !important; min-width: 25% !important; max-width: 25% !important; text-align: center; list-style: none; margin: 0 !important; padding: 0 !important;">
                            <a href="#bba-mkt" class="nav-link" id="bba-mkt-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="bba-mkt" aria-selected="false">
                                BBA (Marketing)
                            </a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex: 1 1 25% !important; min-width: 25% !important; max-width: 25% !important; text-align: center; list-style: none; margin: 0 !important; padding: 0 !important;">
                            <a href="#bs-af" class="nav-link" id="bs-af-tab" data-bs-toggle="tab" type="button" role="tab" aria-controls="bs-af" aria-selected="false">
                                BS Accounting & Finance
                            </a>
                        </li>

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

    <?php include 'footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const $container = $('.section.best-deal.degree-section');
            let currentProgram = 'BBA-FIN';

            function showLoader() { $('.preloader').fadeIn(200); }
            function hideLoader() { $('.preloader').fadeOut(200); }

            function getActiveProgram() {
                const hash = window.location.hash.substring(1).toUpperCase();
                const urlParam = new URLSearchParams(window.location.search).get('program');
                const validPrograms = ['BBA-FIN', 'BBA-HR', 'BBA-MKT', 'BS-AF'];
                const program = (hash || urlParam || '').toUpperCase();
                return validPrograms.includes(program) ? program : 'BBA-FIN';
            }

            const programMap = {
                'BBA-FIN': {
                    tabId: 'bba-fin-tab',
                    content: 'bba-finance-content.html',
                    title: 'BBA (Finance)'
                },
                'BBA-HR': {
                    tabId: 'bba-hr-tab',
                    content: 'bba-hr-content.html',
                    title: 'BBA (Human Resource Management)'
                },
                'BBA-MKT': {
                    tabId: 'bba-mkt-tab',
                    content: 'bba-marketing-content.html',
                    title: 'BBA (Marketing)'
                },
                'BS-AF': {
                    tabId: 'bs-af-tab',
                    content: 'bs-accounting-finance-content.html',
                    title: 'BS Accounting & Finance'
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

                $container.find('.nav-link').click(function(e) {
                    e.preventDefault();
                    const tabId = $(this).attr('id');
                    let program;
                    if (tabId === 'bba-fin-tab') program = 'BBA-FIN';
                    else if (tabId === 'bba-hr-tab') program = 'BBA-HR';
                    else if (tabId === 'bba-mkt-tab') program = 'BBA-MKT';
                    else if (tabId === 'bs-af-tab') program = 'BS-AF';
                    
                    if (program && program !== currentProgram) {
                        showTabContent(program);
                    }
                });

                $(window).on('hashchange', function() {
                    const newProgram = window.location.hash.substring(1).toUpperCase();
                    if (['BBA-FIN', 'BBA-HR', 'BBA-MKT', 'BS-AF'].includes(newProgram) && newProgram !== currentProgram) {
                        showTabContent(newProgram);
                    }
                });
            });
        });
    </script>
    <script src="assets/js/main.js"></script>
</body>

</html>