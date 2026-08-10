<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Join us to experience academic excellence and innovation at BIIT." />
    <title>Barani Institute of Information Technology</title>
 <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">
    
    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
        <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png"/>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/facultystyle.css">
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
            right: 20px;
            /* Adjust as needed */
            bottom: 20px;
            /* Adjust as needed */
            /* Set the background color to WhatsApp green */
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
                margin-bottom: -30px !important;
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

            .tree {
                margin-right: -230px;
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

            .toggle-btn {
                background: transparent;
                border: none;
                cursor: pointer;
                outline: none;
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
            border-bottom: 2px solid #12722d !important;
            padding-bottom: 10px;
            padding-top: 10px;
            cursor: pointer;
            text-align: left;
            margin-bottom: 10px;
            border-bottom: 2px solid green;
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
    font-size: 2em; /* Default size for h1 */
    font-weight: bold; /* Default weight for h1 */
    margin-top: 0.67em; /* Default top margin for h1 */
    margin-bottom: 0.67em; /* Default bottom margin for h1 */
    color: #0C7347; /* Your desired color */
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

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="section best-deal download-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-13">
                    <div class="section-heading download-content">
                        <h2 class="green-color">Downloads</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h2 class="title admission-form">Admission Form</h2>
                            <div class="image-button">
                                <a href="assets/Admission form BIIT Fall 2026.pdf" download>
                                    <img src="assets/icons/file.svg" alt="Admission Icon" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h2 class="title admission-form">Prospectus</h2>
                            <div class="image-button">
                                <a href="assets/BIIT Prospectus 2025.pdf" download>
                                    <img src="assets/icons/file.svg" alt="Prospectus Icon" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h2 class="title admission-form">Clearance Form</h2>
                            <div class="image-button">
                                <a href="assets/Clearance Form.pdf" download>
                                    <img src="assets/icons/file.svg" alt="Clearance Icon" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h2 class="title admission-form">Fee Installment Form</h2>
                            <div class="image-button">
                                <a href="assets/Application Form for Fee Installment.pdf" download>
                                    <img src="assets/icons/file.svg" alt="Fee Installment Icon" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>
    <?php include 'footer.php'; ?>

    <!-- main js  -->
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        function hideLoader() {
            $('.preloader').fadeOut('fast');
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);
        });
    </script>
</body>

</html>
