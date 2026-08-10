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
        <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png" />

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
        .news-item {
            margin-bottom: 20px;
            flex: 1 1 calc(33.33% - 20px);
            /* Three items per row */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .news-item .card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .card-img-top {
            width: auto;
            height: 800px !important;
            /* Fixed height for images */
            object-fit: cover;
            /* Ensure images cover the area */
        }


        .card-body {
            flex: 1;
            /* Allow the card body to fill the available space */
            display: flex;
            flex-direction: column;
        }

        .card-text.summary {
            flex: 1;
            /* Allow summary text to take up available space */
        }

        .card-text.details {
            display: none;
            /* Hide the details text initially */
        }

        .card-text.details.expanded {
            display: block;
            /* Show the details text when expanded */
        }

        .btn-style {
            display: inline-block;
            margin-top: 10px;
        }

        .btn-style:hover {
            text-decoration: none;
            /* Remove underline on hover */
            color: white;
            /* Change text color to white */
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .card-img-top {
                width: auto;
                height: auto !important;
                /* Fixed height for images */
                object-fit: cover;
                /* Ensure images cover the area */
            }

            .news-item {
                flex: 1 1 calc(50% - 20px);
                /* Two items per row on medium screens */
            }
        }

        @media (max-width: 768px) {
            .news-item {
                flex: 1 1 100%;
                /* One item per row on small screens */
            }
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            /* Center the last news item */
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
      <script>
       document.addEventListener("DOMContentLoaded", function() {
    // Function to get URL parameters
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }

    // Get the 'Article' parameter from the URL
    var articleNumber = getUrlParameter('Article');

    // If articleNumber is found and is a valid number
    if (articleNumber && !isNaN(articleNumber)) {
        var articleIndex = parseInt(articleNumber, 10);
        
        // Construct the ID for the corresponding div
        var targetDiv = document.getElementById('content-' + articleIndex);

        // If the target div exists, scroll to it
        if (targetDiv) {
            // Calculate the exact position to scroll to, considering any offset
            var offsetTop = targetDiv.getBoundingClientRect().top + window.pageYOffset - 100; // Adjust -100 as needed

            // Scroll to the exact position
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }
});

    </script>
</head>

<body>

    <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>

    

    <div class="breadcrumb-area bg-cover news-image">
        <div class="container">
            <div class="breadcrumb-inner text-center news-page-top">
                <h2 class="page-title">News</h2>
                <ul class="page-list">
                    <li><a href="index.php">Home</a></li>
                    <li>News</li>
                </ul>
            </div>
        </div>
    </div>

    <main class="news-main">
    <div class="container">
        <div class="latest-news">
            <h2>Latest News</h2>
        </div>


<div class="row mb-4">
    <div class="news-item col-md-12" id="content-8">
        <div class="card news-card-body news-page">
            <img src="assets\img\qecseminar.webp" class="card-img-top" alt="Faculty Development Seminar" />

            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>31<sup>st</sup> July, 2026</p>
                </div>

                <h5 class="card-title news-head5">
                    BIIT Faculty Participates in Faculty Development Seminar on Teaching Quality Enhancement
                </h5>

                <!-- Visible Summary -->
                <p class="card-text summary news-para">
                    The <strong>Directorate of Quality Enhancement (DQE)</strong>, Pir Mehr Ali Shah Arid Agriculture University Rawalpindi (PMAS-AAUR), organized a Faculty Development Seminar titled <strong>"Using Teacher Evaluation and Student Feedback to Improve Teaching Quality in Higher Education"</strong> at the <strong>Seminar Room, University Institute of Business & Management Sciences (UIBB)</strong> on <strong>31<sup>st</sup> July, 2026</strong>. The seminar focused on strengthening teaching quality through teacher evaluation, student feedback, and continuous quality improvement in higher education institutions. <strong>A delegation from Barani Institute of Information Technology (BIIT)</strong> actively participated in the seminar, reflecting the institute's commitment to academic excellence, faculty development, and quality assurance practices.
                </p>

                <!-- Hidden Content -->
                <p class="card-text details news-para">
                    The seminar provided an excellent opportunity for faculty members and academic administrators to discuss the effective use of teacher evaluations and student feedback in enhancing classroom instruction, curriculum delivery, and learning outcomes. The session emphasized that constructive feedback should serve as a tool for continuous professional development rather than merely fulfilling institutional requirements.
                </p>

                <p class="card-text details news-para">
                    Participants also explored modern quality assurance practices, evidence-based teaching methodologies, and institutional strategies for fostering a culture of continuous improvement. The speakers highlighted the importance of reflective teaching, outcome-based education, and regular academic assessment in maintaining high educational standards.
                </p>

                <p class="card-text details news-para">
                    <strong>BIIT was represented by:</strong><br><br>

                    <strong>Dr. Munir</strong> – Deputy Director Academics / HoD Computer Science (BIIT)<br>
                    <strong>Dr. Zeeshan</strong> – Assistant Director, Quality Enhancement Cell (QEC), BIIT<br>
                    <strong>Mr. Zahid</strong> – Assistant Director Academics<br>
                    <strong>Ms. Nadia</strong> – Assistant Director Administration (BIIT)<br>
                    <strong>Mr. Afzasiab</strong> – Member, NSEAC Team (BIIT)
                </p>

                <p class="card-text details news-para">
                    The seminar was delivered by <strong>Mr.Salman Hassan Khan</strong>, Director, Quality Enhancement Cell, Air University, while the guest speaker, <strong>Dr. Javed (ARID)</strong>, shared valuable insights on implementing effective teacher evaluation systems, utilizing student feedback for academic improvement, and promoting best practices in quality assurance across higher education institutions.
                </p>

                <p class="card-text details news-para">
                    The session concluded with an engaging discussion on strengthening institutional quality enhancement mechanisms and encouraging faculty members to adopt innovative teaching approaches that support student success. BIIT's participation in this seminar reflects its ongoing dedication to faculty development, educational excellence, and the continuous enhancement of teaching and learning practices.
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="8">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="news-item col-md-12" id="content-7">
        <div class="card news-card-body news-page">
            <img src="assets\img\AI1.webp" class="card-img-top" alt="Artificial Intelligence for Everyone Training" />
            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>24<sup>th</sup> July, 2026</p>
                </div>

                <h5 class="card-title news-head5">
                    PMAS-AAUR Concludes "Artificial Intelligence for Everyone" Faculty Development Training Programme
                </h5>

                <p class="card-text summary news-para">
                    Pir Mehr Ali Shah Arid Agriculture University Rawalpindi (PMAS-AAUR), through its University Institute of Information Technology (UIIT), successfully concluded a two-week Faculty Development Training Programme titled <strong>"Artificial Intelligence for Everyone"</strong>, held from <strong>13<sup>th</sup> to 24<sup>th</sup> July, 2026</strong>. The programme was designed to enhance the digital competencies of faculty members and familiarize them with modern Artificial Intelligence tools for teaching, research, and academic productivity. A total of 45 faculty members from various academic departments participated in the training. <strong>Dr. Irum from Barani Institute of Information Technology (BIIT) was among the participants and successfully attended the programme, reflecting BIIT's commitment to advancing faculty expertise in emerging technologies.</strong>
                </p>

                <p class="card-text details news-para">
                    The closing ceremony was graced by <strong>Prof. Dr. Qamar-uz-Zaman</strong>, Vice Chancellor of PMAS-AAUR, as the Chief Guest. Addressing the participants, he emphasized that Artificial Intelligence has become an integral part of the modern digital landscape and is transforming education, research, industry, and public services worldwide. He highlighted the importance of equipping faculty and students with AI knowledge to remain competitive in an increasingly technology-driven world.

                    <br><br>

                    <strong>Prof. Dr. Yaser Hafeez</strong>, Director UIIT, thanked the Vice Chancellor, trainers, and participants for making the programme a success. He noted that the training demonstrated how AI tools could be effectively integrated into higher education while maintaining academic integrity. He further reaffirmed UIIT's commitment to organizing similar capacity-building initiatives to strengthen digital skills and promote the responsible use of emerging technologies across the university.

                    <br><br>

                    The programme concluded with the distribution of shields and certificates among the trainers and participants. <strong>Dr. Irum's participation highlighted BIIT's continued dedication to faculty development and the adoption of innovative technologies that enhance teaching, research, and academic excellence.</strong>
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="7">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
        
   
<div class="row mb-4">
    <div class="news-item col-md-12" id="content-6">
        <div class="card news-card-body news-page">
            <img src="assets/img/COMSTECH.webp" class="card-img-top" alt="COMSTECH Forum 2026" />
            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>22<sup>nd</sup> July, 2026</p>
                </div>

                <h5 class="card-title news-head5">
                    Federal Minister Azam Nazeer Tarar Calls for Strengthening Education, Scientific Research and Innovation at COMSTECH Forum
                </h5>

                <p class="card-text summary news-para">
                    The Inter-Islamic Forum for the Advancement of Education, Scientific Research, and Innovation was held at the OIC-COMSTECH Secretariat, Islamabad, bringing together policymakers, parliamentarians, diplomats, university leaders, scientists, and scholars from across the Muslim world. The forum focused on strengthening collaboration in higher education, scientific research, innovation, and technology among OIC member states. Senator H.E. Azam Nazeer Tarar, Federal Minister for Human Rights, Government of Pakistan, attended the forum as the Chief Guest. <strong>Dr. Mohsin represented Barani Institute of Information Technology (BIIT) at the forum, participating in discussions on advancing academic excellence, research collaboration, and innovation within the Muslim world.</strong>
                </p>

                <p class="card-text details news-para">
                    During the forum, Prof. Dr. Muhammad Iqbal Choudhary, Coordinator General OIC-COMSTECH, highlighted the organization's initiatives in scholarships, fellowships, research collaborations, faculty and student exchange programs, and the COMSTECH Consortium of Excellence, which promotes academic mobility and scientific cooperation among leading universities across the Muslim world.

                    Addressing the participants, Senator Azam Nazeer Tarar emphasized that investment in education, scientific research, and human capital is essential for sustainable development and future prosperity. He appreciated COMSTECH's contributions in providing educational opportunities, supporting scholars from OIC member states, and strengthening academic partnerships. Distinguished delegates from Pakistan, Kenya, Malaysia, and other OIC countries also shared their perspectives on advancing innovation ecosystems, research excellence, and international collaboration.

                    <strong>Dr. Mohsin's participation reflected BIIT's commitment to engaging with international academic forums and fostering collaborations that promote quality education, scientific research, and technological innovation.</strong> The forum concluded with a renewed commitment to strengthening partnerships in education, science, technology, and innovation for the sustainable development of the Muslim world.
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="6">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="news-item col-md-12" id="content-5">
        <div class="card news-card-body news-page">
            <img src="assets\img\UAAR Visit (1).webp" class="card-img-top" alt="UAAR Affiliation Visit" />
            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>16<sup>th</sup> July, 2026</p>
                </div>

                <h5 class="card-title news-head5">UAAR Affiliation Visit</h5>

                <p class="card-text summary news-para">
                   Barani Institute of Information Technology (BIIT) has established itself as a leading institution in Pakistan for computing, business, and allied health sciences education. As one of the pioneers of the four-year BS Computer Science (BSCS) program, the institute continues to provide quality education through its diverse academic offerings, including BS Computer Science (General Computing, Software Engineering & Artificial Intelligence), BBA (Hons.), BS Accounting & Finance, BS Biotechnology, BS Biochemistry, BS Microbiology, and BS Medical Laboratory Technology (MLT). With a strong focus on innovation, practical learning, and industry relevance, BIIT prepares students to meet the challenges of the modern professional world.
                </p>

                <p class="card-text details news-para">
                   BIIT hosted a distinguished delegation from Pir Mehr Ali Shah Arid Agriculture University, Rawalpindi (PMAS-AAUR) at its Westridge Campus to review the newly launched programs under the Department of Allied Health Sciences and Department of Management Sciences. The delegation included Dr. Yasir Hafeez, Dr. Aamir Saleem, Dr. Shehbaz Ahmed Khan, Dr. Rehmatullah Qureshi, Dr. Javaid Asad, Mr. Aqeel Sultan, and Mr. Amjad. During the visit, the delegation reviewed academic facilities, laboratories, infrastructure, and departmental arrangements to ensure the successful implementation of these programs.

                    The visit provided an opportunity for meaningful academic discussions regarding quality assurance, curriculum alignment, and future development of the newly introduced programs. BIIT remains committed to strengthening collaboration with PMAS-AAUR and maintaining high academic standards through continuous improvement, industry engagement, and innovative teaching practices to prepare skilled and competent graduates in emerging fields.
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="5">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>


        <div class="row mb-4">
        <div class="news-item col-md-12" id="content-4">
        <div class="card news-card-body news-page">
            <img src="assets\img\advisoryfif.webp" class="card-img-top" alt="img"/>
            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>15<sup>th</sup> July, 2026</p>
                </div>

                <h5 class="card-title news-head5">Active Industrial Advisory Board</h5>

                <p class="card-text summary news-para">
                 The distinguished industry delegation included <strong>Mr. Syed Ahmed (CEO, DPL)</strong>, <strong>Mr. Daniyal Jamil (CEO, Moftak Solutions)</strong>, <strong>Mr. Abu Bakar (CEO, Galixo AI)</strong>, <strong>Mr. Muhammad Farrukh Mehmood (CEO, 11 Values)</strong>, <strong>Mr. Osama Ali (CEO, Innovativity)</strong>, <strong>Mr. Muhammad Awais (CEO, Empeers Den)</strong>, and <strong>Mr. Raheel Ahmed Siddiqui (CEO, 319 Solutions)</strong>. They were welcomed by the academic leadership, including Dr. Jamil Sawar (Director), Dr. Munir (Deputy Director Academics), Mr. Taha Sawar (Deputy Director Administration), Dr. Saeed (Assistant Director Discipline), Mr. Nauman (Industrial Linkages), Mr. Zahid (Assistant Director Academics), Mr. Shahid Jamil (Assistant Director Projects), Mr. Ali bin Tariq (Secretary BoS), Dr. Sadaf (Head of AI), and Dr. Irum (Head of Software Engineering).
                </p>

                <p class="card-text details news-para">
                    The visit provided an excellent platform for meaningful discussions on curriculum enhancement, emerging technologies, student skill development, and stronger industry-academia collaboration. Industry experts shared valuable insights on AI-driven software development, modern programming practices, internship models, and the skills expected from future graduates. The participants also discussed innovative approaches to integrating real-world projects, industry mentorship, and practical learning experiences into academic programs, ensuring that BIIT graduates remain competitive and well-prepared for the evolving technology landscape.

The session concluded with a shared commitment to strengthening collaboration between academia and industry. The recommendations and feedback provided by the visiting professionals will play a significant role in shaping future curriculum improvements, enhancing internship opportunities, and preparing students with the technical, professional, and entrepreneurial skills required to excel in the digital era.
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="4">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <div class="row mb-4">
    <div class="news-item col-md-12" id="content-7">
        <div class="card news-card-body news-page">
            <img src="assets\img\MBOT1.webp" class="card-img-top" alt="BIIT Team Wins MBOT Competition" />
            <div class="card-body day-area">
                <div class="date-style news-para">
                    <p>July, 2026</p>
                </div>

                <h5 class="card-title news-head5">
                    BIIT Team Secures 1st Position in National MBOT Competition
                </h5>

                <p class="card-text summary news-para">
                    Barani Institute of Information Technology (BIIT) proudly celebrates the remarkable achievement of its students, who secured <strong>1st Position</strong> in the prestigious <strong>MBOT Competition</strong> held at the <strong>Pak-Austria Institute of Applied Sciences & Technology (PAF-IAST)</strong>. Competing against talented teams from leading universities across Pakistan, the BIIT team demonstrated exceptional technical expertise, innovation, and teamwork to emerge as the national champions.
                </p>

                <p class="card-text details news-para">
                    The competition tested participants in robot design, precise motion control, real-time obstacle navigation, speed optimization, and technical documentation. The winning robot was designed, programmed, and assembled entirely by the team, reflecting countless hours of hardware integration, software development, testing, and performance optimization. Through determination, creativity, and resilience, the students successfully overcame technical challenges and delivered an outstanding performance.

                    BIIT congratulates the winning team on this exceptional accomplishment and appreciates the guidance of the faculty mentors whose support contributed to this success. This achievement reflects BIIT's commitment to fostering innovation, practical learning, and excellence in robotics and emerging technologies while inspiring students to pursue future challenges with confidence.
                </p>

                <div class="d-flex justify-content-end">
                    <a class="right-arrow-text fw-600 read-more news-anchor" id="7">
                        Read More <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>  

    

        
        <div class="row mb-4">
            <div class="news-item col-md-12" id="content-1">
                <div class="card news-card-body news-page">
                    <img src="assets/img/14aug.jpg" class="card-img-top" alt="img"/>
                    <div class="card-body day-area">
                        <div class="date-style news-para">
                            <p>14<sup>th</sup> August, 2024</p>
                        </div>
                        <h5 class="card-title news-head5">Independence Day Celebration</h5>
                            <h5 class="card-title days-head5">By: Maria Raja</h5>
                        <p class="card-text summary news-para">
                        "Freedom is the oxygen of the soul, and independence is its heartbeat." This profound truth has echoed through the ages.
                        Freedom is the open window through which the sunlight of the human spirit and dignity pours in. It serves as a reminder that true freedom cannot be bestowed; it must be achieved and constantly protected through vigilance.
                        </p>
                       
                        <p class="card-text details news-para">
                        Independence Day isn't just another date on the calendar; it's a celebration of the enduring human spirit that strives for freedom. It's a day to honour the many sacrifices made by our forefathers, whose bravery paved the way for a liberated future.
                        </p>
                        <p class="card-text details news-para">
                        The Barani Institute of Information Technology (BIIT) transformed this momentous occasion into a living tapestry of patriotism and reflection. It wasn't merely a celebration; it was a profound experience that resonated deeply with every student in attendance. The event was meticulously curated to honour our nation's heroes, inspire future leaders, and foster a deep-rooted sense of unity.
                        </p>
                        <p class="card-text details news-para">
                        The day began with the recitation of the Holy Quran, setting a tone of faith and unity. Following this, a student performed a soul-stirring rendition of the patriotic song "Labbaik Ya Pakistan." This powerful performance reminded everyone of the sacrifices made by those who fought for Pakistan's independence, evoking a deep sense of patriotism within the audience.
                        </p>
                        <p class="card-text details news-para">
                        A student representative then delivered a warm welcome to the guest of honour, Dr. Jamil Sawar, the Director of BIIT and a distinguished individual who has made significant contributions in his field. In his inspiring speech, Dr. Sawar emphasized the significance of Independence Day and the importance of education. He encouraged students to strive for excellence and to become future leaders of Pakistan.
                        </p>
                        <p class="card-text details news-para">
                        The event at BIIT was not just a celebration; it was a profound experience that left a lasting impact on every student. The speeches and activities were designed to honour the sacrifices made for our freedom and to instill a deeper understanding of what it means to be part of this great nation. Students left the event with a renewed sense of pride and responsibility, realising that they are the future torchbearers of Pakistan. The celebration enhanced their connection to the country's history and culture, making them more aware of their role in shaping the nation's future.
                        </p>
                        <p class="card-text details news-para">
                        The event also fostered a sense of unity among the students. As they participated in various activities and sang the national anthem together, they realized the strength that comes from standing united. This realization will likely have a lasting impact, encouraging them to work together for the betterment of Pakistan. The spirit of the day, filled with patriotism and hope, will undoubtedly continue to inspire them in their academic and personal lives, reminding them of the values and ideals upon which their nation was built.
                        </p>
                        <p class="card-text details news-para">
                        The grand finale was the flag-raising ceremony. As the Pakistani flag was hoisted, the campus erupted in pride and joy. Everyone stood tall, singing the national anthem with hearts full of patriotism, making the moment as memorable as it was moving.
                        </p>
                        <p class="card-text details news-para">
                        As the day drew to a close, there was a moment of reflection on what freedom really means. Freedom is not just the absence of oppression; it is the ability to live with dignity, to express oneself without fear, and to pursue dreams without limitations. It is the collective will of a nation to stand united, regardless of the challenges that come its way. Independence is not merely a day on the calendar—it is a continuous journey towards a future where every citizen can thrive.
                        </p>
                        <p class="card-text details news-para">
                        In the context of Pakistan, freedom also represents the sacrifices made by countless individuals who fought for a homeland where they could practice their faith and live according to their values. Their struggle reminds us that freedom is precious and must be safeguarded by each generation. Today, as we celebrate, we must also pledge to uphold the principles of justice, equality, and peace for which our forefathers strived.
                        </p>
                        <p class="card-text details news-para">
                        True freedom also involves the responsibility to protect the rights of others. It is not merely the absence of chains but the presence of opportunities that allow all individuals to reach their full potential. For a nation, freedom means fostering an environment where everyone has the right to education, healthcare, and a fair chance to contribute to society. This sense of collective responsibility strengthens the fabric of our nation, ensuring that freedom is not just an individual privilege but a shared reality.
                        </p>
                        <p class="card-text details news-para">
                        Finally, freedom is deeply personal, resonating with the very essence of who we are. It is the ability to choose our own paths, to express our identities, and to live in accordance with our beliefs. As we wave the flag and sing the national anthem, we are reminded that true freedom is a gift that must be nurtured, defended, and celebrated every day. It is the essence of our identity as a nation and as individuals, shaping our destiny and guiding our future.
                        </p>
                        <p class="card-text details news-para">
                        BIIT's efforts in organizing such a comprehensive and impactful Independence Day celebration were commendable. The event went beyond mere festivities; it was a platform to instill a deep sense of patriotism and responsibility among the students. By carefully selecting activities that honoured the sacrifices made for freedom and fostered a deeper understanding of national identity, BIIT played a crucial role in shaping future generations of Pakistan. The event was a testament to the institute's commitment to nurturing not only academic excellence but also a strong sense of national pride and unity among its students.
                        </p>
                        <p class="card-text details news-para">
                        The day served as a powerful reminder that Independence Day is more than just a public holiday; it's an occasion to reflect on our nation's journey, celebrate its achievements, and recommit to the ideals of freedom, justice, and equality. The spirit of the day, as embodied by the enthusiastic participation of the students, will undoubtedly continue to inspire and guide them as they navigate their personal and professional lives.
                        </p>
                        <div class="d-flex justify-content-end">
                            <a class="right-arrow-text fw-600 read-more news-anchor" id="1">
                                Read More <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
        

         <!-- News Item 3 -->
         <div class="row mb-4">
            <div class="news-item col-md-12" id="content-2">
                <div class="card news-card-body news-page">
                    <img src="assets/img/about/N2.jpeg" class="card-img-top" alt="img" />
                    <div class="card-body day-area">
                        <div class="date-style news-para">
                            <p>23<sup>rd</sup> March, 2024</p>
                        </div>
                        <h5 class="card-title news-head5">Pakistan Day Celebration</h5>
                        <p class="card-text summary news-para">
                            Pakistan Day is a significant occasion for nations worldwide, marking the commemoration of freedom achieved through unwavering determination and sacrifice. On the 14th of August, Barani Institute of Information Technology (BIIT) embraced this spirit of liberation with an inspiring celebration, showing patriotism and unity.
                        </p>
                        <p class="card-text details news-para">
                            <!-- Full text content here -->
                            Pakistan Day is a significant occasion for nations worldwide, marking the commemoration of freedom achieved through unwavering determination and sacrifice. On the 14th of August, Barani Institute of Information Technology (BIIT) embraced this spirit of liberation with an inspiring celebration, showing patriotism and unity.
                            Early in the morning, everyone at BIIT gathered for a flag-raising ceremony. The Pakistani flag, with its green and white colours, went up. This showed how proud we are of our country. The ceremony was a time to honour those who worked hard for Pakistan's freedom.
                            After the flag went up, we had a cake cutting event in the main area. The cake was decorated with our flag and other symbols representing Pakistan. It was a way for all of us—teachers and students—to come together and celebrate our country's independence.
                            One of the best parts was when we all sang the national anthem together. It felt powerful to hear everyone's voices united. The anthem reminds us of the struggles our country went through to become free.
                            Pakistan Day is important because it helps us remember our past and think about our future. BIIT wants to teach its students about being proud of Pakistan and working together for a better tomorrow.
                            By celebrating Pakistan Day, BIIT shows that it's not just about studying but also about making good citizens who love their country. Together, we can make Pakistan even stronger and better.
                        </p>
                        <div class="d-flex justify-content-end">
                            <a class="right-arrow-text fw-600 read-more news-anchor" id="2">
                                Read More <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>  
                </div>
            </div>
        </div>

       

        <!-- News Item 1 -->
        <div class="row mb-4" >
            <div class="news-item col-md-12" id="content-3">
                <div class="card news-card-body news-page">
                    <img src="assets/img/about/N1.jpeg" class="card-img-top" alt="img"/>
                    <div class="card-body day-area">
                        <div class="date-style news-para">
                            <p>4<sup>th</sup> Dec, 2023</p>
                        </div>
                        <h5 class="card-title news-head5">Palestine Day</h5>
                        <p class="card-text summary news-para">
                        BIIT (Barani Institute of Information Technology) decided to have a special day called "Palestine Day" on Monday, December 4th, 2023. They did this to show their support for the people of Palestine, who are facing a lot of difficulties.
                        The director of BIIT, Dr. Jamil Sawar, also spoke. He said that BIIT will always support Palestine and its people. He wants them to have freedom and rights.
                        <p class="card-text details news-para">
                            <!-- Full text content here -->
                            During the day, a famous poet named Dr. Munawar Hashmi wrote a special poem about Palestine. Everyone listened to it and felt moved by the words.
                 
                         The day ended with a special gathering where people read Urdu poetry. It was a way to show that everyone at BIIT supports Palestine and wants to help.
                 
                         BIIT's decision to have Palestine Day shows that they care about fairness and people's rights. They want to stand with Palestinians and help them through their hard times.
                     
                         This action from BIIT is a sign of hope. It shows that anyone can help support the Palestinian cause and make a difference.
                   
                      </p>
                        <div class="d-flex justify-content-end">
                            <a class="right-arrow-text fw-600 read-more news-anchor" id="3">
                                Read More <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- News Item 2 -->
       

       

        <div class="row mb-4">
            <div class="news-item col-md-12" id="content-4">
                <div class="card news-card-body news-page">
                    <img src="assets/img/about/DLD31.jpg" class="card-img-top" alt="img"/>
                    <div class="card-body day-area">
                        <div class="date-style news-para">
                            <p>10<sup>th</sup> Jan, 2023</p>
                        </div>
                        <h5 class="card-title news-head5">DLD Projects Exhibition</h5>
                        <p class="card-text summary news-para">
                            Barani Institute of Information Technology (BIIT) recently held an extraordinary event that displayed the innovation and creativity of its students in the field of Digital Logic Design (DLD). The DLD Projects Exhibition and Competition featured the semester final DLD projects of the students, offering a platform for these aspiring engineers to demonstrate their skills and knowledge in this vital subject.
                        </p>
                        <p class="card-text details news-para">
                            <!-- Full text content here -->
                            The event was a testament to the commitment and dedication of both students and faculty at BIIT, and it underlined the importance of fostering innovation and practical learning experiences in the field of computer engineering and digital logic design.
                            The DLD Projects Exhibition and Competition was a culmination of the hard work and dedication of BIIT's 2nd and 3rd-semester students. These young minds had spent months designing and implementing digital logic circuits, and their projects covered a wide array of applications, from digital alarm systems to traffic light controllers, binary calculators, and more.
                            The exhibition provided a unique opportunity for the students to present their projects to an audience, showcasing their ingenuity and problem-solving skills. The projects on display were not just theoretical exercises but practical solutions that had the potential to make a real-world impact.
                            Assistant Director of BIIT, Mr. Taha, played a pivotal role in encouraging the students throughout the event. His presence was not only symbolic but also inspirational as he showed unwavering support for the students and their endeavours. Mr. Taha and other faculty members visited each project, engaged in thoughtful discussions with the students, and provided invaluable insights and feedback.
                            Their presence was a source of motivation for the students, who felt their efforts were being recognized and appreciated. Such encouragement goes a long way in boosting the confidence and morale of budding engineers.
                            As a highlight of the event, prizes were awarded to the best three projects. These prizes were a token of appreciation for the outstanding efforts put forth by the students.
                            The event also underscored the significance of teachers and mentors in moulding the prospects of these students. Their direction, motivation, and steadfast backing played a crucial role in ensuring the success of this occasion.
                            At BIIT, the journey of innovation never ends, and events like the DLD Projects Exhibition and Competition are just a glimpse of the brilliant future that lies ahead. The institute remains committed to providing the best possible education and opportunities for its students, ensuring they are well-prepared to tackle the challenges of the ever-evolving tech landscape.
                        </p>
                        <div class="d-flex justify-content-end">
                            <a class="right-arrow-text fw-600 read-more news-anchor" id="4">
                                Read More <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
      
   
</main>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
       <script>
    function hideLoader() {
        $('.preloader').fadeOut('fast');
    }
 
    function scrollToContent(articleNumber) {
        var contentId = '#content-' + articleNumber;
        var $content = $(contentId);

        // Check if the content element exists
        if ($content.length) {
            // Adjust scrollTop to account for overshooting (e.g., subtracting 50 pixels)
            var scrollOffset = $content.offset().top - 100; // Adjust the 50px as needed

            $('html, body').animate({
                scrollTop: scrollOffset
            }, 500); // Adjust duration for smooth scroll
        } else {
            console.error("Content section " + contentId + " not found.");
        }
    }

    $(document).ready(function() {
        setTimeout(hideLoader, 200);

        // Get the Article parameter from the URL
        var urlParams = new URLSearchParams(window.location.search);
        var articleParam = urlParams.get('Article');  // Correct the typo here

        // If the Article parameter is present, scroll to the respective content section
        if (articleParam) {
            scrollToContent(articleParam);
        }

        $('.read-more').click(function(e) {
            e.preventDefault();

            var $this = $(this);
            var $details = $this.closest('.news-item').find('.details');

            // Slide up all other details sections
            $('.news-item').not($this.closest('.news-item')).find('.details').removeClass('expanded').slideUp({
                duration: 300,
                complete: function() {
                    $(this).css('max-height', 'auto'); // Reset max-height after sliding up
                }
            });
            $('.news-item').not($this.closest('.news-item')).find('.read-more').text('Read More');

            // Toggle the clicked details section
            if ($details.hasClass('expanded')) {
                $details.removeClass('expanded').slideUp({
                    duration: 300,
                    complete: function() {
                        $(this).css('max-height', 'auto'); // Reset max-height after sliding up
                    }
                });
                $this.html('Read More <i class="fa fa-arrow-right ms-2"></i>');
            } else {
                $details.addClass('expanded').slideDown({
                    duration: 300,
                    complete: function() {
                        $(this).css('max-height', 'auto'); // Set a large value to ensure full expansion
                    }
                });
                $this.html('Read Less <i class="fa fa-arrow-left ms-2"></i>');
            }
        });
    });
</script>



</body>

</html>