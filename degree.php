<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Join the Department of Computer Science at BIIT. Offering BSCS (General Computing), BSCS (AI), BSCS (Software Engineering), and BET (Information) programs." />
    <title>Department of Computer Science | Barani Institute of Information Technology</title>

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

        /* CHANGED TO BLACK COLOR */
        .eng-intro-heading {
            color: #000000 !important;
            text-align: center;
            margin-top: 20px !important;
            margin-bottom: 20px !important;
            padding-top: 40px;
        }

        /* ---------- AH-STYLE TABS DESIGN ---------- */
        ul.programs-degree {
            border: 1px solid #0c7347 !important; /* Green outer box border */
            padding: 0 !important;
            background-color: #ffffff !important;
            border-radius: 0px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            overflow: hidden;
            display: flex !important;
            width: 100% !important;
            align-items: stretch !important;
            position: relative;
            padding-bottom: 5px !important; /* Bottom line continuous space */
        }

        .programs-degree .nav-item {
            flex: 1 1 0px !important;
            display: flex !important;
            align-items: stretch !important;
        }

        /* Inactive Tabs */
        body .programs-degree .nav-link {
            border: none !important;
            border-right: 1px solid #d3d3d3 !important; /* Separator */
            border-bottom: 1px solid #e0e0e0 !important; /* Inactive tab bottom line */
            color: #333333 !important;
            background-color: #ffffff !important;
            font-weight: 500;
            padding: 12px 8px !important;
            text-align: center;
            border-radius: 0px !important;
            transition: all 0.3s ease;
            display: flex !important;
            align-items: center !important;     /* Center vertically */
            justify-content: center !important; /* Center horizontally */
            width: 100% !important;
            height: 100% !important;
            margin: 0 !important;
            outline: none !important;
            box-shadow: none !important;
            line-height: 1.2 !important;
            font-size: 14px;
            text-decoration: none !important;
        }

        /* Remove right border on the last tab */
        .programs-degree .nav-item:last-child .nav-link {
            border-right: none !important;
        }

        /* Hover State - CHANGED TO BLACK COLOR */
        body .programs-degree .nav-link:hover {
            background-color: #f0f7f4 !important;
            color: #000000 !important;
        }

        /* Active Tab State (Solid Green) */
        body .programs-degree .nav-link.active,
        body .programs-degree .nav-link.active:hover,
        body .programs-degree .nav-link.active:focus {
            background-color: #0c7347 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-bottom: none !important;
        }

        /* RESPONSIVE */
       

        @media (max-width: 768px) {
            .apply-now-btn { font-size: 14px; padding: 8px 16px; }
            .footer-area, .custom-container-footer {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .widget_about .details, .widget_nav_menu, .widget_contact {
                text-align: center !important;
            }
            body .programs-degree .nav-link { font-size: 12px !important; padding: 8px 4px !important; }
            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin-top: 25px;
                width: 100%;
            }
            #eng-container p { font-size: 16px !important; }
        }

       .fixed-navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    z-index:9999;
    background:#fff;
    border-bottom:2px solid #0c7347;
}

/* Push page below fixed navbar */
body{
    padding-top:95px;
}

