<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Programs</title>
     <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">
    
    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
    
    <!-- Include Bootstrap CSS and JS, and your custom CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8sh+or4lc2e5c5xmK9HqcF5f5Oj04meM1a7xj"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="assets1/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="assets1/css/academic_program.css">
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
    <style>
        .list-group-item.active {
            color: white !important;

            border-color: transparent;
        }

        .content h2 {
            text-align: center;
            color: #333;
        }

        h4 {
            text-align: center;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 0.9em;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .main-table thead tr {
            background-color: #009879;
            color: #ffffff;
            text-align: left;
            font-weight: bold;
        }

        .main-table th,
        .main-table td {
            padding: 12px 15px;
            border: 2px solid #009879;
            border: 1px solid #ddd;
        }

        .main-table tbody tr {
            border-bottom: 1px solid #ddd;
        }

        .main-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .main-table tbody tr:last-of-type {
            border-bottom: 2px solid #009879;
        }

        .main-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .content {

            text-align: justify;
            font-weight: 500;
            color: black;
        }

        h2 {
            text-align: center;
        }

        p {
            margin-top: 1em;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        .content {
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2,
        h3 {
            text-align: center;
            color: #333;
        }

        h4 {
            margin-top: 20px;
            color: #555;
        }

        p,
        ul {
            text-align: justify;
            margin: 10px 0;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 10px;
        }

        .example-project {
            font-style: italic;
            color: #666;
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

        @media (max-width: 768px) {

            /* Hide the menu initially */
            .navbar-collapse {
                display: none;
            }

            /* Show the menu when the show class is added */
            .navbar-collapse.show {
                display: block;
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

    <div class="tab-pane fade show active" role="tabpanel">
        <div class="row d-flex">
            <div class="col-lg-8 mt-2 d-flex flex-column ai-main-img">
                <!--<h3>Software Engineering</h3>-->
                <img src="assets1/images/artificial-section.webp" alt="">

            </div>
            <div class="col-lg-4 mt-4 d-flex flex-column">
                <div class="info-table ai-side-bar">
                    <ul class="ai-sidebar-list">
                        <li class="list-group-item" type="button" data-target="degree-desc">Introduction</li>
                        <li class="list-group-item" type="button" data-target="procedure">How to get in</li>
                        <li class="list-group-item" type="button" data-target="credit-hours">Degree Requirements</li>
                        <li class="list-group-item" type="button" data-target="PLOs">Learning Outcomes</li>
                        <li class="list-group-item" type="button" data-target="4-year-timetable">4 Year Plan</li>
                        <li class="list-group-item" type="button" data-target="advisors-career">Advisors & Career</li>
                        <li class="list-group-item" type="button" data-target="facilities">Facilities</li>
                        <li class="list-group-item" type="button" data-target="fyp-research">FYP & Research</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mt-3 ai-bottom">

            <div id="degree-desc" class="content">
                <div class="ai-content-top"></div>
                <h1 class="title ai-content-head">BSCS (AI) Degree Description</h1>
                <p class="ai-content-para">In today’s technology driven era, there is a growing demand
                    for Computer Scientists in Pakistan due to an increasing dependency on technology across various
                    sectors. The Bachelor of Science in Computer Science with a specialisation in Artificial
                    Intelligence degree program provides a comprehensive and forward-thinking educational path for
                    students interested in having the interest of computer systems. This degree provides students with a
                    solid foundation in computer science, preparing them to flourish in an ever-changing technological
                    world.
                    <br><br>
                    As the world of information technology evolves, there is a greater need than ever for computer
                    scientists who understand the fundamental concepts of computing. Our education starts with a solid
                    foundation in key computer science principles, including programming, data structures, algorithms,
                    and computer architecture. Students will learn competency in a variety of programming languages as
                    well as problem-solving skills necessary for dealing with complicated real-world situations.
                    <br><br>
                    The program's emphasis on Artificial Intelligence guarantees that graduates have a diverse skill
                    set, making them adaptable to a variety of professional prospects in computer science. This
                    specialisation provides students with the tools they need to excel in a variety of computing
                    positions, from software development to database management.
                </p>
                <br />
                <div class="accordion" id="accordionArtificialIntelligence">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOneAI">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOneAI" aria-expanded="true" aria-controls="collapseOneAI">
                                What are the eligibility criteria for scholarships offered by the institution?
                            </button>
                        </h2>
                        <div id="collapseOneAI" class="accordion-collapse collapse show" aria-labelledby="headingOneAI"
                            data-bs-parent="#accordionArtificialIntelligence">
                            <div class="accordion-body">


                                <p class="ai-content-para">Merit scholarship is awarded to students who
                                    get 80% Marks or above.</p>
                                <p class="ai-content-para">Need based scholarship is awarded to some
                                    students after the process.</p>

                            </div>
                        </div>

                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwoAI">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwoAI" aria-expanded="false" aria-controls="collapseTwoAI">
                                Is it possible to submit the semester fee through instalment payments?
                            </button>
                        </h2>
                        <div id="collapseTwoAI" class="accordion-collapse collapse" aria-labelledby="headingTwoAI"
                            data-bs-parent="#accordionArtificialIntelligence">
                            <div class="accordion-body">
                                <p class="ai-content-para">Yes, students can submit their fee through
                                    instalment payments.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThreeAI">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThreeAI" aria-expanded="false" aria-controls="collapseThreeAI">
                                Is the institute affiliated with Arid Agriculture University?
                            </button>
                        </h2>
                        <div id="collapseThreeAI" class="accordion-collapse collapse" aria-labelledby="headingThreeAI"
                            data-bs-parent="#accordionArtificialIntelligence">
                            <div class="accordion-body">
                                <p class="ai-content-para"> Yes, our institute is affiliated with Arid
                                    Agriculture University, and the degree
                                    offered is
                                    accredited by Arid Agriculture University Rawalpindi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFourAI">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFourAI" aria-expanded="false" aria-controls="collapseFourAI">
                                How can students access the class timetable or schedule for the semester?
                            </button>
                        </h2>
                        <div id="collapseFourAI" class="accordion-collapse collapse" aria-labelledby="headingFourAI"
                            data-bs-parent="#accordionArtificialIntelligence">
                            <div class="accordion-body">
                                <p class="ai-content-para"> Students can access the class timetable or
                                    schedule for the semester through several
                                    channels.
                                    Firstly, the administration sends the timetable to students' respective official
                                    Whatsapp groups
                                    established by the university. Additionally, the schedule is prominently displayed
                                    on notice boards
                                    across campus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFiveAI" aria-expanded="false" aria-controls="collapseFiveAI">
                                How many degree programs are offered by your institute?
                            </button>
                        </h2>
                        <div id="collapseFiveAI" class="accordion-collapse collapse" aria-labelledby="headingFiveAI"
                            data-bs-parent="#accordionArtificialIntelligence">
                            <div class="accordion-body">
                                Degree Programs offered:
                                <ul>
                                    <p>• BSCS (General Computing)</p>
                                    <p>• BSCS (Artificial Intelligence)</p>
                                    <p>• BS Software Engineering</p>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container my-5">





                <div id="procedure" class="content  mt-3 ai-admis-req">
                    <div class="ai-content-top"></div>
                    <div class="row">
                        <div class="col-sm-12 ai-align-left">
                            <h1 class="title ai-admis-head-1">Admission Requirements</h1>
                            <div class="ai-admis-margin-top pre-icon">
                                <img src="assets1/icons/AdmissionRequirements.webp" alt="Admission Icon">
                                <div class="ai-admis-left">
                                    <h5 class="green-color">BSCS(AI) Pre-requisites</h5>
                                    <p class="ai-content-para">50% marks in A-levels or
                                        Intermediate from recognized institutions, in any of the following areas: </p>
                                    <ul class="custom-list">
                                        <li>F.Sc Pre-Engineering</li>
                                        <li>I.CS</li>
                                        <li>F.Sc with Mathematics</li>
                                        <li>F.Sc Pre-Engineering</li>
                                        <li>F.Sc Pre-Medical</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="ai-admis-margin-top procedure-icon">
                                <img src="assets1/icons/ADMISSION FORM.webp" alt="Admission Icon">
                                <div class="ai-admis-left">
                                    <h5 class="green-color">Procedure for Admission</h5>
                                    <p class="ai-content-para">Individuals interested in joining BIIT
                                        can begin by visiting our office to obtain an application form or by downloading
                                        it from our website and completing it. Once the form is filled out, they can
                                        either submit it in person or post it to us along with the required documents.
                                        Alternatively, they can opt for the online application process by filling out
                                        the form available on our website and attaching the necessary documents.

                                        After submitting the application, they will need to wait for further
                                        communication from us. This could involve receiving a call from our admission
                                        team or being included in the merit list.

                                        Upon acceptance, successful candidates will be officially enrolled in our
                                        institution. They will then be provided with a fee payment form, which must be
                                        completed by a specified deadline to secure their position. Failure to meet this
                                        deadline may result in the cancellation of their enrollment and a seat will be
                                        offered to the next candidate on the waiting list.
                                    </p>
                                </div>
                            </div>
                            <div class="ai-admis-margin-top selection-icon">
                                <img src="assets1/icons/Merit-List.webp" alt="Admission Icon">
                                <div class="ai-admis-left">
                                    <h5 class="green-color">Selection</h5>
                                    <p class="ai-content-para">All admissions for undergraduate and
                                        graduate students
                                        shall be regulated and
                                        recommended by the Admission Committee, after compiling a merit list based on
                                        the grade/marks obtained in
                                        previous qualifications.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>





                <div id="credit-hours" class="content ai-admis-req">
                    <div class="ai-content-top"></div>
                    <h1 class="title ai-content-head">Degree Requirements (Credit Hours)</h1>
                    <p class="ai-content-para">The BSAI students are required to take the following 44
                        courses to earn 130 credit hours.
                        These courses are designed to meet the general HEC requirements as proposed by the National
                        Curriculum
                        Revision
                        Committee (2023).</p>
                    <table class="table table-bordered main-table degree-req-table table-responsive">
                        <thead>
                            <tr class="table-colored-row">
                                <th class="table-col">Areas</th>
                                <th class="table-col">Credit Hours</th>
                                <th class="table-col">Courses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-col">Computing Core</td>
                                <td class="table-col">46</td>
                                <td class="table-col">14</td>
                            </tr>
                            <tr>
                                <td class="table-col">Domain Core</td>
                                <td class="table-col">18</td>
                                <td class="table-col">6</td>
                            </tr>
                            <tr>
                                <td class="table-col">Domain Elective</td>
                                <td class="table-col">21</td>
                                <td class="table-col">7</td>
                            </tr>
                            <tr>
                                <td class="table-col">Mathematics & Supporting Courses</td>
                                <td class="table-col">12</td>
                                <td class="table-col">4</td>
                            </tr>
                            <tr>
                                <td class="table-col">Elective Supporting Courses</td>
                                <td class="table-col">3</td>
                                <td class="table-col">1</td>
                            </tr>
                            <tr>
                                <td class="table-col">General Education Requirement</td>
                                <td class="table-col">30</td>
                                <td class="table-col">12</td>
                            </tr>
                            <tr class="table-row">
                                <td class="table-col">Totals</td>
                                <td class="table-col">130</td>
                                <td class="table-col">44</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="PLOs" class="content ai-admis-req">
                    <div class="ai-content-top"></div>
                    <h1 class="title ai-content-head">Learning Outcomes</h1><br />

                    <h4 class="title learn-head">Graduates will be able
                        to:</h4><br />
                    <ul class="learn-points">
                        <li>
                            <!-- <h3 style="font-size: 20px; text-align: left;color: #0c7347;" class="title">Demonstrate a robust command of diverse
                        programming languages</h3> -->
                            <ul class="learn-main-points">
                                <li>Adept knowledge of data
                                    structures and
                                    mastery of algorithms</li>
                                <li>Construct efficient and scalable
                                    software
                                    solutions</li>
                                <li>Develop applications across
                                    various
                                    platforms</li>
                                <li>Adhere to industry standards and
                                    user
                                    requirements</li>
                                <li>Deliver high-quality solutions
                                </li>
                                <li>Focus on data integrity,
                                    security, and
                                    efficient retrieval</li>
                                <li>Facilitate informed
                                    decision-making
                                    processes</li>
                                <li>Create and maintain interactive
                                    and
                                    user-friendly web applications</li>
                                <li>Incorporate knowledge of web
                                    technologies, design principles, and accessibility standards</li>
                                <li>Implement best practices,
                                    particularly in
                                    agile development</li>
                                <li>Ensure efficient and
                                    collaborative
                                    software development processes</li>
                                <li>Collaborate effectively within
                                    multidisciplinary teams</li>
                                <li>Convey technical information to
                                    non-technical stakeholders clearly and concisely</li>
                                <li>Plan, execute, and deliver
                                    software
                                    projects on time and within budget</li>
                                <li>Ensure successful implementation
                                    of
                                    software solutions in real-world scenarios</li>
                            </ul>
                        </li>



                    </ul>
                </div>



                <div id="4-year-timetable" class="content ai-admis-req">
                    <div class="ai-content-top"></div>
                    <h1 class="title ai-admis-head-1">4 Year Plan</h1><br />
                    <p class="plan-para">
                        Students are required to take the following 44 courses to earn 130 credit hours (Revised June
                        2023, NCRC 2023)
                    </p>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">

                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">Computing Core (46/130)
                                        14 Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>
                            <!-- <tr style="background-color: #009879; color: #ffffff; text-align: center; font-weight: bold;">
                            <td style="padding: 12px 15px; border: 1px solid #fff;">#</td>
                            <th style="padding: 12px 15px;  border: 1px solid #fff;">Sem #
                            </th>
                            <th style="padding: 12px 15px;  border: 1px solid #fff;">Codes
                            </th>
                            <th style="padding: 12px 15px;  border: 1px solid #fff;">Pre-Reqs
                            </th>
                            <th style="padding: 12px 15px; border: 1px solid #fff;">Course
                                Title</th>
                            <th style="padding: 12px 15px;  border: 1px solid #fff;">Credit
                                hours</th>
                        </tr> -->


                            <tbody class="text-center plan-main-table-1">
                                <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
                <td class="table-col" style="color: white;"></td>
                <td class="table-col" style="color: white;"></td>
                <td class="table-col" style="color: white;"></td>
                <td class="table-col" style="color: white;"></td>
                <td class="table-col" style="color: white;">Computing Core (46/130) 14 Courses</td>
                <td class="table-col" style="color: white;"></td>
            </tr> -->

                                <tr>
                                    <td>1</td>
                                    <td>1</td>
                                    <td>CSC-101</td>
                                    <td></td>
                                    <td>Programming Fundamentals
                                    </td>
                                    <td>4 (3-3)</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>2</td>
                                    <td>CSC-102</td>
                                    <td>CSC-101</td>
                                    <td>Object Oriented
                                        Programming</td>
                                    <td>4 (3-3)</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>CSC-103</td>
                                    <td></td>
                                    <td>Database Systems</td>
                                    <td>4(3-3)</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>2</td>
                                    <td>CSC-111</td>
                                    <td></td>
                                    <td>Digital Logic Design</td>
                                    <td>3(2-3)</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>CSC-201</td>
                                    <td>CSC-102</td>
                                    <td>Data Structures</td>
                                    <td>4(3-3)</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>CSC-202</td>
                                    <td>CSC-102</td>
                                    <td>Information Security</td>
                                    <td>3 (2-3)</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>3</td>
                                    <td>CSC-203</td>
                                    <td></td>
                                    <td>Artificial Intelligence
                                    </td>
                                    <td>3 (2-3)</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>3</td>
                                    <td>CSC-204</td>
                                    <td></td>
                                    <td>Computer Networks</td>
                                    <td>3 (2-3)</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>3</td>
                                    <td>CSC-205</td>
                                    <td></td>
                                    <td>Software Engineering</td>
                                    <td>3 (3-3)</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>4</td>
                                    <td>CSC-211</td>
                                    <td>CSC-111</td>
                                    <td>Computer Organization
                                        &amp;
                                        Assembly Language</td>
                                    <td>3 (2-3)</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>5</td>
                                    <td>CSC-301</td>
                                    <td></td>
                                    <td>Operating Systems</td>
                                    <td>3 (2-3)</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>7</td>
                                    <td>CSC-401</td>
                                    <td>CSC-201</td>
                                    <td>Analysis of Algorithms
                                    </td>
                                    <td>3 (3-0)</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td>7</td>
                                    <td>CSC-498</td>
                                    <td></td>
                                    <td>Final Year Project-I</td>
                                    <td>2 (0-6)</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td>8</td>
                                    <td>CSC-499</td>
                                    <td>CSC-498</td>
                                    <td>Final Year Project-II</td>
                                    <td>4 (0-12)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">

                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">Domain Core (18/130) 6
                                        Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>
                            <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;">Domain Core (18/130) 6 Courses </td>
        <td class="table-col" style="color: white;"></td>
    </tr> -->
                            <tr class="plan-main-table-2">
                                <td>15</td>
                                <td>5</td>
                                <td>CSC-302</td>
                                <td></td>
                                <td>Theory of Automata</td>
                                <td>3(3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>16</td>
                                <td>5</td>
                                <td>CSC-303</td>
                                <td>CSC-103</td>
                                <td>Advance Database Management
                                    Systems</td>
                                <td>3 (2-3)</td>
                            </tr>




                            <tr class="plan-main-table-2">
                                <td>17</td>
                                <td>6</td>
                                <td>CSC-311</td>
                                <td>CSC-211</td>
                                <td>Computer Architecture</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>18</td>
                                <td>6</td>
                                <td>CSC-312</td>
                                <td>CSC-302</td>
                                <td>Compiler Construction</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>19</td>
                                <td>6</td>
                                <td>CSC-313</td>
                                <td></td>
                                <td>HCI and Computer Graphics</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>20</td>
                                <td>6</td>
                                <td>CSC-314</td>
                                <td>CSC-301</td>
                                <td>Parallel and Distributed
                                    Computing</td>
                                <td>3 (2-3)</td>
                            </tr>

                        </table>
                    </div>



                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">

                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">Domain Elective
                                        (21/130) 7
                                        Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>
                            <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;">Domain Elective (21/130) 7 Courses</td>
        <td class="table-col" style="color: white;"></td>
    </tr> -->

                            <tr class="plan-main-table-2">
                                <td>21</td>
                                <td>4</td>
                                <td>CAI-261</td>
                                <td></td>
                                <td>Programming for AI</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>22</td>
                                <td>4</td>
                                <td>CAI-262</td>
                                <td>CSC-203</td>
                                <td>Machine Learning</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>23</td>
                                <td>5</td>
                                <td>CAI-361</td>
                                <td>CAI-261</td>
                                <td>Artificial Neural Networks &
                                    Deep
                                    Learning</td>
                                <td>3 (2-3)</td>
                            </tr>

                            <tr class="plan-main-table-2">
                                <td>24</td>
                                <td>6</td>
                                <td>CAI-363</td>
                                <td>CAI-361</td>
                                <td>Computer Vision</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>25</td>
                                <td>6</td>
                                <td>CAI-466</td>
                                <td></td>
                                <td>Deep Learning</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>26</td>
                                <td>7</td>
                                <td>CSC-353</td>
                                <td></td>
                                <td>Mobile Application Development
                                    1</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>27</td>
                                <td>5</td>
                                <td>CAI-364</td>
                                <td>CAI-361</td>
                                <td>Natural Language Processing
                                </td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-362</td>
                                <td></td>
                                <td>Knowledge Representation &
                                    Reasoning</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-461</td>
                                <td>CAI-262</td>
                                <td>Reinforcement Learning</td>
                                <td>3 (2-3)</td>
                            </tr>

                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-365</td>
                                <td> </td>
                                <td>Fuzzy Systems</td>
                                <td>3 (2-3)</td>
                            </tr>

                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-366</td>
                                <td> </td>
                                <td>Swarm Intelligence</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-367</td>
                                <td></td>
                                <td>Agent Based Modeling</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>CAI-462</td>
                                <td> </td>
                                <td>Speech Processing</td>
                                <td>3 (2-3)</td>
                            </tr>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">


                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">Mathematics and
                                        Supporting
                                        Courses (12/130) 4 Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>
                            <!-- <tr cla
                <tr class="plan-main-table">
                    <td>#</td>
                    <td>Sem #</td>
                    <td>Codes</td>
                    <td>Pre-Reqs</td>
                    <td>Course
                        Title</td>
                    <td>Credit
                        hours</td>
                </tr>
                <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;">Mathematics and Supporting Courses (12/130) 4 Courses</td>
        <td class="table-col" style="color: white;"></td>
    </tr> -->


                            <tr class="plan-main-table-2">
                                <td>28</td>
                                <td>2</td>
                                <td>MTH-102</td>
                                <td>MTH-101</td>
                                <td>Multivariable Calculus</td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>29</td>
                                <td>2</td>
                                <td>MTH-103</td>
                                <td>MTH-101</td>
                                <td>Linear Algebra</td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>30</td>
                                <td>3</td>
                                <td>SST-101</td>
                                <td></td>
                                <td>Probability & Statistics</td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>31</td>
                                <td>7</td>
                                <td>ENG-401</td>
                                <td>ENG-202</td>
                                <td>Technical & Business Writing
                                </td>
                                <td>3 (3-0)</td>
                            </tr>
                            <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
<td class="table-col" style="color: white;"></td>
<td class="table-col" style="color: white;"></td>
<td class="table-col" style="color: white;"></td>
<td class="table-col" style="color: white;"></td>
<td class="table-col" style="color: white;">Elective Supporting Courses (3/130) 1 Course</td>
<td class="table-col" style="color: white;"></td>
</tr> -->



                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">


                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">Mathematics and
                                        Supporting
                                        Courses (3/130) 1 Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>


                            <tr class="plan-main-table-2">
                                <td>32</td>
                                <td>7</td>
                                <td>MGT-351</td>
                                <td></td>
                                <td>Social Science (Example:
                                    Introduction to Marketing)</td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>.</td>
                                <td></td>
                                <td>MGT-322</td>
                                <td></td>
                                <td>Social Science (Example:
                                    Financial Accounting)</td>
                                <td>3 (3-0)</td>
                            </tr>

                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">

                            <tr>
                                <div>
                                    <h5 class="table-col text-center plan-color-marg">General Education
                                        Requirement as
                                        per HEC UG Education Policy 2022 (30/130) 12 Courses</h5>

                                </div>

                            </tr>
                            <tr class="plan-main-table">
                                <td>#</td>
                                <td>Sem #</td>
                                <td>Codes</td>
                                <td>Pre-Reqs</td>
                                <td>Course
                                    Title</td>
                                <td>Credit
                                    Hours</td>
                            </tr>
                            <!-- <tr class="table-colored-row"style="background-color: #009879; color: white;">
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;">General Education Requirement as per HEC UG Education Policy 2022 (30/130) 12 Courses</td>
        <td class="table-col" style="color: white;"></td>
    </tr> -->

                            <tr class="plan-main-table-2">
                                <td>33</td>
                                <td>1</td>
                                <td>CSC-100</td>
                                <td></td>
                                <td>Application of Information &
                                    Communication Technologies</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <!-- <tr class="table-colored-row" style="background-color: #009879; color: white;">
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;"></td>
        <td class="table-col" style="color: white;">Elective Supporting Courses (3/130) 1 Course</td>
        <td class="table-col" style="color: white;"></td>
    </tr> -->

                            <tr class="plan-main-table-2">
                                <td>34</td>
                                <td>1</td>
                                <td>CSC-110</td>
                                <td></td>
                                <td>Discrete Structures</td>
                                <td>3 (3-0)</td>
                            </tr>

                            <tr class="plan-main-table-2">
                                <td>35</td>
                                <td>1</td>
                                <td>MTH-101</td>
                                <td> </td>
                                <td>Calculus and Analytic Geometry
                                    </p>
                                </td>
                                <td>3 (3-0)</p>
                                </td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>36</td>
                                <td>1</td>
                                <td>ENG-101</p>
                                </td>
                                <td> </td>
                                <td>English Comprehension</p>
                                </td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>37</td>
                                <td>4</td>
                                <td>ENG-201</td>
                                <td> ENG-101</td>
                                <td>Expository Writing</td>
                                <td>3 (3-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>38</td>
                                <td>4</td>
                                <td>IS-201</td>
                                <td></td>
                                <td>Islamic Studies</td>
                                <td>2 (2-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>39</td>
                                <td>4</td>
                                <td>PHY-201</td>
                                <td> </td>
                                <td>Applied Physics</td>
                                <td>3 (2-3)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>40</td>
                                <td>5</td>
                                <td>SSH-301</td>
                                <td> </td>
                                <td>Introduction to Management
                                </td>
                                <td>2 (2-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>41</td>
                                <td>7</td>
                                <td>SSH-401</td>
                                <td> </td>
                                <td>Entrepreneurship</td>
                                <td>2 (2-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>42</td>
                                <td>8</td>
                                <td>SSH-402</td>
                                <td></td>
                                <td>Professional Practices</td>
                                <td>2 (2-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>43</td>
                                <td>8</td>
                                <td>SSH-403</td>
                                <td></td>
                                <td>Civics and Community
                                    Engagement
                                </td>
                                <td>2 (2-0)</td>
                            </tr>
                            <tr class="plan-main-table-2">
                                <td>44</td>
                                <td>8</td>
                                <td>SSH-404</td>
                                <td></td>
                                <td>Ideology and Constitution of
                                    Pakistan</p>
                                </td>
                                <td>2 (2-0)</td>
                            </tr>
                        </table>
                    </div>





                </div>





                <div id="advisors-career" class="content ai-admis-req">
                    <div class="ai-content-top"></div>
                    <h1 class="title ai-content-head">Academic Advising for BSCS(AI) Degree
                        Program at
                        BIIT</h1><br />
                    <div class="acad-bottom">
                        <li><strong class="green-color">Barani Institute of Information
                                Technology (BIIT)</strong> places a strong emphasis on
                            providing effective academic advising to guide students enrolled in the Bachelor of Science
                            in
                            Computer Science program with a specialisation in <strong class="green-color">Artificial
                                Intelligence (BSCS AI)</strong>. Our
                            dedicated team of academic advisors is committed to helping students make informed decisions
                            about
                            their academic path and future career prospects in the exciting field of Computer Science.
                        </li>
                    </div>

                    <div class="acad-bottom-1">
                        <h3 class="mt-2 text-center green-color">Roles of Academic Advisors:</h3>
                        <ul>
                            <li><strong class="role-points">Academic Planning:</strong>
                                Advisors assist students in developing well-structured
                                course schedules that not only meet degree requirements but also focus on
                                Computer-related
                                coursework.</li>
                            <li><strong class="role-points-1">Goal Setting:</strong> Advisors work
                                closely with students to define academic and career
                                goals, aligning their course selections with their aspirations in the ever-evolving
                                field of
                                Computer Science.</li>
                            <li><strong class="role-points-1">Clarification:</strong> Course advisors
                                are available to provide answers to students'
                                questions, offering clarity on degree program requirements, the AI-focused curriculum,
                                and other
                                academic matters.</li>
                            <li><strong class="role-points-1">Progress Monitoring:</strong> Advisors
                                keep a watchful eye on students' progress and
                                intervene promptly if any challenges or issues related to studies emerge, ensuring that
                                students
                                are adequately prepared for careers.</li>
                            <li><strong class="role-points-1">Resource Recommendations:</strong> They
                                recommend additional resources, including
                                workshops, seminars, and study groups, to enrich students' understanding and expertise
                                in the
                                field of Computer Science.</li>
                            <li><strong class="role-points-1">Career Guidance:</strong> Advisors
                                offer valuable insights into potential career paths,
                                as well as internship opportunities and post-graduation prospects in related domains.
                            </li>
                        </ul>
                    </div>

                    <div class="job-career">
                        <h3 class="mt-2 text-center green-color">Job Fair and Career Opportunities:
                        </h3>
                        <div class="acad-bottom">
                            <li>As students near the culmination of the BSCS degree program,
                                BIIT hosts an <strong class="italic-font">Annual Job Fair</strong>, providing a
                                significant opportunity
                                for students to connect with employers and explore job prospects in their related field.
                            </li>
                        </div>

                        <div class="key-marg">
                            <h3 class="mt-2 text-center green-color">Key Aspects of the BSCS Job
                                Fair:
                            </h3>
                            <ul class="green-color">
                                <li class="key-points"><strong class="role-points-1">Industry
                                        Partners:</strong> BSCS collaborates with leading technology companies.
                                    These companies offer various positions tailored to computer scientists, such as
                                    software
                                    developers, system analysts, database administrators, and IT consultants.</li>
                                <li class="key-points"><strong class="role-points-1">Interview
                                        Preparation:</strong> BSCS provides specialised interview preparation
                                    sessions designed to equip students with computer science-specific skills required
                                    to excel
                                    in job interviews. This includes a focus on programming, algorithm design, and
                                    ethical
                                    considerations within the computer science field.</li>
                                <li class="key-points"><strong
                                        class="role-points-1">Networking:</strong> BSCS Job Fair
                                    serves as an ideal platform for students to
                                    network with computer science professionals, gain insights into the evolving job
                                    market, and
                                    establish valuable connections with experts in the field.</li>
                                <li class="key-points"><strong class="role-points-1">Job
                                        Placement:</strong> Many BSCS students secure job offers during the Job Fair,
                                    and our dedicated career services team continues to assist students with job
                                    placement even
                                    after graduation in Computer Science.</li>
                            </ul>
                        </div>
                    </div>
                </div>


                <div id="facilities" class="content ai-admis-req">
                    <div class="ai-content-top"></div>

                    <h1 class="title ai-admis-head-1">Facilities</h2>
                        <p class="mt-2 facilities-para">The Barani Institute of Information
                            Technology is a
                            cutting-edge instituition that boasts state-of-the-art computing resources and
                            infrastructure, making it
                            a hub for technological education and research. The building is equipped with modern lecture
                            theatres and multiple computer labs, creating a conducive environment for learning,
                            innovation, and
                            collaboration.</p>

                        <h3 class="mt-2 text-center green-color">Building Facilities:</h2>
                            <p class="mt-2 building-para">The institute's
                                building is designed to
                                facilitate a dynamic and interactive learning experience. It features spacious lecture
                                theatres
                                and classrooms, where students can engage in lectures, discussions, and presentations.
                                These
                                spaces are equipped with the latest audio-visual equipment and comfortable seating to
                                enhance
                                the learning process.</p>

                            <h3 class="mt-2 text-center green-color">Computer Labs:</h2>
                                <p class="mt-2 computer-para">The institute
                                    offers a total of eight
                                    labs, consisting of seven teaching labs and one research lab. These labs are
                                    equipped with
                                    Intel multi-core machines, ensuring students have access to powerful and up-to-date
                                    computing resources. Whether it's programming, software development, or data
                                    analysis, these
                                    labs provide the necessary tools for students to excel in their coursework.</p>

                                <h3 class="mt-2 text-center green-color">Network Connectivity:</h2>
                                    <p class="mt-2 network-para">All labs and
                                        facilities in the
                                        institute are interconnected through fast Ethernet hubs and switches. This
                                        network
                                        infrastructure allows for seamless communication and data sharing, creating an
                                        environment where students can collaborate on projects, access online resources,
                                        and
                                        conduct research efficiently.</p>

                </div>

                <div id="fyp-research" class="content ai-admis-req">
                    <div class="ai-content-top"></div>
                    <h1 class="text-center green-color fyp-font">FYP & Research</h1>
                    <p class="fyp-para">
                        At Barani Institute of Information Technology, the research program is designed to offer
                        students a
                        diverse range of
                        opportunities to engage in meaningful projects that contribute to the advancement of knowledge
                        and
                        address real-world
                        challenges.
                        The university's FYP includes two primary types of projects:
                    </p>

                    <ol>
                        <li class="fyp-points">
                            <span class="expense-point-style">•</span>
                            Research-Based Projects
                        </li>
                        <li class="fyp-points">
                            <span class="expense-point-style">•</span>
                            App-Based Projects
                        </li>
                    </ol>



                    <h3 class="green-color">Generative AI Projects</h3>
                    <p class="ai-content-para">Generative Artificial Intelligence (AI) projects are at
                        the forefront of innovation, exploring the
                        capabilities of machines to generate content autonomously. In this category, students delve into
                        advanced machine learning techniques to develop models capable of creating new content, such as
                        images,
                        text, or even multimedia. These projects often involve the exploration of Neural Networks and
                        Machine
                        Learning models.</p>
                    <p class="example-project ai-content-para">Example Project: Creating Art
                        through AI: Exploring Generative Adversarial
                        Networks for Image Generation.</p>

                    <h3 class="title green-color">Information-Based Projects</h3>
                    <p class="ai-content-para">Information-based research projects focus on the
                        organization, retrieval, and analysis of data to derive
                        meaningful insights. Students in this category work on projects that involve handling large
                        datasets,
                        designing efficient information retrieval systems, and developing algorithms for data analysis.
                        These
                        projects are interdisciplinary and may span areas such as natural language processing,
                        information
                        retrieval, and knowledge representation.</p>
                    <p class="example-project ai-content-para">Example Project: Semantic Search
                        Engine: Enhancing Information Retrieval Using
                        Natural Language Processing.</p>

                    <h3 class="title green-color">Data Science Projects</h3>
                    <p class="ai-content-para">Data Science projects emphasize the extraction of
                        valuable knowledge from data through a combination of
                        statistical analysis, machine learning, and domain expertise. Students working on data science
                        projects
                        may explore diverse applications, including predictive modeling, clustering, classification, and
                        anomaly
                        detection. These projects often involve collaboration with industry partners to address
                        real-world
                        challenges.</p>
                    <p class="example-project ai-content-para">Example Project: Predictive
                        Analytics for Healthcare: Developing a Model for
                        Early Disease Detection.</p>

                    <h3 class="title green-color">App-Based Projects</h3>
                    <p class="ai-content-para">BIIT's Final Year Projects! In this unique journey,
                        students explore hands-on experiences in web app
                        development, mobile app creation using Flutter, and the fascinating realm of IoT hardware-based
                        systems.
                    </p>

                    <h3 class="title green-color">Development-Based Projects</h3>
                    <ul class="development-list">
                        <li>
                            <span class="development-list-style">•</span>
                            Web App Development
                        </li>
                        <li>
                            <span class="development-list-style">•</span>
                            Mobile App Development with Flutter
                        </li>
                        <li>
                            <span class="development-list-style">•</span>
                            IoT Hardware-Based Systems
                        </li>
                    </ul>

                    <ul class="web-list">
                        <h3 class="title green-color">Web App Development</h3>
                        <p class="ai-content-para">In this track, students get involved in creating
                            dynamic and interactive web applications. They learn the
                            basics of HTML, CSS, and JavaScript and then advance to using frameworks like React or
                            Angular. The aim
                            is to empower students to build websites that respond to user needs and provide a seamless
                            online
                            experience.</p>

                        <h3 class="title green-color">Mobile App Development with Flutter</h3>
                        <p class="ai-content-para">Flutter is the superhero in mobile app development,
                            allowing students to design apps for both Android and
                            iOS platforms with one set of code. At BIIT, we guide students through Dart programming
                            language and
                            Flutter, enabling them to bring their creative app ideas to life.</p>

                        <h3 class="title green-color">IoT Hardware-Based Systems</h3>
                        <p class="ai-content-para">Ever wondered how devices communicate with each
                            other over the internet? That's the magic of IoT! In this
                            track, students explore the world of sensors, microcontrollers, and communication protocols.
                            They work
                            on projects that connect physical devices to the internet, creating smart systems for
                            everyday life.</p><br />

                        <h3 class="title green-color">BIIT's Special Approach: Bringing Theory to Life</h3>
                        <p class="ai-content-para">What sets BIIT apart is our focus on real-world
                            applications. Our FYPs are not just assignments; they are
                            opportunities to solve practical problems. We believe that learning should be practical and
                            immediately
                            applicable in the tech industry.</p><br />

                        <h3 class="title text-center green-color">Examples of Final Year Projects
                        </h3>
                        <ul class="expense-tracker-list">
                            <li class="expense-point">
                                <span class="expense-point-style">•</span>
                                <strong class="Project-font">Expense Tracker (Mobile App -
                                    Flutter):</strong>
                                Using Flutter, students create a mobile app for easy expense tracking. It's
                                user-friendly, works on both Android and iOS, and helps you keep your finances in check.
                            </li>
                            <li class="expense-point">
                                <span class="expense-point-style">•</span>
                                <strong class="Project-font">E-Learning Platform (Web App):</strong>
                                Bringing education to your fingertips! Students design a web-based e-learning platform
                                with video lectures, quizzes, and a discussion forum. It's a digital space for
                                collaborative learning.
                            </li>
                            <li class="expense-point">
                                <span class="expense-point-style">•</span>
                                <strong class="Project-font">Smart Agriculture Monitoring System
                                    (IoT):</strong>
                                Farming meets technology! Leveraging IoT hardware, students build a system that monitors
                                soil moisture, integrates weather data, and automates irrigation. It's precision farming
                                at its best.
                            </li>
                        </ul>
                        <br />

                        <p class="ai-content-para">At BIIT, we are all about turning ideas into real
                            solutions. Our Final Year Projects serve as your entry
                            point to the tech industry. Join us, explore app development and IoT, and let's make a
                            difference
                            together!</p>
                </div>
            </div>
        </div>




        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            function showLoader() {
                $('.preloader').fadeIn('slow');
            }

            // Function to hide the loader
            function hideLoader() {
                $('.preloader').fadeOut('slow');
            }

            $(document).ready(function () {
                showLoader();
                // Hide all content initially
                $(".content").hide();

                // Show initial description and accordion by default
                $("#degree-desc, #accordionArtificialIntelligence").show();
                hideLoader();

                // Activate the list item corresponding to #degree-desc by default
                $("ul li[data-target='degree-desc']").addClass('active').attr('aria-current', 'true').css({
                    'background-color': '#0C7347',
                    'color': 'white'
                });

                // Delay before smooth scroll to the degree-desc content on page load
                setTimeout(function () {
                    $('html, body').animate({
                        scrollTop: $("#degree-desc").offset().top -100
                    }, {
                        duration: 500,
                        easing: 'swing'
                    });
                }, 500); // 500 milliseconds delay

                $("ul li").click(function () {
                    var targetId = $(this).data("target");

                    // Remove 'active' class from all list items and reset styles
                    $("ul li").removeClass('active').attr('aria-current', 'false').css({
                        'background-color': 'transparent',
                        'color': 'black'
                    });

                    // Activate the clicked list item
                    $(this).addClass('active').attr('aria-current', 'true').css({
                        'background-color': '#0C7347',
                        'color': 'white'
                    });

                    // Hide all content and then show the selected content
                    $(".content").hide().attr('aria-current', 'false');
                    $("#" + targetId).show().attr('aria-current', 'true');

                    // Hide the degree description and accordion when clicking other list items
                    if (targetId !== 'degree-desc') {
                        $("#degree-desc, #accordionArtificialIntelligence").hide();
                    }

                    // Delay before smooth scrolling to the top of the content section
                    setTimeout(function () {
                        $('html, body').animate({
                            scrollTop: $("#" + targetId).offset().top -100
                        }, {
                            duration: 100,
                            easing: 'swing'
                        });
                    }, 500); // 500 milliseconds delay

                    return false;
                });
            });
        </script>




</html>