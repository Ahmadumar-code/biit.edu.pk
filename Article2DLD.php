<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Explore academic excellence and innovative programs at Barani Institute of Information Technology (BIIT). Join us for a transformative educational experience." />
    <title>Barani Institute of Information Technology</title>
    <link rel=icon href="assets/img/about/BIIT_logo.png" sizes="30x30" type="image/png"/>
    <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png"/>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DM0WFBF03L"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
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
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">



    <link rel="stylesheet" href="assets/css/style1.css">




    <style>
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
    right: 20px; /* Adjusted for right side */
    bottom: 20px; /* Keep the same for vertical positioning */
  
    border-radius: 50%;
    padding: 10px;
    z-index: 1000; /* Ensure it is on top of other content */
    transition: transform 0.3s ease, background-color 0.3s ease; /* Transition for hover effect */
    animation: float 3s ease-in-out infinite; /* Floating animation */
}

.whatsapp-icon img {
    width: 60px; /* Adjust the icon size as needed */
    height: auto;
    transition: transform 0.3s ease; /* Transition for hover effect */
}

/* Hover effect */
.whatsapp-icon:hover {
    transform: scale(1.2); /* Scale the icon slightly on hover */
   /* Optional: Change background color on hover */
}

.whatsapp-icon:hover img {
    transform:scale(1.2); /* Flip horizontally and zoom in to 120% size on hover */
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

        .white-icon {
            color: white;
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

        @media (max-width: 1200px) {
            .apply-now-btn {
                font-size: 14px;
                /* Adjust for smaller screens */
                padding: 8px 16px;
            }
        }

        @media (max-width: 1200px) {
            .footer-area {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }

            .custom-container-footer {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }

            .widget_about .details {
                text-align: center !important;
            }

            .widget_nav_menu {
                text-align: center !important;
            }

            .widget_contact {
                text-align: center !important;
            }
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
        @media (max-width: 678px) {
    .intro-section {
        width: 500px;
        margin: 0 auto;
        margin-left: -50px; /* Centers the element horizontally */
    }
    .intro-section h1{
        font-size: 23px !important;
        text-align: center;
      
    }
    .intro-section h4{
        font-size: 22px !important;
    }
    .intro-section p{
        font-size: 15px !important;
    }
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

<body style="background-color:white">
<div class="preloader">
        <div class="loader"></div>
    </div>
    
    <div class="fixed-navbar" style="margin-top: -30px; width: 109%; position: fixed; top: 0; z-index: 100;">
        <?php include 'navbar.php'; ?>
    </div>
 

    <!-- search popup start-->
    <!-- <div class="td-search-popup" id="td-search-popup">
        <form action="index.html" class="search-form">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Search.....">
            </div>
            <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
        </form>
    </div>
  search popup end-->
    <!-- <div class="body-overlay" id="body-overlay"></div> -->

    



    <div class="breadcrumb-areas" >
    <img src="assets/img/about/DLD31.jpg" class="img-fluid" style="margin-top: -30px; margin-bottom: 0; width: 100%; height: auto;" alt="Description of Image"></img>
    <!-- <div class="container">
        <div class="breadcrumb-inner text-center">
            <h2 class="page-title">About Us</h2>
            <ul class="page-list">
                <li><a href="index.html">Home</a></li>
            </ul>
        </div>
    </div> -->
</div>
<!-- page title end -->

<!--Intro area start-->
<section class="intro-section" style="padding: 30px 0; margin-top:-50px; margin-bottom:-50px;background-color:white">
    <h1 class="intro-title" style="margin-bottom: 20px;">DLD Projects Exhibition and Competition</h1>
    <div class="content-container">
        <div class="content">
            <div class="text-background" style="margin-top:-30px;">
                <p>
                    Barani Institute of Information Technology (BIIT) recently held an extraordinary event that displayed the innovation and creativity of its students in the field of Digital Logic Design (DLD). The DLD Projects Exhibition and Competition featured the semester DLD projects of the students, offering a platform for these aspiring engineers to demonstrate their skills and knowledge in this vital subject.
                </p>
                <p>
                    The event was a testament to the commitment and dedication of both students and faculty at BIIT, and it underlined the importance of fostering innovation and practical learning experiences in the field of computer engineering and digital logic design.
                </p>
                <p>
                    The DLD Projects Exhibition and Competition was a culmination of the hard work and dedication of BIIT's 2nd and 3rd-semester students. These young minds had spent months designing and implementing digital logic circuits, and their projects covered a wide array of applications, from digital alarm systems to traffic light controllers, binary calculators, and more.
                </p>
                <p>
                    The exhibition provided a unique opportunity for the students to present their projects to an audience, showcasing their ingenuity and problem-solving skills. The projects on display were not just theoretical exercises but practical solutions that had the potential to make a real-world impact.
                </p>
                <p>
                    Assistant Director of BIIT, Taha Sawar, played a pivotal role in encouraging the students throughout the event. His presence was not only symbolic but also inspirational as he showed unwavering support for the students and their endeavours. Taha and other faculty members visited each project, engaged in thoughtful discussions with the students, and provided invaluable insights and feedback. Their presence was a source of motivation for the students, who felt their efforts were being recognized and appreciated. Such encouragement goes a long way in boosting the confidence and morale of budding engineers.
                </p>
                <p>
                    As a highlight of the event, prizes were awarded to the best three projects. These prizes were a token of appreciation for the outstanding efforts put forth by the students.
                </p>
                <p>
                    The event also underscored the significance of teachers and mentors in moulding the prospects of these students. Their direction, motivation, and steadfast backing played a crucial role in ensuring the success of this occasion.
                </p>
                <p>
                    At BIIT, the journey of innovation never ends, and events like the DLD Projects Exhibition and Competition are just a glimpse of the brilliant future that lies ahead. The institute remains committed to providing the best possible education and opportunities for its students, ensuring they are well-prepared to tackle the challenges of the ever-evolving tech landscape.
                </p>
            </div>
        </div>
    </div>
</section>

<a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>









    
<?php include 'footer.php';?>
 
    
    <script src="js/studiare-plugins.min.js"></script>
    <script src="js/jquery.countTo.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="http://maps.google.com/maps/api/js?key=AIzaSyCiqrIen8rWQrvJsu-7f4rOta0fmI5r2SI&amp;sensor=false&amp;language=en"></script>
    <script src="js/gmap3.min.js"></script>
    <script src="js/script.js"></script>
  
    





    

    <!-- back to top area start -->
    <!-- <div style="animation: none;" class="back-to-top">
        <span class="back-top"><i class="fa fa-angle-up"></i></span>
    </div> -->
    <!-- back to top area end -->


    <!-- all plugins here -->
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

    <!-- main js  -->
    <script src="assets/js/main.js"></script>
    <script>
        function hideLoader() {
            $('.preloader').fadeOut('fast');
        }
        $(document).ready(function() {
            setTimeout(hideLoader, 200);
            // Show the button when scrolling down 100px from the top
            $(window).scroll(function() {
                if ($(this).scrollTop() > 100) {
                    $('.back-to-top');
                } else {
                    $('.back-to-top');
                }
            });

            // Scroll to the top quickly when the button is clicked
            $('.back-to-top').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 150);
                return false;
            });
        });
    </script>
</body>
</html>


