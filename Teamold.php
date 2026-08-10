A<!DOCTYPE html>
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
    <link rel="apple-touch-icon" href="assets/img/about/BIIT_logo.png" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/facultystyle.css">
    <style>
        #lab-assistants-tab {
            display: flex;
            justify-content: center;
            align-items: center;
            margin:  30px 10px;
            background-color: #0c7347;
            padding: 3px;
            border-radius: 10px;
            width:99%;
        }

        #lab-assistants-tab h3 {
            color: white;
            font-size: 30px;
            margin: 0;
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            #lab-assistants-tab {
                padding: 8px;
            }

            #lab-assistants-tab h3 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            #lab-assistants-tab {
                padding: 6px;
            }

            #lab-assistants-tab h3 {
                font-size: 20px;
            }
        }


        @media (max-width: 768px) {
            .team-heading {
                font-size: 1.75rem;
                width: 280px !important;
            }
        }

        /* Responsive for mobile devices */
        @media (max-width: 480px) {
            .team-heading {
                font-size: 1.5rem;
                width: 280px !important;
            }
        }

        @media (max-width: 768px) {
            .team-heading {
                font-size: 1.75rem;
                width: 280px !important;
            }
        }

        /* Responsive for mobile devices */
        @media (max-width: 480px) {
            .team-heading {
                font-size: 1.5rem;
                width: 280px !important;
            }
        }


        .team-heading {
            font-size: 1.5rem;
            /* Increase font size */
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            color: #fff;
            /* Dark blue shade */
            background: #0c7347;
            /* Gradient effect */
            padding: 10px;
            border-radius: 7px;
            display: inline-block;
            margin: 20px auto;
            margin-top: 60px;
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

        .breadcrumb-area {
            background-image: url('./assets/img/OurFaculty.png');
            background-size: cover;
            /* Ensures the image covers the container */
            background-position: center;
            /* Centers the image */
            background-repeat: no-repeat;
            /* Prevents image repetition */
            width: 100%;
            height: 300px;
            /* Adjust based on your design needs */
            margin-top: 90px;
        }

        /* Media Query for Small Screens */
        @media (max-width: 600px) {
            .breadcrumb-area {
                height: 200px;
                /* Adjust the height for smaller screens */
            }
        }

        .image-container {
            margin-top: 140px !important;

        }

        @media (max-width: 768px) {
            .image-container {
                margin-top: -50px !important;
                position: relative;
                width: 100%;
                /* Make the container responsive */
                padding-bottom: 70%;
                /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
                overflow: hidden;
                /* Hide any overflow */
            }

            /* .text-center {
                margin-top: -100px !important;
            } */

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
                width: 100%;
                height: auto;
            }

        }

        @media screen and (max-width: 578px) {
            .image-container {
                margin-top: 45px !important;
                position: relative;
                width: 100%;
                /* Make the container responsive */
                padding-bottom: 70%;
                /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
                overflow: hidden;
                /* Hide any overflow */
            }
            .col-sm-6{
                margin:7%;

            }
            .our-team{
                width: 120% !important;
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

<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>


    <div class="col-lg-12 mt-2">
        <div class="image-container">
            <img src="assets/img/faculty1.jpg" alt="">
        </div>
    </div>

    <div class="team-head" Style="margin-bottom:10px">
        <h3 class="text-center team-head-font">Team Members</h3>
    </div>
    <div></div>

    <div id="lab-assistants-tab">
        <h3>Director Office
        </h3>
    </div>

    <div class="container team-info">

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/a.jpg" class="img-fluid" alt="Dr. Jamil Sawar">
                        <div class="hover-text">
                            PhD Computer Science, Leeds, UK <br>
                            MSC Artificial Intelligence, Edinburgh, UK <br>
                            BSC Computer Engineering, UT Austin, Texas, USA

                        </div>
                    </div>
                    <div class="team-content text-center">
                        <h5 class="title">Dr. Jamil Sawar</h5>
                        <span class="post">Director</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Dr.Munir.jpg" alt="">
                        <div class="hover-text">
                            PhD Computer Science, CUST<br />
                            MS Computer Science, MAJU <br />
                            BSCS, AIOU

                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title">Dr. Munir Ahmed</h5>
                        <span class="post">Deputy Director & HoD CS</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/TahaSb.jpeg" alt="">
                        <div class="hover-text">
                            BS Computer Engineering, University of Wisconsin-Madison<br />
                            BS Computer Science, University of Wisconsin-Madison</div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Taha Sawar</h5>
                            <span class="post">Deputy Director Administration</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Ayub.jpg" alt="">
                        <div class="hover-text"> MBA, Preston University, <br>
                            BA, University of Punjab</div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Muhammad Ayub</h5>
                            <span class="post">Deputy Director Finance</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Nazir2.jpg" alt="">

                    </div>
                    <div class="team-content">
                        <h5 class="title">Syed Naazir Abbas</h5>
                        <span class="post">Assistant Director Administration</span>
                    </div>
                </div>
            </div>



            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/SaeedSb.jpg" alt="">
                        <div class="hover-text">
                            PhD Electrical Engg, CIIT<br />
                            MS Electrical Engg, MAJU<br />
                            MCS Electrical Engg, QAU

                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title">Dr. Saeed Iqbal</h5>
                        <span class="post">Assistant Professor & Assistant Director Discipline</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/MrZahid.jpg" alt="">
                        <div class="hover-text">
                            MSCS, PMAS-AAUR Rawalpindi<br />
                            MCS, PMAS-AAUR Rawalpindi
                        </div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Muhammad Zahid</h5>
                            <span class="post">Assistant Professor & Assistant Director Academics</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Mr.Shahid.jpg" alt="">
                        <div class="hover-text">
                            MS Mathematics, HITEC, Taxila<br />
                            BS Mathematics, CIIT

                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Shahid Rasheed</h5>
                        <span class="post">Assistant Professor & Assistant Director SA</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/SirShahidJamil.jpg" alt="">
                        <div class="hover-text">

                            MSCS, UOL Pakistan <br />
                            MSC Computer Science, QAU Pakistan

                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Shahid Jamil</h5>
                        <span class="post">Assistant Professor & Assistant Director Projects</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/NadiaM.jpg" alt="">
                        <div class="hover-text">
                            PhD Computer Science (In-Progress), STMU<br />

                            MS Computer Science, FUUAST<br />

                            Master of Computer Science, PMAS-AAUR Rawalpindi<br />


                            BA Mass Communication, AIOU
                            Pakistan

                        </div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Nadia Arif</h5>
                            <span class="post">Assistant Professor & Assistant Director Admin</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/MrNauman.jpg" alt="">
                        <div class="hover-text">

                            MSCS, PMAS-AAUR Rawalpindi <br />
                            MCS, PMAS-AAUR Rawalpindi
                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Nauman Iqbal</h5>
                        <span class="post">Assistant Professor & Assistant Director Industrial Linkage</span>
                    </div>
                </div>
            </div>

            <div id="lab-assistants-tab">
                <h3>Finance Office
                </h3>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Ayub.jpg" alt="">
                        <div class="hover-text"> MBA, Preston University, <br>
                            BA, University of Punjab</div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Muhammad Ayub</h5>
                            <span class="post">Deputy Director Finance</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Aqeel.jpg" alt="">
                        <div class="hover-text">MIT, PMAS-AAUR Rawalpindi</div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Aqeel Ahmed</h5>
                        <span class="post">Junior Lecturer & Manager Accounts</span>
                    </div>
                </div>
            </div>



            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Qadeer.jpg" alt="">


                    </div>
                    <div class="team-content">
                        <h5 class="title"> Abdul Qadeer</h5>
                        <span class="post">Accounts Officer</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/asadullah.jpg" alt="">
                    </div>
                    <div class="team-content">
                        <h5 class="title"> Asad Ullah</h5>
                        <span class="post">Accounts Officer</span>
                    </div>
                </div>
            </div>


            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/tashfeen.jpg" alt="">
                    </div>
                    <div class="team-content">
                        <h5 class="title">Tashfeen Ahmed</h5>
                        <span class="post">Accounts Officer</span>
                    </div>
                </div>
            </div>






            <div id="lab-assistants-tab">
                <h3>Examination Office
                </h3>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Nazir2.jpg" alt="">

                    </div>
                    <div class="team-content">
                        <h5 class="title">Syed Naazir Abbas</h5>
                        <span class="post">Assistant Director Administration</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Usman.jpg" alt="">
                        <div class="hover-text">
                            MIT, PMAS-AAUR Rawalpindi</div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Muhammad Usman</h5>
                        <span class="post">Junior Lecturer & Data Cell Officer</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/asad mushtaq.jpeg" alt="">
                        <div class="hover-text">
                            
                        </div>
                    </div>
                    <div class="team-content">
                        <h5 class="title">Asad Mushtaq</h5>
                        <span class="post">Data Cell Officer</span>
                    </div>
                </div>
            </div>


            <div id="lab-assistants-tab">
                <h3>Administration Office
                </h3>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/TahaSb.jpeg" alt="">
                        <div class="hover-text">
                            BS Computer Engineering, University of Wisconsin-Madison<br />
                            BS Computer Science, University of Wisconsin-Madison</div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Taha Sawar</h5>
                            <span class="post">Deputy Director Administration</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/NadiaM.jpg" alt="">
                        <div class="hover-text">
                            PhD Computer Science (In-Progress), STMU<br />

                            MS Computer Science, FUUAST<br />

                            Master of Computer Science, PMAS-AAUR Rawalpindi<br />


                            BA Mass Communication, AIOU
                            Pakistan

                        </div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Nadia Arif</h5>
                            <span class="post">Assistant Professor & Assistant Director Admin</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Bini.jpeg" alt="">
                        <div class="hover-text">
                            MS Education, AIOU Pakistan <br />
                            MS Management, Abasyn University Pakistan</div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Beenish Abbasi</h5>
                        <span class="post">Lecturer & Administration Officer</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Nadeem.jpg" alt="">
                        <div class="hover-text">
                            Bachelor of Arts, AIOU</div>


                    </div>
                    <div class="team-content">
                        <h5 class="title"> Nadeem Akhtar</h5>
                        <span class="post">Receptionist</span>
                    </div>
                </div>
            </div>
            


            <div id="lab-assistants-tab">
                <h3>Career Services & Industrial Linkages Office
                </h3>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/TahaSb.jpeg" alt="">
                        <div class="hover-text">
                            BS Computer Engineering, University of Wisconsin-Madison<br />
                            BS Computer Science, University of Wisconsin-Madison</div>

                    </div>
                    <div class="team-content">
                        <h3 class="title"> Taha Sawar</h5>
                            <span class="post">Deputy Director Administration</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/MrNauman.jpg" alt="">
                        <div class="hover-text">

                            MSCS, PMAS-AAUR Rawalpindi <br />
                            MCS, PMAS-AAUR Rawalpindi
                        </div>

                    </div>
                    <div class="team-content">
                        <h5 class="title"> Nauman Iqbal</h5>
                        <span class="post">Assistant Professor & Assistant Director Industrial Linkage</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/tallah.webp" alt="">
            <div class="hover-text">
                BSCS, BIIT <br>
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Raja Talha Ayaz</h5>
            <span class="post">Junior Lecturer & CS&ILO Officer</span>
        </div>
    </div>
</div>

            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Hammad.jpg" alt="">
                        <div class="hover-text">
                            MSIT, PMAS-AAUR Rawalpindi<br />
                            BCom, Punjab University
                        </div>
                    </div>
                    <div class="team-content">
                        <h5 class="title">Hammad Arshad</h5>
                        <span class="post">Junior Lecturer & CS&ILO Officer</span>
                    </div>
                </div>
            </div>

            <div id="lab-assistants-tab">
                <h3>Computer Science Department
                </h3>
            </div>

             <!-- Heads of Department (HoD) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Dr.Munir.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science, CUST<br />
                MS Computer Science, MAJU <br />
                BSCS, AIOU
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Prof Dr. Munir Ahmed</h5>
            <span class="post">Deputy Director & HoD CS</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/DrMohsin.png" alt="">
            <div class="hover-text">
                PhD Mathematics, IIUI<br />
                MS Mathematics, IIUI<br />
                BS Mathematics, Comsats <br />
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Prof Dr. Mohsin Raza</h5>
            <span class="post">HoD Math & Professor</span>
        </div>
    </div>
</div>

<!-- AssociateProfessors -->
<!-- <div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/DrHassan.png" alt="">
            <div class="hover-text">
                PhD Computer Engg, Politecnico di Milano<br />
                MS Electrical Engg, TU Darmstadt<br />
                MS Electrical Engg, UET Taxila<br />
                BS Computer Engg, UET Taxila
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Dr. Hassan Nazir</h5>
            <span class="post">Associate Professor</span>
        </div>
    </div>
</div> -->

<!-- Doctors (PhD) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/DrAyesha.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science, IIU<br />
                MSCS, IIU<br />
                MCS, NUML
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Dr. Ayesha Manzoor</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/sadaf.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science, PIEAS<br />
                MS Computer Science, GCU<br />
                BSCS, PU
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Dr. Sadaf Gull</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/NaseerSb.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science, CUST<br />
                MSCS, MAJU<br />
                MCS,  IU
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Dr. Naseer Ahmed</h5>
            <span class="post">Associate Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/SaeedSb.jpg" alt="">
            <div class="hover-text">
                PhD Electrical Engg, CIIT<br />
                MS Electrical Engg, MAJU<br />
                MCS Electrical Engg, QAU
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Dr. Saeed Iqbal</h5>
            <span class="post">Assistant Professor & Assistant Director Discipline</span>
        </div>
    </div>
</div>

<!-- Assistant Professors (Non-PhD, Alphabetically) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/AdeelSb.jpg" alt="">
            <div class="hover-text">
                MBA Finance, SZABIST<br />
                B.Com (Hon) Commerce, Islamia University
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Adeel Sohail</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/afrasiab.jpg" alt="">
            <div class="hover-text">
                MSCS, CUST <br />
                BSIT, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Afrasiab Kaikobad</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrAftab.png" alt="">
            <div class="hover-text">
                MSCS, NUST <br />
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Aftab Khan</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrAmir.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi <br />
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Amir Rasheed</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/AzharSb.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science (In-Progress)
                UIIT, PMAS-AAUR Rawalpindi<br />
                MSCS, PMAS-AAUR Rawalpindi<br />
                BSCS Hons, PMAS-AAUR Rawalpindi<br />
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Azhar Jamil</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrKhalid.jpg" alt="">
            <div class="hover-text">
                MS English, Northern University<br />
                MA (Language & Lit) English, Sargodha<br />
                Diploma TEFL English, AIOU<br />
                LLB Law, Punjab
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Khalid Mehmood</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrAhsan.jpg" alt="">
            <div class="hover-text">
                MSCS, NUST Islamabad <br />
                MCS Computer Science, IIUI
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Muhammad Ahsan</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrZahid.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi<br />
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Muhammad Zahid</h5>
            <span class="post">Assistant Professor & Assistant Director Academics</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/sirmustafa.webp" alt="">
                        <div class="hover-text">
                            MSCS, Comsats Institute of Information Technology Islamabad,<br>
                            MSC, Quaid E Azam University Islamabad,<br>
                            BSC, Punjab University Lahore

                        </div>
                    </div>
                    <div class="team-content">
                        <h3 class="title">Muhammad Mustafa</h5>
                            <span class="post">Assistant Professor</span>
                    </div>
                </div>
            </div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrNauman.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi <br />
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Nauman Iqbal</h5>
            <span class="post">Assistant Professor & Assistant Director Industrial Linkage</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/NadiaM.jpg" alt="">
            <div class="hover-text">
                PhD Computer Science (In-Progress), STMU<br />
                MS Computer Science, FUUAST<br />
                Master of Computer Science, PMAS-AAUR Rawalpindi<br />
                BA Mass Communication, AIOU
                Pakistan
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Nadia Arif</h5>
            <span class="post">Assistant Professor & Assistant Director Admin</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MamNoor.jpg" alt="">
            <div class="hover-text">
                MS Information Security, NUST Pakistan<br />
                BSEE, UET Taxila Pakistan
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Noor ul Ain</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shafiq gondal.jpg" alt="">
           <div class="hover-text">
                            MSCS, FAST Islamabad,<br>
                            MCS, NUML,<br>
                            BSC, Punjab University
                        </div>
        </div>
        <div class="team-content">
            <h3 class="title">Shafiq Gondal</h3>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Mr.Shahid.jpg" alt="">
            <div class="hover-text">
                MS Mathematics, HITEC, Taxila<br />
                BS Mathematics, CIIT
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Shahid Rasheed</h5>
            <span class="post">Assistant Professor & Assistant Director SA</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/SirShahidJamil.jpg" alt="">
            <div class="hover-text">
                MSCS, UOL Pakistan <br />
                MSC Computer Science, QAU Pakistan
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Shahid Jamil</h5>
            <span class="post">Assistant Professor & Assistant Director Projects</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/ShahidASb.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi<br>
                MCS, Preston University
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Shahid Abid</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/sumaira.webp" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi<br>
                MCS, Preston University
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Sumaira Yousaf</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/UmarSb.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi<br />
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Umar Farooq</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<!-- Lecturers (Alphabetically) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Bini.jpeg" alt="">
            <div class="hover-text">
                MS Education, AIOU Pakistan <br />
                MS Management, Abasyn University Pakistan
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Beenish Abbasi</h5>
            <span class="post">Lecturer & Administration Officer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Ghousia.jpg" alt="">
            <div class="hover-text">
                MPhil Computer Science, QAU<br />
                BSIT, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Ghousia Tanveer</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/ihtisham.webp" alt="">
                        <div class="hover-text">
                            MPhil English Literature, NUML Islamabad
                            BS English, NUML Islamabad
                        </div>
                    </div>
                    <div class="team-content">
                        <h5 class="title">Ihtesham Saleem</h5>
                        <span class="post">Lecturer</span>
                    </div>
                </div>
            </div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Iqra.jpg" alt="">
            <div class="hover-text">
                MSCS, CUST<br>
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Iqra Sarwar</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/daniyal.jpg" alt="">
            <div class="hover-text">
                MSCS, CUST<br>
                BSCS, KICSIT UET Taxila
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Muhammad Daniyal</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/QasimSb.jpg" alt="">
            <div class="hover-text">
                MSC Mathematics, Punjab University<br />
                BS Mathematics, Punjab University
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Qasim Shehzad</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Rizwan.webp" alt="">
                        <div class="hover-text">
                            MSCS, Comsats Institute of Information Technology Abbottabad,<br>
                            MCS, Abbottabad University of Science and Technology,<br>
                            BSC, GPGC Abbottabad
                        </div>
                    </div>
                    <div class="team-content">
                        <h5 class="title">Rizwan Saddique</h5>
                        <span class="post">Lecturer</span>
                    </div>
                </div>
            </div>

<div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/roma.webp" alt="">
                        <div class="hover-text">
                            MS English, Foundation University Rawalpindi,<br>
                            M.A English, NUML Islamabad,<br>
                            B.A, AIOU
                        </div>
                    </div>
                    <div class="team-content">
                        <h5 class="title">Roma Pervaiz</h5>
                        <span class="post">Lecturer</span>
                    </div>
                </div>
            </div>




<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MamSadiqa.jpg" alt="">
            <div class="hover-text">
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Sadiqa Haider</h5>
            <span class="post"> Lecturer & Graphic Designer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shafqat.jpg" alt="">
            <div class="hover-text">
                MS Data Science, Air University Islamabad
                BSIT, University of Sargodha
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Shafqat Ullah</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/sumiya.jpg" alt="">
            <div class="hover-text">
                MSCS, PMAS-AAUR Rawalpindi<br />
                BSCS, Preston University Islamabad
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Summiya Islam</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/WaseemSb.jpg" alt="">
            <div class="hover-text">
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Waseem Ashraf</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Zahida.png" alt="">
            <div class="hover-text">
                MSCS, BIIT,<br>
                MCS, BIIT<br>
                B.A, BZU
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Zahida Khalid</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Zohaib.jpeg" alt="">
            <div class="hover-text">
                MPhil Mathematics, Riphah University<br />
                MSC Mathematics, University of Poonch
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Zohaib Sagheer</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<!-- Junior Lecturers (Alphabetically) -->

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/dummy.png" alt="">
            <div class="hover-text">BSIT, BIIT</div>
        </div>
        <div class="team-content">
            <h5 class="title">Amina Munir</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Aqeel.jpg" alt="">
            <div class="hover-text">MIT, PMAS-AAUR Rawalpindi</div>
        </div>
        <div class="team-content">
            <h5 class="title">Aqeel Ahmed</h5>
            <span class="post">Junior Lecturer & Manager Accounts</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Hina.jpg" alt="">
            <div class="hover-text">MCS, PMAS-AAUR Rawalpindi</div>
        </div>
        <div class="team-content">
            <h5 class="title">Hina Afzal</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/H.jpg" alt="">
            <div class="hover-text">
                BSIT, BIIT
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Haleema Sagheer</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Hammad.jpg" alt="">
            <div class="hover-text">
                MSIT, PMAS-AAUR Rawalpindi<br />
                BCom, Punjab University
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Hammad Arshad</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Javeria abbasi.jpg" alt="">
            <div class="hover-text">BSIT, BIIT</div>
        </div>
        <div class="team-content">
            <h3 class="title">Jaweria Abbasi</h5>
            <span class="post">Junior lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/laiba.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Laiba Zafar</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/maila.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Mailah Tariq</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Mehmoona.jpg" alt="">
            <div class="hover-text">MCS, Islamic University Islamabad, Pakistan</div>
        </div>
        <div class="team-content">
            <h3 class="title">Mehmoona Jhangir</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Mona.jpg" alt="">
            <div class="hover-text">BSCS, BIIT</div>
        </div>
        <div class="team-content">
            <h3 class="title">Mona Shafqat</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Nomaail.png" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Nomail Butt</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/QariAbdulHameed.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Qari Abdul Hameed</h5>
            <span class="post">Junior Lecturer & Librarian</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/raheem.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Raheem Akbar</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/tallah.webp" alt="">
            <div class="hover-text">
                BSCS, BIIT <br>
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Raja Talha Ayaz</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Riffat.jpg" alt="">
            <div class="hover-text">BSCS, BIIT</div>
        </div>
        <div class="team-content">
            <h5 class="title">Riffat Liaqat</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Rubab.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Rubab Fatima</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/sana liaqat.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Sana Liaqat</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/ali hussain.jpg" alt="">
            <div class="hover-text">BSIT, BIIT</div>
        </div>
        <div class="team-content">
            <h3 class="title">Syed Ali Hussain Rizvi</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                         <img src="assets/img/faculty/summaya.webp" alt="">
                      
                        
                        <div class="hover-text">MSCS, PMAS-UAAR Rawalpindi,<br>
                            BSCS, PMAS-UAAR Rawalpindi</div>
                    </div>
                    <div class="team-content">
                        <h3 class="title">Sumayya Rashid </h5>
                            <span class="post">Junior Lecturer</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                        <img src="assets/img/faculty/Ramzan-jl.webp" alt="">
                        <div class="hover-text">BSCS(AI), BIIT
                        </div>
                    </div>
                    <div class="team-content">
                        <h3 class="title">Ramzan Akhtar </h5>
                            <span class="post">Junior Lecturer</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="our-team">
                    <div class="pic">
                         <img src="assets/img/faculty/Sammrish-jl.webp" alt=""> 
                        <div class="hover-text">MCS, BIIT,<br>
                            BCS, University of Sargodha
                        </div>
                    </div>
                    <div class="team-content">
                        <h3 class="title">Sammrish Ijaz </h5>
                            <span class="post">Junior Lecturer</span>
                    </div>
                </div>
            </div>

            <div id="lab-assistants-tab">
                <h3>Software Engineering Department
                </h3>
            </div>

         <!-- Heads of Department (HoD) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/irum ilyas.jpg" alt="">
            <div class="hover-text">
                PhD CS, PMAS-AAUR Rawalpindi<br>
                MSSE, International Islamic University Islamabad<br>
                BSCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Dr. Irum Ilyas</h5>
            <span class="post"> HoD SE & Assistant Professor </span>
        </div>
    </div>
</div>

<!-- Doctors (PhD) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Zeeshan.jpg" alt="">
            <div class="hover-text">
                PhD Electronic Engineering, ISRA University<br />
                MS Electronic Engineering, IIUI<br />
                MSC Computer Science, IIUI<br />
                BSC Islamia University Bahawalpur<br />
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Dr. Zeeshan Muzaffar</h5>
            <span class="post">Assistant Professor & Assistant Director QEC</span>
        </div>
    </div>
</div>

<!-- Assistant Professors (Alphabetically) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/AliBintahir.jpg" alt="">
            <div class="hover-text">
                MS Mobile & Sat Comm, University of Glamorgan, Wales, UK<br />
                BSE, Bahria University Pakistan
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Ali Bin Tahir</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrAzeem.jpg" alt="">
            <div class="hover-text">
                MSCS Data Mining, PMAS-UAAR Rawalpindi<br />
                MCS, PMAS-UAAR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Azeem Mushtaq</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Tayyaba.jpg" alt="">
            <div class="hover-text">
                MSSE, Bahria University<br />
                BSCS, FUU
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Tayyaba Baseer</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/zer.jpg" alt="">
            <div class="hover-text">
                MSIT, NUST<br>
                MIT, QAU<br>
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Zer Afshan Gohar</h5>
            <span class="post">Assistant Professor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/sadia Murtaza.jpg" class="img-fluid" alt="Dr. Jamil Sawar">
            <div class="hover-text">
                            MS(CE ),
                            Comsats Institute of Information Technology,<br>BSCS,
                            Baqai Medical University
                        </div>
        </div>
        <div class="team-content text-center">
            <h5 class="title">Sadia Murtaza</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<!-- Lecturers (Alphabetically) -->
<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/farhana.jpg" alt="">
            <div class="hover-text">
                MSCS, CUST <br>
                MCS, Muhammad Ali Jinnah University<br>
                BSc, Government Degree College for Women Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Farhana Tanveer</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/HamzaSb.jpg" alt="">
            <div class="hover-text">
                MSCS, Iqra University<br>
                BSEE, NUML Pakistan<br>
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Hamza Sakhi</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/MrIrfan.jpg" alt="">
            <div class="hover-text">
                MSc Mathematics, Punjab University<br />
                BSc Mathematics, BZU
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Muhammad Irfan</h3>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/SohailAdil.jpg" alt="">
            <div class="hover-text">
                MSSE, FAST<br />
                BSCS, CUST
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Sohail Adil Khan</h5>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shaheeq.jpg" alt="">
            <div class="hover-text">
                MSCS (AI), PMAS-AAUR Rawalpindi<br />
                BSCS, GCUF-Government College University Faisalabad
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Syed Shaheeq Raza</h3>
            <span class="post">Lecturer</span>
        </div>
    </div>
</div>

<!-- Junior Lecturers (Alphabetically) -->
<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/iqra ejaz.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--                MCS, PMAS-AAUR Rawalpindi-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Iqra Ejaz</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/Mariyum.jpg" alt="">-->
<!--            <div class="hover-text">MCS, PMAS-AAUR Rawalpindi</div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Maryam Gulshaid</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/amir.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--                BSCS, BIIT-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h3 class="title">Muhammad Amir Abbas</h3>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/Purwa.jpg" alt="">-->
<!--            <div class="hover-text">BSCS, BIIT</div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Purwa Tariq</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/suliman.webp" alt="">-->
<!--            <div class="hover-text">BSSE, BIIT</div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Muhammad Suliman haider</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets\img\faculty\sameernew1.webp" alt="">-->
<!--            <div class="hover-text">BSSE, BIIT</div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Muhammad Sameer Abbasi</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets\img\faculty\sabir1.webp" alt="image not found">-->
<!--            <div class="hover-text">-->
<!--                MCS, PMAS-AAUR Rawalpindi<br />-->
<!--                BSC Punjab University-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Sabir Khan</h5>-->
<!--            <span class="post">Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->




<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/iqra ejaz.jpg" alt="">
            <div class="hover-text">
                MCS, PMAS-AAUR Rawalpindi
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Iqra Ejaz</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Mariyum.jpg" alt="">
            <div class="hover-text">MCS, PMAS-AAUR Rawalpindi</div>
        </div>
        <div class="team-content">
            <h5 class="title">Maryam Gulshaid</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/amir.jpg" alt="">
            <div class="hover-text">
                BSCS, BIIT
            </div>
        </div>
        <div class="team-content">
            <h3 class="title">Muhammad Amir Abbas</h3>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets\img\faculty\sameernew1.webp" alt="">
            <div class="hover-text">BSSE, BIIT</div>
        </div>
        <div class="team-content">
            <h5 class="title">Muhammad Sameer Abbasi</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/suliman.webp" alt="">
            <div class="hover-text">BSSE, BIIT</div>
        </div>
        <div class="team-content">
            <h5 class="title">Muhammad Suliman Haider</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Purwa.jpg" alt="">
            <div class="hover-text">BSCS, BIIT</div>
        </div>
        <div class="team-content">
            <h5 class="title">Purwa Tariq</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets\img\faculty\sabir1.webp" alt="image not found">
            <div class="hover-text">
                MCS, PMAS-AAUR Rawalpindi<br />
                BSC Punjab University
            </div>
        </div>
        <div class="team-content">
            <h5 class="title">Sabir Khan</h5>
            <span class="post">Junior Lecturer</span>
        </div>
    </div>
</div>


<!-- Allied Health Department -->

<!--            <div id="lab-assistants-tab">-->
<!--                <h3>Allied Health Department-->
<!--                </h3>-->
<!--            </div>-->
<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/abdulhanan.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--              MS Medical Laboratory Sciences, Riphah University, <br>-->
<!--              BS Medical Laboratory Technology, Sarhad University of Information & Technology-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Abdul Hanan</h5>-->
<!--            <span class="post">Assistant Professor</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/aziz.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--                MPhil Molecular Biology, Islamia College University, <br>-->
<!--                BS Medical Laboratory Technology, Khyber Medical University Peshawar-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Aziz ur Rehman</h5>-->
<!--            <span class="post">Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/majeed.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--              BS Medical Laboratory Technology (MLT), Khyber Medical University-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Abdul Majeed</h5>-->
<!--            <span class="post">Coordinator Allied Health / Junior Lecturer</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--<div class="col-md-3 col-sm-6">-->
<!--    <div class="our-team">-->
<!--        <div class="pic">-->
<!--            <img src="assets/img/faculty/Zulfiqar sahab.jpg" alt="">-->
<!--            <div class="hover-text">-->
<!--              BA, University of Peshawar <br> Diploma in Ophthalmic Tech, HMC, Peshawar-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="team-content">-->
<!--            <h5 class="title">Zulfiqar Ahmed</h5>-->
<!--            <span class="post">Lab Assistant</span>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- Lab Staff -->
<div id="lab-assistants-tab">
    <h3>Labs</h3>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Sajjad.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Sajjad Mehmood</h5>
            <span class="post">Lab Administrator</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/nouman.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Nauman Aziz</h5>
            <span class="post">Lab Assistant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shehryar.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Shahab Hassan</h5>
            <span class="post">Lab Assistant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Awais.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Awais Bilal</h5>
            <span class="post">Lab Assistant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shahid.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Shahid Iqbal</h5>
            <span class="post">Lab Assistant</span>
        </div>
    </div>
</div>

<!-- Facilities Staff -->
<div id="lab-assistants-tab">
    <h3>Facilities</h3>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Shaukat.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Shaukat</h5>
            <span class="post">Supervisor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/imran.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Imran Hussain</h5>
            <span class="post">Assistant Supervisor</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/shakeel.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Shakeel Ahmed</h5>
            <span class="post">Office Assistant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/saliq.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Salik Hussain</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/nisar.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Muhammad Nisar</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Israr.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Israr Ali</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/ibrar.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Ibrar Hussain</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Fayyaz.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Fayyaz</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/ahmed.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Muhammad Ahmed</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/mubashir.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Mubashir Khan</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/muqarab.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Muqarab Hussain</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets\img\dilshad1.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Dilshad Ali</h5>
            <span class="post">Attendant</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/maqsood.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Maqsood Khan</h5>
            <span class="post">Electrician</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/amjid.jpg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Amjad Masih</h5>
            <span class="post">Electrician</span>
        </div>
    </div>
</div>

<!-- <div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/anwar.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Anwar Bhatti</h5>
            <span class="post">Electrician</span>
        </div>
    </div>
</div> -->



<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets\img\faculty\jamil.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Jamil Ashraf Masih</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>



<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/mushtaq.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Mushtaq Masih</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Samsoon.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Samsoon</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/nabeel.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Nabeel</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Perwish-khokar.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Perwish Khokhar</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/nasir.jpeg" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Nasir Mashi</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

<div class="col-md-3 col-sm-6">
    <div class="our-team">
        <div class="pic">
            <img src="assets/img/faculty/Hanook.webp" alt="">
        </div>
        <div class="team-content">
            <h5 class="title">Hanook Masih</h5>
            <span class="post">Sweeper</span>
        </div>
    </div>
</div>

    </div>
    </div>

    <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include 'footer.php'; ?>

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
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }
        $(document).ready(function() {
            setTimeout(hideLoader, 200);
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