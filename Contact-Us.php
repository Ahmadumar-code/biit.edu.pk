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
        <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png">
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script> -->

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
    <link rel="stylesheet" href="assets/css/style1.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>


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

        .contact-page-list {
            padding-top: 120px;
        }

        .contact-card {
            border-radius: 10px;
            border: 2px solid #0c7347;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .contact-icon img {
            height: 100px;
            width: 100px;
            margin-top: -30px;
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
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            font-size: 16px;
            white-space: nowrap;
            min-width: 120px;
            height: 40px;
            line-height: 1;
        }

        @media (max-width: 768px) {
            .apply-now-btn {
                font-size: 14px;
                padding: 8px 16px;
            }
        }

        @media (max-width: 768px) {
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

        .fixed-navbar {
            border-bottom: 2px solid #0c7347;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;

            padding: 10px 20px;
            z-index: 1000;
        }

        .social-media {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 10px;
            /* Adjust the spacing between icons as needed */
        }

        .social-media li {
            display: inline;
        }

        .social-media a {
            display: inline-block;
            width: 40px;
            /* Adjust the size of the icons */
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            /* Makes the background circular */
            color: white;
            font-size: 20px;
            /* Adjust the font size of the icons */
            transition: background-color 0.3s, transform 0.3s;
            text-decoration: none;
        }

        .social-media a:hover {
            transform: scale(1.1);
            /* Slightly enlarges the icon on hover */
        }

        .facebook {
            background-color: #3b5998;
            /* Facebook color */
        }

        .instagram {
            background: linear-gradient(45deg, #f58529, #dd2a7b, #8134af, #515bd4);
            /* Instagram gradient */
        }

        .youtube {
            background-color: #ff0000;
            /* YouTube color */
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .flex-nowrap {
            flex-wrap: nowrap;
            /* Prevent wrapping */
        }

        .recaptcha-container {
            width: 70%;
            /* Ensure it takes up full width of its container */
            max-width: 100px !important;
            /* Adjust as needed based on the default size of reCAPTCHA */

        }

        .g-recaptcha {
            transform: scale(0.77);
            /* Scale down the widget */
            transform-origin: 0 0;
            /* Scale from the top-left corner */
        }

        .responsive-btn {
            width: 100%;
            /* Make the button take up the full width of its container */
            max-width: 150px;
            /* Adjust to fit your design */


        }

        @media (max-width: 576px) {
            .responsive-btn {
                max-width: 100px;
                /* Adjust for smaller screens */
            }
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

<body style="background-color:white !important;">
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>





    <!-- page title start -->
    <div class="breadcrumb-area bg-cover contact-bg">
        <div class="container">
            <div class="breadcrumb-inner text-center contact-marg">
                <h2 class="page-title">Contact</h2>
                <ul class="page-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Contact</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- contact list start -->
    <div class="contact-page-list pd-top-120">
        <div class="container">
            <div class="row justify-content-center contact-marg-top">
                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/3.png" alt="img">
                        </div>
                        <div class="details contact-img-top">
                            <h5 class="contact-phone">Phone Number</h5>
                            <h6 class="contact-number"><a href="tel:+923360572652">(+92) 336-0572652</a></h6>
                            <h6 class="mb-0 offc-num"><a href="tel:0519290409">051 9290409</a></h6>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/2.png" alt="img">
                        </div>
                        <div class="details contact-img-top">
                            <h5 class="contact-email">Email</h5>
                            <h6 class="contact-biit"><a href="mailto:admissions@biit.edu.pk">admissions@biit.edu.pk</a></h6>
                            <h6 class="mb-0 biit-mail"><a href="mailto:admin@biit.edu.pk">admin@biit.edu.pk</a></h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/1.png" alt="img">
                        </div>
                        <div class="details contact-img-top">
                            <h5 class="contact-location">Location</h5>
                            <h6 class="contact-loca-link"><a href="https://www.google.com/maps/search/?api=1&query=106-A%2F1+Murree+Rd%2C+Block+A+Satellite+Town+Rawalpindi%2C+Pakistan" target="_blank">
                                    106-A/1 Murree Rd, Block A Satellite Town Rawalpindi, Pakistan
                                </a></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- contact list start -->

    <!-- map start -->
    <div class="contact-g-map map-styling">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3321.535999176841!2d73.07643427515902!3d33.6432710392154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38df9528605276bb%3A0xb4f3c817d1543c9e!2sBarani%20Institute%20of%20Information%20Technology!5e0!3m2!1sen!2s!4v1720677251143!5m2!1sen!2s" width="300" height="225" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>


    <!-- map end -->

    <!-- contact area start -->
    <div class="contact-area pd-top-120 pb-4 contact-area-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-title">
                        <h6 class="sub-title">Contact us</h6>
                        <h2 class="title">Do you have any questions?</h2>
                        <p class="content">We’re here to help with your academic and administrative needs. Whether it's advice, support, or guidance, we're here for you.</p>
                        <ul class="social-media d-flex justify-content-center justify-content-md-start list-top">
                            <li class="me-3">
                                <a class="text-white fb-bg" href="https://www.facebook.com/BIITOfficial/" target="_blank">
                                    <i class="fab fa-facebook-f icon-color"></i>
                                </a>
                            </li>
                            <!-- <li class="me-3">
                                    <a class="text-white" href="https://www.instagram.com/biitofficial/" style="background-color: #1DA1F2; border:none;">
                                        <i class="fab fa-twitter" style="color: white;"></i>
                                    </a>
                                </li> -->
                            <li class="me-3">
                                <a class="text-white insta-bg" href="https://www.instagram.com/biitofficial/" target="_blank">
                                    <i class="fab fa-instagram icon-color"></i>
                                </a>
                            </li>
                            <li>
                                <a class="text-white youtube-bg" href="https://www.youtube.com/@biitofficial/" target="_blank">
                                    <i class="fab fa-youtube icon-color"></i>
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="contact-page-inner ps-xl-5">
                        <!--<form id="commentForm" action="SaveComments.php" method="post">-->
                        <!--    <div class="row">-->
                        <!--        <div class="col-md-6">-->
                        <!--            <div class="single-input-inner style-bg">-->
                        <!--                <input class="input-border" type="text" name="name" placeholder="Your Name" required maxlength="100" oninput="validateText(this)">-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="col-md-6">-->
                        <!--            <div class="single-input-inner style-bg">-->
                        <!--                <input class="input-border" type="email" name="email" placeholder="Your Email" required maxlength="100" oninput="validateEmail(this)">-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="col-md-6">-->
                        <!--            <div class="single-input-inner style-bg">-->
                        <!--                <input class="input-border" type="text" name="phone" placeholder="Phone" maxlength="100" oninput="validatePhone(this)">-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="col-md-6">-->
                        <!--            <div class="single-input-inner style-bg">-->
                        <!--                <input class="input-border" type="text" name="subject" placeholder="Subject" maxlength="100" oninput="validateText(this)">-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="col-12">-->
                        <!--            <div class="single-input-inner style-bg">-->
                        <!--                <textarea class="input-border" name="message" placeholder="Message" required maxlength="1000"></textarea>-->
                        <!--            </div>-->


                        <!--        </div>-->

                        <!--        <div class="d-flex justify-content-between align-items-center flex-wrap">-->
                        <!--            <div class="recaptcha-container">-->
                        <!--                <div class="g-recaptcha" data-sitekey="6LfjuiMqAAAAAI3RLb6ccAFmdLf3YfsAVcetVyGA" data-callback="enableSubmit"></div>-->
                        <!--            </div>-->

                        <!--            <div class="col-auto d-flex justify-content-end align-items-center message-button">-->
                        <!--                <button id="submitButton" class="btn btn-base border-radius-5 responsive-btn" type="submit" disabled>Send Message</button>-->
                        <!--            </div>-->

                        <!--        </div>-->

                        <!--    </div>-->
                        <!--    <div id="messageBox" class="message-box">-->
                        <!--        <div class="message-content message-sub">-->
                        <!--            <div>-->
                        <!--                <h5>Your message has been sent successfully!</h5>-->
                        <!--                <span class="message-close message-close-style">&times;</span>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</form>-->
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
 function ($) {
    "use strict";

    $(document).ready(function () {

        /**-----------------------------
         *  Navbar fix
         * ---------------------------*/
        $(document).on('click', '.navbar-area .navbar-nav li.menu-item-has-children>a', function (e) {
            e.preventDefault();
        })
       
        /*-------------------------------------
            menu
        -------------------------------------*/
        $('.navbar-area .menu').on('click', function() {
            $(this).toggleClass('open');
            $('.navbar-area .navbar-collapse').toggleClass('sopen');
        });
    
        // mobile menu
        if ($(window).width() < 992) {
            $(".in-mobile").clone().appendTo(".sidebar-inner");
            $(".in-mobile ul li.menu-item-has-children").append('<i class="fas fa-chevron-right"></i>');
            $('<i class="fas fa-chevron-right"></i>').insertAfter("");

            $(".menu-item-has-children a").on('click', function(e) {
                // e.preventDefault();

                $(this).siblings('.sub-menu').animate({
                    height: "toggle"
                }, 300);
            });
        }

        var menutoggle = $('.menu-toggle');
        var mainmenu = $('.navbar-nav');
        
        menutoggle.on('click', function() {
            if (menutoggle.hasClass('is-active')) {
                mainmenu.removeClass('menu-open');
            } else {
                mainmenu.addClass('menu-open');
            }
        });})}
    </script>
    //    <script src="assets/js/main.js"></script>

    

  
    <script>
        function validateText(input) {
            const value = input.value;
            // Allow only alphabets, and spaces but not as the first character or multiple spaces in a row
            const sanitizedValue = value.replace(/[^A-Za-z\s]/g, '') // Remove non-alphabetic characters except spaces
                .replace(/^\s+/g, '') // Remove leading spaces
                .replace(/\s{2,}/g, ' '); // Replace multiple spaces with a single space

            if (value !== sanitizedValue) {
                input.value = sanitizedValue; // Update the input value
            }
        }

        function validateText(input) {
            const value = input.value;
            // Allow only alphabets, and spaces but not as the first character or multiple spaces in a row
            const sanitizedValue = value.replace(/[^A-Za-z\s]/g, '') // Remove non-alphabetic characters except spaces
                .replace(/^\s+/g, '') // Remove leading spaces
                .replace(/\s{2,}/g, ' '); // Replace multiple spaces with a single space

            if (value !== sanitizedValue) {
                input.value = sanitizedValue; // Update the input value
            }
        }

        function validatePhone(input) {
            const value = input.value;
            const pattern = /^\+?[0-9]{0,14}$/;

            if (!pattern.test(value)) {
                input.value = value.slice(0, -1); // Remove the last character if it doesn't match the pattern
            }

            // Limit to max 15 characters
            if (value.length > 15) {
                input.value = value.slice(0, 15);
            }
        }


        function validateEmail(input) {
            const value = input.value;
            const pattern = /^[A-Za-z].*$/;
            if (value && !pattern.test(value)) {
                input.value = '';
            }
        }

      function enableSubmit() {
        let submitButton = document.getElementById('submitButton');
        submitButton.disabled = false;

        // Automatically disable button and reset reCAPTCHA after 10 seconds
        setTimeout(() => {
            submitButton.disabled = true;
            grecaptcha.reset(); // Reset reCAPTCHA
        }, 10000);
    }

        // document.querySelector('.message-close').addEventListener('click', function() {
        //     document.querySelector('#messageBox').style.display = 'none';
        // });
    </script>






    <!-- main js  -->


    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            // Show the back-to-top button when scrolling down 100px from the top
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

            // Handle form submission with AJAX
            $('#commentForm').on('submit', function(e) {
                e.preventDefault();
                const emailInput = $(this).find('input[name="email"]');
                const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                if (!emailPattern.test(emailInput.val()) && emailInput.val() !== '') {
                    alert('Please enter a valid email address.');
                    return; // Prevent further execution if email is invalid
                }


                var formData = $(this).serialize();
                $('#submitButton').text('Sending...').prop('disabled', true);

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function(response) {
                        console.log('Response:', response); // Debugging response

                        const messageBox = document.getElementById('messageBox');

                        // Show the message box
                        messageBox.style.display = 'flex';
                        messageBox.style.alignItems = 'center';
                        messageBox.style.justifyContent = 'center';
                        $('.message-content').fadeIn(); // Optional: Fade in the message content

                        // Reset the form
                        $('#commentForm')[0].reset();

                        $('#submitButton').text('Send Message').prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        console.log('Error:', error); // Debugging error
                        alert('Error, please try again2.');
                        $('#submitButton').text('Send Message').prop('disabled', false);
                    }
                });
            });

            // Close message box
            $(document).on('click', '.message-close', function() {
                document.getElementById('messageBox').style.display = 'none';
            });
        });
    </script>
  




</body>

</html>