/* Mobile */
@media (max-width:767px){

    body{
        padding-top:78px;
    }

    .fixed-navbar{
        padding:0 !important;
    }

    .fixed-navbar .navbar{
        min-height:78px;
        display:flex;
        align-items:center;
        padding:0 15px !important;
    }

    .fixed-navbar .logo{
        margin:0 !important;
    }

    .fixed-navbar .logo img{
        height:58px !important;
        width:auto !important;
    }

    .fixed-navbar .enhanced-logo img{
        height:58px !important;
        width:auto !important;
    }

    .fixed-navbar .responsive-mobile-menu{
        margin-left:auto;
        display:flex;
        align-items:center;
    }

    .fixed-navbar .menu.toggle-btn{
        margin:0 !important;
        top:0 !important;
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
        }
        .degree-navbar .navbar-area .navbar-shape {
            top: 0 !important;
            margin-top: 0 !important;
        }
        .degree-navbar .navbar-area .enhanced-logo,
        .degree-navbar .navbar-area .logo a img {
            margin-top: 0 !important;
            height: 80px !important;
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
            z-index: 1000 !important;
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
        /* CHANGED TO BLACK COLOR */
        .degree-bs { color: #000000 !important; font-size: medium; margin-top: -100px; }
        .degree-head { margin-bottom: 20px !important; padding-bottom: 0 !important; }
        .degree-head h3, .degree-head h2 { margin-bottom: 0 !important; }
        .course-container { padding-top: 0 !important; margin-top: 0 !important; }
        .programs-degree { padding-top: 0 !important; margin-top: 0 !important; }
        .nav-wrapper { margin-top: 0 !important; padding-top: 0 !important; }
        /* CHANGED TO BLACK COLOR */
        .green-color { color: #0c7347 !important; }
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
</head>

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>

    <!-- ========== INTRO AREA ========== -->
    <div class="section best-deal">
        <div class="container">
            <section class="intro-section eng-intro-section">
               <h1 class="eng-intro-heading fs-1" id="main-head" style="color: #0c7347 !important;">Department of Computer Science</h1>
                <div class="container rounded-3 shadow h-100" id="eng-container">
                    <div class="green-background bg-white py-3 px-4" id="content">
                        <p>
                            The Department of Computer Science at Barani Institute of Information Technology (BIIT) is committed to academic excellence, innovation, and the preparation of skilled professionals ready to meet the evolving demands of the computing industry. Our programs blend strong theoretical foundations with hands-on practical experience, empowering students to excel in research, industry, and entrepreneurship.
                        </p>
                        <p>Department of Computer Science is currently offering the following programs:<br /></p>
                        <p class="ps-3">
                            I. BSCS (General Computing) <br />
                            II. BSCS (Artificial Intelligence) <br />
                            III. BSCS (Software Engineering) <br />
                            IV. BET (Information) <br />
                        </p>
                        <p>The above-mentioned programs have been approved by the Higher Education Commission (HEC) of Pakistan.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- ========== PROGRAMS SECTION (AH-STYLE TABS) ========== -->
    <div class="section best-deal degree-section">
        <div class="container">
            <div class="row justify-content-center degree-head" style="margin-bottom: 20px !important;">
                <h2 class="green-color" style="font-size:30px; margin-bottom: 0 !important;" id="main-head">Fuel Your Passion: Delve into the Degree Programs at BIIT!</h2>
            </div>

            <div class="container course-container scroll-behavior" style="padding-top: 0 !important; margin-top: 0 !important;">
                <div class="nav-wrapper" style="margin-top: 0 !important; padding-top: 0 !important;">
                    <ul class="nav nav-tabs programs-degree" role="tablist" style="list-style: none;">
                        <li class="nav-item" role="presentation">
                            <a href="#" class="nav-link" id="general-computing" data-program="GC" role="tab">
                                BSCS (General Computing)
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#" class="nav-link active" id="artificial-intelligence" data-program="AI" role="tab">
                                BSCS (Artificial Intelligence)
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#" class="nav-link" id="software-engineering" data-program="SE" role="tab">
                                BSCS (Software Engineering)
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#" class="nav-link" id="bet-i" data-program="BET-I" role="tab">
                                BET (Information)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div id="main-content" class="container mt-3">
                <div class="tab-content">
                    <div id="dynamic-content" class="p-4" style="background: #f8f9fc; border-radius: 16px;">
                        <!-- Dynamic content loads here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include "footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function showLoader() {
            $('.preloader').fadeIn(100);
        }

        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        function setActiveTab(selectedTabElement) {
            $('.nav-link').removeClass('active');
            $(selectedTabElement).addClass('active');
        }

        function loadContent(contentUrl, clickedTabElement, programKey) {
            showLoader();
            $.ajax({
                url: contentUrl,
                method: 'GET',
                success: function(response) {
                    $('#dynamic-content').html(response);
                    setActiveTab(clickedTabElement);
                    hideLoader();
                },
                error: function() {
                    $('#dynamic-content').html(
                        '<p class="text-center text-danger">Error loading content. Please refresh.</p>'
                    );
                    hideLoader();
                }
            });
        }

        const contentMap = {
            'GC': {
                url: 'general-computing-content.html',
                tabSelector: '#general-computing',
                title: 'BSCS (General Computing)'
            },
            'AI': {
                url: 'artificial-intelligence-content.html',
                tabSelector: '#artificial-intelligence',
                title: 'BSCS (Artificial Intelligence)'
            },
            'SE': {
                url: 'software-engineering-content.html',
                tabSelector: '#software-engineering',
                title: 'BSCS (Software Engineering)'
            },
            'BET-I': {
                url: 'BET-I-content.html',
                tabSelector: '#bet-i',
                title: 'BET (Information)'
            }
        };

        const defaultProgram = 'AI';

        function getActiveProgram() {
            const hash = window.location.hash.substring(1).toUpperCase();
            const params = new URLSearchParams(window.location.search);
            const urlParam = params.get('program') ? params.get('program').toUpperCase() : null;
            const program = hash || urlParam;
            return contentMap[program] ? program : defaultProgram;
        }

        $(document).ready(function() {
            const activeProgram = getActiveProgram();
            const initialTabSelector = contentMap[activeProgram].tabSelector;
            const initialTabElement = $(initialTabSelector);
            const initialContentUrl = contentMap[activeProgram].url;

            setActiveTab(initialTabElement);
            document.title = `${contentMap[activeProgram].title} | Barani Institute of Information Technology`;

            showLoader();
            $.ajax({
                url: initialContentUrl,
                method: 'GET',
                success: function(response) {
                    $('#dynamic-content').html(response);
                    hideLoader();
                },
                error: function() {
                    $('#dynamic-content').html(
                        '<p class="text-center text-danger">Error loading default content.</p>'
                    );
                    hideLoader();
                }
            });

            $('.nav-link').on('click', function(e) {
                e.preventDefault();
                const program = $(this).data('program');
                if (!program || !contentMap[program]) return;

                const targetUrl = contentMap[program].url;
                const targetTabElement = $(contentMap[program].tabSelector);

                loadContent(targetUrl, targetTabElement, program);

                history.replaceState(null, null, `#${program}`);
                document.title = `${contentMap[program].title} | Barani Institute of Information Technology`;
            });

            $(window).on('hashchange', function() {
                const newProgram = window.location.hash.substring(1).toUpperCase();
                if (contentMap[newProgram]) {
                    const tabElement = $(contentMap[newProgram].tabSelector);
                    const contentUrl = contentMap[newProgram].url;
                    setActiveTab(tabElement);
                    showLoader();
                    $.ajax({
                        url: contentUrl,
                        method: 'GET',
                        success: function(response) {
                            $('#dynamic-content').html(response);
                            hideLoader();
                        },
                        error: function() {
                            $('#dynamic-content').html(
                                '<p class="text-center text-danger">Error loading content.</p>'
                            );
                            hideLoader();
                        }
                    });
                    document.title = `${contentMap[newProgram].title} | Barani Institute of Information Technology`;
                }
            });

            $(document).on('click', '.apply-now-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const url = $(this).attr('href');
                if (url) {
                    window.open(url, '_blank');
                }
            });
        });
    </script>

    <script src="assets/js/main.js"></script>
</body>

</html>