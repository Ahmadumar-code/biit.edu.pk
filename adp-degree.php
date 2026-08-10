<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Join us to experience academic excellence and innovation at BIIT." />
    <title>Barani Institute of Information Technology</title>
    <link rel="icon" href="assets/img/about/BIIT_logo.webp" sizes="30x30" type="image/png">
    <link rel="apple-touch-icon" href="assets/img/about/BIIT_logo.webp">

    <!-- CSS Links -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        /* WhatsApp Icon Animation */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .whatsapp-icon {
            position: fixed;
            right: 20px;
            bottom: 20px;
            border-radius: 50%;
            padding: 10px;
            z-index: 1000;
            transition: transform 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }

        .whatsapp-icon img {
            width: 60px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .whatsapp-icon:hover,
        .whatsapp-icon:hover img {
            transform: scale(1.2);
        }

        /* Preloader Styles */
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

        /* Degree Program Header */
        .degree-headers {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .degree-header {
            color: #fff;
            background-color: #0c7347;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 20px;
            margin: 0 10px;
            white-space: nowrap;
        }

        .degree-divider {
            width: 4px;
            height: 60px;
            background-color: #0c7347;
        }

        /* Tab Navigation */
        .program-tabs {
            display: flex;
            justify-content: space-between;
            width: 100%;
            flex-wrap: wrap;
        }

        .program-tabs .nav-item {
            flex: 1;
            min-width: 200px;
            text-align: center;
            margin-bottom: 10px;
        }

        .program-tabs .nav-link {
            color: black;
            font-weight: 500;
            text-decoration: none;
            padding: 10px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .program-tabs .nav-link.active {
            background-color: #0c7347;
            color: white;
            border-color: #0c7347;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .degree-headers {
                flex-direction: column;
                align-items: stretch;
            }

            .degree-divider {
                width: 100%;
                height: 4px;
                margin: 10px 0;
            }

            .program-tabs .nav-item {
                flex: 1 1 100%;
            }

            .apply-now-btn {
                font-size: 14px;
                padding: 8px 16px;
            }

            .footer-area,
            .custom-container-footer {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }

            .widget_about .details,
            .widget_nav_menu,
            .widget_contact {
                text-align: center !important;
            }

            .nav-link {
                font-size: small !important;
            }

            .header-tab-btn {
                font-size: 12px !important;
                margin-right: 0px !important;
                padding: 9px !important;
                width: 79px !important;
            }

            .header-tab-divider {
                margin: 0px -2px !important;
            }
        }
.navbar-shape{
    height: 125px !important;
}
        .fixed-navbar {
            border-bottom: 2px solid #0c7347;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;
            padding: 10px 20px;
            z-index: 1000;
            width: 100%;
        }
    </style>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '2080190786063875');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=2080190786063875&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="section best-deal degree-section">
        <div class="container">
            <div class="row justify-content-center degree-head mb-3">
                <h3 class="green-color">Fuel Your Passion: Delve into the Degree Programs at BIIT!</h3>
            </div>

            <div class="container mt-4 course-container scroll-behavior">
                <div class="nav-wrapper">
                    <ul class="nav nav-tabs programs-degree" role="tablist" style="list-style: none; padding: 0; border: 2px solid #0c7347;">
                        <!-- Degree Headers -->
                        <!-- Div containing ADP(CS) and ADP(AI), displayed on the same line -->
                        <div style="display: flex; width:100%; justify-content: center; align-items: center;">
                            <div class="button-with" style="width:67%; display: flex;justify-content: center;">
                                <h4 style="color:#fff;width:120px; background-color: #0c7347; padding: 10px 20px; border-radius: 5px; font-size:20px; margin-right: 10px;" class="header-tab-btn">ADP (CS)</h4>
                            </div>
                            <!-- Vertical Green Line -->
                            <div style="width: 4px; height: 90px; background-color: #0c7347; margin: 0 10px;" class="header-tab-divider"></div>

                            <div class="button-w" style="width:33%;display: flex;justify-content: center;">
                                <h4 style="color:#fff;width:120px; background-color: #0c7347; padding: 10px 20px; border-radius: 5px; font-size:20px; margin-right: 10px;" class="header-tab-btn">ADP (AI)</h4>
                            </div>
                        </div>

                        <!-- Program Tabs -->
                        <!-- <div class="program-tabs"> -->
                        <div style="display: flex; justify-content: space-between; width: 100%; ">
                            <li class="nav-item" id="nav-items" role="presentation" style="text-align: center; margin-bottom: 10px; list-style: none; flex: 1;">

                                <a href="#" class="nav-link active" id="mobile-app-development" data-bs-toggle="tab" data-bs-target="#mobile-app-development" type="button" role="tab" aria-controls="mobile-app-development" aria-selected="true" style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd; overflow:hidden;    height: 100%;">
                                    ADP CS (Mobile App Development)
                                </a>
                            </li>

                            <!-- <li class="nav-item" role="presentation">
                                <a href="degree#ADP-MAD" class="nav-link" id="mobile-app-development" data-bs-toggle="tab" role="tab" aria-selected="false">
                                    ADP (Mobile App Development)
                                </a>
                            </li> -->

                            <li class="nav-item" id="nav-items" role="presentation" style="text-align: center; margin-bottom: 10px; list-style: none; flex: 1;">

                                <a href="#" class="nav-link active" id="web-development" data-bs-toggle="tab" data-bs-target="#web-development" type="button" role="tab" aria-controls="web-development" aria-selected="true" style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd; overflow:hidden;    height: 100%;">
                                    ADP CS (Web Development)
                                </a>
                            </li>


                            <!-- <li class="nav-item" role="presentation">
                                <a href="degree#ADP-WD" class="nav-link" id="web-development" data-bs-toggle="tab" role="tab" aria-selected="false">
                                    ADP (Web Development)
                                </a>
                            </li> -->

                            <li class="nav-item" id="nav-items" role="presentation" style="text-align: center; margin-bottom: 10px; list-style: none; flex: 1;">

                                <a href="#" class="nav-link active" id="artificial-intelligence" data-bs-toggle="tab" data-bs-target="#artificial-intelligence" type="button" role="tab" aria-controls="artificial-intelligence" aria-selected="true" style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd; overflow:hidden;    height: 100%;">
                                    ADP (Artificial Intelligence)
                                </a>
                            </li>


                            <!-- <li class="nav-item" role="presentation">
                                <a href="degree#ADP-AI" class="nav-link active" id="artificial-intelligence" data-bs-toggle="tab" role="tab" aria-selected="true">
                                    ADP (Artificial Intelligence)
                                </a>
                            </li> -->

                        </div>
                    </ul>
                </div>
            </div>

            <div id="main-content" class="container mt-3"></div>
        </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.webp" alt="WhatsApp">
    </a>

    <?php include "footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const $container = $('.section.best-deal.degree-section');
            let currentProgram = 'ADP-WD'; // Track current program

            // Show/hide loader
            function showLoader() {
                $container.find('.preloader').fadeIn(300);
            }

            function hideLoader() {
                $container.find('.preloader').fadeOut(100);
            }

            // Get program from URL (hash or query param)
            function getActiveProgram() {
                const hash = window.location.hash.substring(1).toUpperCase();
                const urlParam = new URLSearchParams(window.location.search).get('program');

                // Validate program codes
                const validPrograms = ['ADP-AI', 'ADP-WD', 'ADP-MAD'];
                const program = hash || urlParam;

                return validPrograms.includes(program) ? program : 'ADP-WD';
            }

            // Map program codes to tab IDs and content files
            const programMap = {
                'ADP-AI': {
                    tabId: 'artificial-intelligence',
                    content: 'adp-artificial-intelligence-content.html',
                    title: 'ADP (Artificial Intelligence)'
                },
                'ADP-WD': {
                    tabId: 'web-development',
                    content: 'adp-web-development-content.html',
                    title: 'ADP (Web Development)'
                },
                'ADP-MAD': {
                    tabId: 'mobile-app-development',
                    content: 'adp-mobile-app-development-content.html',
                    title: 'ADP (Mobile App Development)'
                }
            };

            // Load content via AJAX
            function loadContent(program, callback) {
                showLoader();

                if (!programMap[program]) {
                    console.error('Invalid program:', program);
                    return;
                }

                const {
                    content
                } = programMap[program];

                $.ajax({
                    url: content,
                    method: 'GET',
                    success: (response) => {
                        $container.find('#main-content').html(response);
                        if (typeof callback === 'function') callback();
                        scrollToContent();
                    },
                    error: (xhr, status, error) => {
                        console.error('Error loading content:', error);
                        $container.find('#main-content').html(`
                            <div class="alert alert-danger">
                                Failed to load content. Please try again later.
                            </div>
                        `);
                        hideLoader();
                    }
                });
            }

            // Set active tab styling
            function setActiveTab(program) {
                if (!programMap[program]) return;

                const {
                    tabId
                } = programMap[program];

                // Reset all tabs
                $container.find('.nav-link').removeClass('active');

                // Activate selected tab
                $(`#${tabId}`).addClass('active');

                // Update URL hash without page reload
                history.replaceState(null, null, `#${program}`);
                currentProgram = program;

                // Update page title
                document.title = `${programMap[program].title} | Barani Institute of Information Technology`;
            }

            // Scroll to content area
            function scrollToContent() {
                $('html, body').animate({
                    scrollTop: $container.find('#main-content').offset().top - 20
                }, 300);
            }

            // Main tab switching function
            function showTabContent(program = 'ADP-AI') {
                showLoader();
                setActiveTab(program);
                loadContent(program, hideLoader);
            }

            // Initialize
            $(window).on('load', function() {
                // Initial load based on URL
                const activeProgram = getActiveProgram();
                showTabContent(activeProgram);
                

                // Handle tab clicks
                $container.find('.nav-link').not('footer a').click(function(e) {
                    e.preventDefault();
                    const tabId = $(this).attr('id');

                    // Determine program from tab ID
                    let program;
                    if (tabId === 'artificial-intelligence') program = 'ADP-AI';
                    else if (tabId === 'web-development') program = 'ADP-WD';
                    else if (tabId === 'mobile-app-development') program = 'ADP-MAD';

                    if (program && program !== currentProgram) {
                        showTabContent(program);
                    }
                });

                // Handle hash changes
                $(window).on('hashchange', function() {
                    const newProgram = window.location.hash.substring(1).toUpperCase();
                    if (['ADP-AI', 'ADP-WD', 'ADP-MAD'].includes(newProgram) && newProgram !== currentProgram) {
                        showTabContent(newProgram);
                    }
                });
            });
        });
    </script>

    <!-- main js -->
    <script src="assets/js/main.js"></script>
</body>

</html>