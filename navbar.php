<html lang="en">

<head>
    <meta property="og:title" content="Barani Institute of Information Technology (BIIT) - Rawalpindi">
    <meta property="og:description" content="Barani Institute of Information Technology (BIIT), affiliated with Arid Agriculture University, offers the BSCS (General Computing), BSCS (Artificial Intelligence), and BSCS(Software Engineering) programs. Located in Rawalpindi, BIIT is dedicated to providing quality education in the field of computer science and software engineering.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.biit.edu.pk">
    <meta property="og:image" content="https://biit.edu.pk/assets/img/about/BIIT_logo.png">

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

    <style>
        /* Improved Dropdown Menu Styles */
        .dropdown-menu {
            display: none;
            position: absolute;
            z-index: 1000;
            background-color: #F3F6FB;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            padding: 10px 0;
            min-width: 220px;
            border: none;
            overflow: hidden;
        }

        /* Show dropdown on hover for desktop */
        @media (min-width: 992px) {
            .menu-item.dropdown:hover .dropdown-menu {
                display: block;
            }
        }

        .dropdown-menu.show {
            display: block !important;
        }

        .dropdown-menu.hide-after-click {
            display: none !important;
        }

        .dropdown-item {
            /* display: block;
            padding: 8px 20px;
            color: #0c7347;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 5px 10px;
            border-radius: 5px; */

            display: block;
            width: 100%;             /* Ensures item takes full width */
            padding: 10px 24px;      /* Managed spacing inside the item instead of margin */
            color: #0c7347;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0;               /* FIXED: Removed 10px side margins to stretch background */
            box-sizing: border-box;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: rgba(12, 115, 71, 0.1);
            color: #0c7347;
        }

        .dropdown-item.active {
            background-color: rgba(12, 115, 71, 0.2);
            font-weight: 600;
        }

        /* Main Menu Item */
        .menu-item a {
            font-size: 18px;
            color: #0c7347 !important;
            font-weight: 600;
            padding: 10px 15px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .menu-item a:hover {
            background-color: rgba(12, 115, 71, 0.1);
            border-radius: 8px;
            color: #0c7347;
        }

        .dropdown-toggle::after {
            margin-left: 8px;
        }

        /* =========================================
           FIX FOR MOBILE MENU SCROLLING
           ========================================= */
        @media (max-width: 991px) {

            /* Allow the navbar collapse to scroll independently */
            .navbar-collapse {
                max-height: 40vh;
                /* Limits height to 80% of screen */
                overflow-y: auto !important;
                /* Forces scrollbar */
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch;
                /* Smooth scrolling on iOS */
            }

            .dropdown-menu {
                position: static;
                box-shadow: none;
                background-color: transparent;
            }

            .dropdown-item {
                padding: 8px 15px;
                margin: 2px 0;
            }

            .menu-item a {
                font-size: 15px;
                padding: 8px 0px !important;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .enhanced-logo {
                margin-left: -10px !important;
            }
        }

        @media (max-width: 1200px) {
            .menu-item a {
                font-size: 14px !important;
                padding: 8px 5px !important;
            }
        }
        
        
        
        
        
        
        /* =========================================
   NEW: RESPONSIVE FOR ~720px WIDE VIEWPORTS
   (covers tall portrait phones/tablets, e.g. 720x1640)
   ========================================= */
@media (max-width: 767px) {

    .navbar {
        padding: 10px 0;
        flex-wrap: wrap;
    }

    /* Decorative shape image overlaps content at this width — shrink and reposition */
    .navbar-shape {
        position: absolute;
        height: 70px;
        width: auto;
        max-width: 220px;
        margin-left: 0;
        left: 0;
        top: 0;
        opacity: 0.9;
        z-index: 0;
    }

    .nav-container {
        position: relative;
        z-index: 1;
        flex-wrap: wrap;
        padding-left: 10px;
        padding-right: 10px;
    }

    .logo {
        margin-left: 40px;
    }

    .enhanced-logo {
        height: 55px;
        max-width: 200px;
        margin-top: 10px;
        margin-left: 0 !important;
    }

    .responsive-mobile-menu .menu.toggle-btn {
        margin-top: 10px !important;
    }

    .navbar-collapse {
        max-height: 60vh;
        width: 100%;
    }

    .menu-open {
        flex-direction: column;
        align-items: stretch !important;
        gap: 0 !important;
        width: 100%;
    }

    .menu-item {
        width: 100%;
        text-align: center;
        border-bottom: 1px solid rgba(12, 115, 71, 0.1);
    }

    .menu-item a {
        width: 100%;
        justify-content: center;
        font-size: 16px !important;
        padding: 12px 10px !important;
    }

    .dropdown-menu {
        width: 100%;
    }

    .dropdown-item {
        text-align: center;
        font-size: 15px !important;
    }

    .text-center {
        width: 100%;
        margin-top: 10px;
    }

    .apply-now-btn {
        display: block;
        width: 90%;
        margin: 10px auto 0;
        text-align: center;
    }
}

/* Extra-narrow phones */
@media (max-width: 400px) {
    .navbar-shape {
        display: none; /* pure decoration, drop it entirely to avoid overlap */
    }

    .logo {
        margin-left: 15px;
    }

    .enhanced-logo {
        height: 45px;
        max-width: 160px;
    }
}
        
        
        
        

        /* Demo styles */
        .navbar-area {
            background-color: #F3F6FB !important;
        }

        .container {
            max-width: 1200px;
        }

        .navbar {
            padding: 15px 0;
        }

        .menu-open {
            gap: 18px;
        }

        .btn-base {
            background-color: #0c7347;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
        }

        .btn-base:hover {
            background-color: #095d39;
            color: white;
        }

        .logo {
            margin-left: 20px;
        }
    </style>

</head>

<body>

    <div>
        <nav class="navbar navbar-area navbar-expand-lg bg-gray box-shadow-2" style="background-color:#F3F6FB !important;">

            <img class="navbar-shape" src="assets/img/about/0.png" alt="img" style="height: 125px; width:470px; margin-left:-80px">
            <div class="container nav-container custom-container">
                <div class="responsive-mobile-menu">
                    <button class="menu toggle-btn d-block d-lg-none" data-target="#navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" style="margin-right: 0px; margin-top:35px !important;">
                        <span class="icon-left"></span>
                        <span class="icon-right"></span>
                    </button>
                </div>
                <div class="logo">
                    <a href="index"><img src="assets/img/about/logouni.png" alt="img" class="enhanced-logo" style="height: 80px; width:450px;margin-top:20px"></a>
                </div>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav menu-open ps-lg-8 ms-xl-7 d-flex align-items-center justify-content-center mx-auto" style="gap: 3px;">
                        <div class="menu-item">
                            <a id="menu-home" href="index" class="text-sm">Home</a>
                        </div>
                        <div class="menu-item">
                            <a id="menu-about" href="About-Us" class="text-sm">About Us</a>
                        </div>
                        <div class="menu-item dropdown">
                            <a href="#" class="dropdown-toggle nav-link" id="programsDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 18px ">
                                Admissions
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="programsDropdown">
                                <a href="admission#admission-form" class="dropdown-item">Admission Form</a>
                                <a href="admission#eligibility" class="dropdown-item">Eligibility Criteria</a>
                                <a href="admission#fee-structure" class="dropdown-item">Fee Structure</a>
                                <a href="admission#migration" class="dropdown-item">Migration / Transfer of Students</a>
                                <a href="admission#scholarship" class="dropdown-item">Financial Aid / Scholarships</a>
                                <a href="admission#foreign-applicants" class="dropdown-item">Foreign Applicants</a>
                                <a href="admission#rules" class="dropdown-item">Rules and Regulations</a>
                                <a href="admission#faqs" class="dropdown-item">Admission FAQ's</a>
                            </ul>
                        </div>

                        <div class="menu-item">
                            <a id="menu-admission" href="Contact-Us" class="text-sm">Contact Us</a>
                        </div>

                        <!-- Single dropdown implementation -->
                        <!-- <div class="menu-item dropdown">
                            <a href="#" class="dropdown-toggle nav-link" id="programsDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 18px  ">
                                Programs
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="programsDropdown" style="overflow-Y:scroll; overflow-x:hidden; overflow-wrap: normal; height: 500px;">
                                <a href="adp-degree#ADP-AI" class="dropdown-item">ADP (Artificial Intelligence)</a>
                                <a href="adp-degree#ADP-MAD" class="dropdown-item">ADP CS (Mobile App Development)</a>
                                <a href="adp-degree#ADP-WD" class="dropdown-item">ADP CS (Web Development)</a>
                                <a href="degree#BET-I" class="dropdown-item">BET (Information)</a>
                                <a href="degree#BET-CS" class="dropdown-item">BET (Cyber Security)</a>
                                <a href="degree#AI" class="dropdown-item">BSCS (Artificial Intelligence)</a>
                                <a href="degree#GC" class="dropdown-item">BSCS (General Computing)</a>
                                <a href="degree#SE" class="dropdown-item">BSCS (Software Engineering)</a>
                                <a href="AH-degree#BC" class="dropdown-item">BS Biochemistry</a>
                                <a href="AH-degree#BT" class="dropdown-item">BS Biotechnology</a>
                                <a href="AH-degree#MLT" class="dropdown-item">BS MLT</a>
                                <a href="AH-degree#MB" class="dropdown-item">BS Microbiology</a>
                            </ul>
                        </div> -->
                        <div class="menu-item dropdown">
    <a href="#" class="dropdown-toggle nav-link" id="programsDropdown"
        role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 18px">
        Programs
    </a>
    <ul class="dropdown-menu custom-scrollbar" aria-labelledby="programsDropdown" 
        style="max-height: 400px; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch;">
        <a href="adp-degree#ADP-AI" class="dropdown-item">ADP (Artificial Intelligence)</a>
        <a href="adp-degree#ADP-MAD" class="dropdown-item">ADP CS (Mobile App Development)</a>
        <a href="adp-degree#ADP-WD" class="dropdown-item">ADP CS (Web Development)</a>
        <a href="MS-degree#BBA-FIN" class="dropdown-item">BBA (Finance)</a>
        <a href="MS-degree#BBA-HR" class="dropdown-item">BBA (HR)</a>
        <a href="MS-degree#BBA-MKT" class="dropdown-item">BBA (Marketing)</a>
        <a href="degree#BET-I" class="dropdown-item">BET (Information)</a>
        <!-- <a href="degree#BET-CS" class="dropdown-item">BET (Cyber Security)</a> -->
        <a href="MS-degree#BS-AF" class="dropdown-item">BS Accounting & Finance</a>
        <a href="AH-degree#BC" class="dropdown-item">BS Biochemistry</a>
        <a href="AH-degree#BT" class="dropdown-item">BS Biotechnology</a>
        <a href="AH-degree#MLT" class="dropdown-item">BS MLT</a>
        <a href="AH-degree#MB" class="dropdown-item">BS Microbiology</a>
        <a href="degree#AI" class="dropdown-item">BSCS (Artificial Intelligence)</a>
        <a href="degree#GC" class="dropdown-item">BSCS (General Computing)</a>
        <a href="degree#SE" class="dropdown-item">BSCS (Software Engineering)</a>
    </ul>
</div>

                        <div class="menu-item dropdown">
                            <a href="#" class="dropdown-toggle" id="infoDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                More
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="infoDropdown">
                                <a href="CSO" class="dropdown-item" style="font-size: 18px;">Career Services</a>
                                <a href="Download" class="dropdown-item" style="font-size: 18px;">Downloads</a>
                                <a href="library" class="dropdown-item" style="font-size: 18px;">Library</a>
                                <a href="News" class="dropdown-item" style="font-size: 18px;">News</a>
                                <a href="QEC" class="dropdown-item" style="font-size: 18px;">QEC</a>
                                <!--<a href="Society" class="dropdown-item" style="font-size: 18px;">Societies</a>-->
                                <a href="student-affair" class="dropdown-item" style="font-size: 18px;">Student Affairs</a>
                                <a href="Team" class="dropdown-item" style="font-size: 18px;">Team</a>
                            </ul>
                        </div>
                    </ul>

                    <div class="text-center">
                        <a class="btn btn-base mt-0 border-radius-10 apply-now-btn" target="_blank" href="https://forms.gle/6pUwUTAKynFEhEE79" onclick="handleClick()">Apply Now</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        $(document).ready(function() {
            var currentPath = window.location.pathname.split('/').pop();

            $('.menu-item a').each(function() {
                var menuItemPath = $(this).attr('href');

                if (currentPath === menuItemPath || (currentPath === '' && menuItemPath === 'index')) {
                    $(this).addClass('active');

                    if ($(this).hasClass('dropdown-item')) {
                        $(this).closest('.dropdown').find('.dropdown-toggle').addClass('active');
                    }
                }
            });
        });
    </script>

    <script>
        function showPopup() {
            document.getElementById('popup').style.display = 'block';
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

            dropdownToggles.forEach(toggle => {
                const dropdownMenu = toggle.nextElementSibling;

                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    dropdownMenu.classList.remove('hide-after-click');

                    const isCurrentlyOpen = dropdownMenu.classList.contains('show');

                    document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                        openMenu.classList.remove('show');
                    });

                    document.querySelectorAll('.dropdown-toggle').forEach(otherToggle => {
                        otherToggle.setAttribute('aria-expanded', 'false');
                    });

                    if (!isCurrentlyOpen) {
                        dropdownMenu.classList.add('show');
                        toggle.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                        openMenu.classList.remove('show');
                    });
                    document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                }
            });

            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });

            document.querySelectorAll('.dropdown-menu .dropdown-item').forEach(item => {
                item.addEventListener('click', function() {
                    const parentMenu = this.closest('.dropdown-menu');
                    if (parentMenu) {
                        parentMenu.classList.add('hide-after-click');
                    }

                    document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                        openMenu.classList.remove('show');
                    });
                    document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                        toggle.setAttribute('aria-expanded', 'false');
                    });

                    if (window.innerWidth < 992) {
                        document.querySelectorAll('.navbar-collapse').forEach(collapse => {
                            collapse.classList.remove('sopen');
                        });
                        document.querySelectorAll('.menu').forEach(menuBtn => {
                            menuBtn.classList.remove('open');
                        });
                    }
                });
            });

            var currentPath = window.location.pathname.split('/').pop();

            document.querySelectorAll('.menu-item a').forEach(function(link) {
                var menuItemPath = link.getAttribute('href');

                if (currentPath === menuItemPath || (currentPath === '' && menuItemPath === 'index')) {
                    link.classList.add('active');

                    if (link.classList.contains('dropdown-item')) {
                        link.closest('.dropdown').querySelector('.dropdown-toggle').classList.add('active');
                    }
                }
            });
        });

        function handleClick() {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "increment_clicks.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.send();
        }
    </script>
</body>

</html>