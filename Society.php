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


    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
ul.custom-list {
    list-style: none;
    /* Remove default list style */
    padding: 0;
    /* Remove default padding */
    margin: 0;
    /* Remove default margin */
}

ul.custom-list li {
    display: flex;
    align-items: center;
    justify-content: center;
    /* Center content both vertically and horizontally */
    height: 78px; /* Adjust height to your preference */
    margin-bottom: 10px; /* Space between list items */
    padding-left: 25px; /* Space for custom marker */
}





        h2 {
            color: #0C7347;
            text-align: center;
            margin-top: -20px;
            font-size: 2rem;
            /* Default font size for larger screens */
        }

        @media (max-width: 1200px) {
            h2 {
                font-size: 1.75rem;
                /* Slightly smaller for medium screens */

            }

            h4 {
                font-size: 2rem;

            }
        }

        @media (max-width: 992px) {
            h2 {
                font-size: 2.0rem;
                /* Smaller for tablets and smaller screens */
            }

            h4 {
                font-size: 2rem;

            }
        }

        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
                /* Even smaller for mobile devices */
            }

            h4 {
                font-size: 20px !important;
            }
        }

        @media (max-width: 576px) {
            h2 {
                font-size: 1.25rem;
                /* Smallest font size for very small screens */
            }

            h4 {
                font-size: 20px !important;

            }
        }

        .img-container {
            display: flex;
            justify-content: center;
            /* Center images horizontally */
            align-items: center;
            /* Center images vertically if container has height */
            gap: 1rem;
            /* Space between images */
            flex-wrap: wrap;
            /* Ensure images wrap on smaller screens */
            width: 100%;
            /* Ensure container takes full width */
        }

        .img-container img {
            max-height: 300px;
            /* Set maximum height */
            height: auto;
            /* Maintain aspect ratio */
            width: 100%;
            /* Maintain aspect ratio */
            border-radius: 8px;
            /* Optional: Add rounded corners */
        }

        @media (max-width: 768px) {
            .img-container {
                flex-direction: column;
                /* Stack images vertically on small screens */
                gap: 0.5rem;
                /* Adjust gap for small screens */
            }

            .img-container img {
                max-height: 200px;
                /* Adjust maximum height for small screens */
            }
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

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ccc;
            margin: 0 auto;
            text-align: center;
        }

        thead {
            background-color: #0C7347;
            color: white;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        /* Responsive table */
        .table-container {
            overflow-x: auto;
        }

        @media (max-width: 600px) {

            th,
            td {
                padding: 5px !important;
                /* Adjust padding for smaller screens */
                font-size: 14px !important;
                /* Adjust font size for smaller screens */
            }
        }

        .tree ul {
            padding-top: 20px;
            position: relative;
            list-style-type: none;
            /* Remove default list styling */
            padding-left: 0;
            /* Remove default left padding for nested lists */
            font-size: 18px;
            /* Increase font size */
        }

        .tree li {
            display: inline-block;
            /* Display list items inline */
            text-align: center;
            position: relative;
            padding: 20px 5px 0 5px;
            transition: all 0.5s;
        }

        .tree li::before,
        .tree li::after {
            content: '';
            position: absolute;
            top: 0;
            right: 50%;
            border-top: 2px solid #ccc;
            width: 50%;
            height: 20px;
        }

        .tree li::after {
            right: auto;
            left: 50%;
            border-left: 2px solid #ccc;
        }

        .tree li:only-child::after,
        .tree li:only-child::before {
            display: none;
        }

        .tree li:only-child {
            padding-top: 0;
        }

        .tree li:first-child::before,
        .tree li:last-child::after {
            border: 0 none;
        }

        .tree li:last-child::before {
            border-right: 2px solid #ccc;
            border-radius: 0 5px 0 0;
        }

        .tree li:first-child::after {
            border-radius: 5px 0 0 0;
        }

        .tree ul ul::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            border-left: 2px solid #ccc;
            width: 0;
            height: 20px;
        }

        .tree li a {
            border: 2px solid #ccc;
            padding: 10px 20px;
            /* Adjust padding for links */
            text-decoration: none;
            color: #666;
            font-family: arial, verdana, tahoma;
            font-size: 14px;
            /* Increase font size */
            display: inline-block;
            border-radius: 5px;
            transition: all 0.5s;
        }

        .tree li a:hover,
        .tree li a:hover+ul li a {
            background: #0C7347;
            color: white !important;
            border: 2px solid #94a0b4;
        }

        .tree li a:hover+ul li::after,
        .tree li a:hover+ul li::before,
        .tree li a:hover+ul::before,
        .tree li a:hover+ul ul::before {
            border-color: #94a0b4;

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

        .info-table li.active {
            background-color: #009879;
            /* Change background color */
            color: white;
            /* Change text color */
            border: none;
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


            /* .navbar-collapse {
        display: none; 
        position: absolute;
        top: 60px; 
        left: 0;
        right: 0;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        z-index: 1000;
        width: auto; 
    }

    
    .navbar-collapse.show {
        display: block;
    } */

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

        .custom-list {
            cursor: pointer;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            /* Gap between items */
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .custom-list-item {
            text-align: center;
            background-color: #f8f9fa;
            /* Light background color */
            border: 1px solid #dee2e6;
            /* Border around items */
            border-radius: 8px;
            /* Rounded corners */
            padding: 1rem;
            /* Padding inside items */
            color: #343a40;
            /* Text color */
            font-size: 16px;
            font-weight: 550;
            flex: 1 1 calc(25% - 1rem);
            /* Flex basis with gap adjustment */
            box-sizing: border-box;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        .custom-list-item:hover {
            background-color: #e2e6ea;
            /* Darker background on hover */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* Shadow on hover */
        }

        .breadcrumb-area {
            background-image: url('./assets/img/society.png');
            background-size: cover;
            /* Make sure the image covers the entire area */
            background-position: center;
            /* Center the image */
            background-repeat: no-repeat;
            /* Prevent image repetition */
            margin-top: 90px;
            width: 100%;
            /* Make sure it takes up the full width */
            min-height: 300px;
            /* Set a minimum height */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .breadcrumb-area {
                min-height: 200px;
                /* Adjust height for tablets and smaller screens */
            }
        }

        @media (max-width: 480px) {
            .breadcrumb-area {
                min-height: 150px;
                /* Adjust height for mobile screens */
                margin-top: 60px;
                /* Adjust margin for smaller screens */
            }
        }

        ul.custom-bullets {
            list-style-type: disc;
            /* Ensure bullets are displayed */
            padding-left: 20px;
            /* Add some padding for bullets */
        }

        ul.custom-bullets li {
            margin-bottom: 10px;
            /* Space between list items */
        }

        ul.custom-list li.active {
            background-color: #0C7347;
            color: white;
            border: 1px solid white;
        }

        @media (max-width: 768px) {
            .image-container {
                position: relative;
                width: 100%;
                /* Make the container responsive */
                padding-bottom: 70%;
                /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
                overflow: hidden;
                /* Hide any overflow */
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


    <div class="col-lg-12 mt-2">
        <div class="image-container society-main">
            <img src="assets/img/society.png">
        </div>
    </div>






    <div class="section best-deal biit-society">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading society-head">
                        <h2>BIIT Societies</h2>
                    </div>
                </div>
            </div>


            
            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12">
                        <ul class="custom-list">
                        <!-- List items with custom styling -->
                        <li class="custom-list-item" data-target="adventure">Adventure Society</li>
                        <li class="custom-list-item" data-target="ai">Artificial Intelligence Society</li>
                        <li class="custom-list-item" data-target="culture">Cultural Society</li>
                        <li class="custom-list-item" data-target="cyber">Cyber Security Society</li>
                        <!-- Add additional items with the same class -->
                        <li class="custom-list-item" data-target="gaming">E-Gaming Society</li>
                        <li class="custom-list-item" data-target="dld">Electronics & DLD Society</li>
                        <li class="custom-list-item" data-target="enviroment">Environmental Society</li>
                        <!-- <li class="custom-list-item" data-target="fyp">Entrepreneurship Society</li> -->
                        <li class="custom-list-item" data-target="math">Mathematical Society</li>
                        <li class="custom-list-item" data-target="movie">Movie Society</li>
                        <li class="custom-list-item" data-target="program">Programming Society</li>
                        <li class="custom-list-item" data-target="religion">Religious Society</li>
                        <li class="custom-list-item" data-target="software">Software Engineering Society</li>
                        <li class="custom-list-item" data-target="sports">Sports Society</li>
                        <li class="custom-list-item" data-target="fyp">Startup Society</li>
                        <li class="custom-list-item" data-target="tutor">Tutoring Society</li>
                        <li class="custom-list-item" data-target="web">Web Society</li>
                        <li class="custom-list-item" data-target="debate">Debating & Content Writing Society</li>
                        </ul>
                    </div>
                </div>
            </div>
            


            <div class="container">
                <div id="intro-content" class="container hidden">
                    <div id="intro" class="content col-lg-12">

                        <h2 class="green-color">Introduction</h2>
                        <p>
                            At Barani Institute of Information Technology (BIIT), we are dedicated to fostering a vibrant and engaging campus life through our diverse array of student societies, each offering a unique platform for exploration and growth. Our societies cater to a wide range of interests, from technology and innovation to culture and community service, providing students with the chance to delve into their passions, acquire new skills, and forge lasting friendships. By participating in our societies, students can immerse themselves in hands-on experiences, collaborate with peers on exciting projects, and contribute meaningfully to both the campus and the wider community. Whether you're driven by a love for technology, a desire to celebrate cultural diversity, or a commitment to making a positive impact through service, our societies are designed to offer enriching opportunities and a sense of belonging. Join us and become a part of a thriving community where you can explore, engage, and excel in an inclusive and dynamic environment.
                        </p>
                    </div>
                </div>


                <div id="adventure-content" class="container-flui hidden">
                    <div id="adventure" class="content">
                        <div class="adventure-head">
                            <h2>Adventure Society</h2>
                            <div class="container society-page">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="img-container">
                                            <div class="img-item adventure-image">
                                                <img src="assets/img/Adventure.jpg" alt="Gaming Image 1" class="responsive-img">
                                            </div>
                                            <div class="img-item adventure-image2">
                                                <img src="assets/img//Adventure2.jpg" alt="Gaming Image 2" class="responsive-img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="title adventure-head4">About Us</h4>
                            <p class="justify-text">
                                Welcome to the Adventure Society, your gateway to exhilarating outdoor experiences and unforgettable journeys. At our core, we are a passionate community of students and faculty dedicated to exploring the natural world, challenging our limits, and fostering a spirit of camaraderie and adventure.

                            </p>

                            <h4 class="title adventure-head4">Our Mission</h4>
                            <p>
                                The Adventure Society aims to inspire and empower individuals through outdoor activities that promote physical fitness, environmental stewardship, and personal growth. We believe that adventure is not just about the destination but the journey itself, and we strive to create opportunities for meaningful connections and lasting memories.
                            </p>

                            <h4 class="title adventure-head4">What We Do</h4>
                            <p><strong class="text-success">• Hiking and Trekking:</strong> From day hikes to multi-day treks, we explore diverse trails and breathtaking landscapes, offering something for everyone, from beginners to seasoned hikers</p>
                            <p><strong class="text-success">• Organise Day Trips:</strong> Experience the thrill of discovering remote locations, while learning essential outdoor skills and survival techniques</p>
                            <p><strong class="text-success">• Organize BBQ dinner:</strong> We host a BBQ dinner, filled with delicious food, great company, and unforgettable memories under the stars</p>

                            <h4 class="title adventure-head4">Events</h4>
                            <p><strong class="text-success">• One day trip to Pipeline track and Ayubia Moto Tunnel:</strong> In spring semester 2024, our university organized an unforgettable trip to the scenic mountains of the Nathia Gali and pipeline track. A group of three hundred plus enthusiastic students embarked on this adventure, accompanied by faculty members who ensured a blend of learning and fun. The itinerary included hiking through lush scenic trail, a visit to a historical Ayubia moto tunnel, and renowned Saint Mathews Church which is wood framed church and bordered by lush green meadows . The day was filled with moments of awe, laughter, and learning, fostering camaraderie among students and a deeper appreciation for our natural and historical heritage. This trip was not just an adventure but also a journey through time, leaving us with cherished memories and a renewed spirit. This trip not only provided a refreshing break from academic rigors but also strengthened our appreciation for nature and built lasting bonds among participants. The memories created and the lessons learned will undoubtedly be cherished for years to come.</p>

                            <p><strong class="text-success">• One day hiking to trail 5 Margalla Hills:</strong> In spring 2024, our university organized an exhilarating one-day hiking trip to Trail 5 in the Margalla Hills, offering students a refreshing escape into nature. The group set off early, energized by the crisp morning air and the promise of adventure. As we ascended the trail, the stunning landscapes unfolded before us, revealing lush greenery and sweeping views of Islamabad. Along the way, we encountered diverse wildlife and paused to appreciate the serene beauty of our surroundings. Knowledgeable guides shared fascinating insights about the local flora and fauna, enriching our understanding of the ecosystem. The summit rewarded us with a panoramic vista that made the challenging hike worthwhile. This day of exploration and camaraderie not only rejuvenated our spirits but also fostered a deeper appreciation for the natural world, leaving us eagerly anticipating our next adventure.</p>

                            <p><strong class="text-success">• One day trip to soon valley:</strong> In Fall 2023, our university organized an unforgettable one-day trip to Soon Valley, providing students with a perfect blend of adventure and cultural immersion. Departing early in the morning, we journeyed through picturesque landscapes to reach the Soon Valley, renowned for its lush greenery and tranquil lakes. Our first stop was Uchhali Lake, where we marveled at the area's natural beauty and reflected on the day's adventures. Along the way, our knowledgeable guides shared intriguing stories about the region's history and ecology, enriching our experience. The day concluded with a visit to the ancient Kabeki Lake,where students enjoyed boat rides and soaked in the breathtaking scenery. This trip not only provided a welcome break from our studies but also fostered a deeper appreciation for Pakistan's rich natural and cultural heritage.</p>



                        </div>
                    </div>
                </div>

                <div id="ai-content" class="container-flui hidden">
                    <div id="ai" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Artificial Intelligence Society</h2>
                            <img class="d-block mx-auto" src="assets/img/ai.jpg" />
                            <h4 class="title adventure-head4">About Us</h4>
                            <p>
                                Today, we stand at the precipice of an extraordinary era—an age defined by rapid advancements in technology, particularly in the realm of artificial intelligence. We are not merely witnesses to this evolution; we are active participants in shaping a future empowered by these innovative tools.

                            </p>
                            <p>
                                AI has transformed industries, revolutionized the way we communicate, and enhanced our capacity to address some of the world’s most pressing challenges. From healthcare to education, from agriculture to environmental sustainability, the applications of AI are limitless. However, with great power comes great responsibility. It is up to us, the mentors of society, to ensure that we harness the potential of AI for the benefit of everyone.
                            </p>
                            <p>
                                As we delve into the nuances of AI, it is crucial to equip our students with both the understanding and the skills necessary to navigate this complex landscape. AI society is committed to creating an inclusive learning environment where students can explore the latest technologies and techniques in AI, with a focus on ethical considerations and responsible innovation. Following brief history shows how AI society is working to enhance skills of its students.
                            </p>
                            <p>
                                AI Society was founded in January 2022 whose chairperson was Dr. Sadaf Gull. Its mentors include Dr. Jamil Sawar, Dr. Hassan Nazir Chaudhary and Mr. Adnan Karamat, whose splendid skills made this society a success within BIIT and in a very short span of time this society progressed very well.
                            </p>
                            <p>
                                First event organized by AI society was a Seminar on <strong class="green-color"> General Intelligence (AGI) </strong>in which the speaker, Dr. Sadaf Gull, made its participants familiar with the importance and use of AI in our daily lifeFirst event organized by AI society was a Seminar on Artificial General Intelligence (AGI) in which the speaker, Dr. Sadaf Gull, made its participants familiar with the importance and use of AI in our daily life.
                            </p>
                            <p>
                                The field of AI is ever evolving, and staying informed about the latest trends and technologies is essential. To cop up that challenging nature of this field AI society arranged a workshop for its students to push them towards the boundaries of what’s possible. This workshop gave them a hands-on experience on machine learning algorithms using python language.
                            </p>
                            <p>

                                Education is the cornerstone of progress and considering this a month-long workshop used to be arranged in every semester which covers the foundational theories of Machine Learning (ML), Deep Learning (DL), Natural Language Processing (NLP) and Image Processing (IP), while also emphasizes hands-on experience. The workshop was arranged under supervision of Dr. Hassan Nazir Chaudhary.
                            </p>

                            <p>
                                We encourage critical thinking and creativity, urging students to understand how AI works. Another effort made in this regard was a seminar on Quantum Computers and Programming (QCP), their limitations and future.
                            </p>

                            <p>
                                To urge our students to cultivate a mindset of continuous learning, AI society arranged another workshop on Generative AI so that students get familiar with the most hyped idea of Chatbots. They got hands-on training to design their own chatbots with different techniques of AI.
                            </p>
                            <p>
                                We aim to develop not just skilled practitioners of technology, but thoughtful leaders who will navigate the ethical challenges ahead. To make the knowledge much stronger of our society members another crucial step was a seminar on Transformers in which the speaker, Mr. Adnan Karamat made everyone familiar with the basics of the transformers’ architecture, their uses and applications.
                            </p>
                            <p>
                                We believe that diverse perspectives lead to richer solutions, and we always encourage our students to work together. It is through this confluence of ideas that we send our society members in different inter university competitions.
                                In concluding, our goal is not merely to teach our bright and eager students how to build smarter algorithms or more efficient systems, but to instil in them a sense of purpose and responsibility.
                                Together, we are not just shaping the future of our students; we are shaping the future of AI. So AI society is embarking on this exciting journey with determination, passion, and a commitment to make a difference.

                            </p>
                        </div>
                    </div>
                </div>

                <div id="culture-content" class="container-flui hidden">
                    <div id="culture" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Cultural & Festival Society</h2>
                            <img class="d-block mx-auto" src="assets/img/Csociety.jpg" />
                            <h4 class="title adventure-head4">About Us</h4>
                            <p>
                                The Cultural and Festival Society of BIIT is the heartbeat of our campus, bringing together students, faculty, and staff through vibrant events and celebrations. This society is dedicated to showcasing the rich cultural diversity of our students and fostering a sense of community and inclusivity.
                            </p>

                            <h4 class="title festival-head4">Annual Gala</h4>
                            <p>
                                One of the most anticipated events organised by the Cultural and Festival Society is the annual Gala. This event is a highlight of the academic year, where students come together to set up various stalls, each showcasing their creativity and entrepreneurial spirit. From food stalls offering delectable treats to handmade crafts and games, the Gala is a bustling marketplace filled with excitement and energy. Students enthusiastically participate, competing for the best stall awards and sharing their talents with the BIIT community.
                            </p>

                            <h4 class="title festival-head4">Cultural Day</h4>
                            <p>
                                Another flagship event of the society is the Cultural Day, a celebration of the diverse cultural heritage of Pakistan. Students from the four provinces—Punjab, Sindh, Khyber Pakhtunkhwa, and Balochistan—come together to display their unique traditions and customs. The event is a colourful spectacle where students dress in traditional attire representing their respective regions. The day is filled with vibrant performances, including traditional dances, skits, and tableaux, which highlight the rich cultural tapestry of our nation.
                            </p>

                            <p>
                                Special stalls are set up, featuring the culinary and artisanal specialties of each province. These stalls offer a delightful journey through Pakistan's diverse flavours and crafts. The enthusiasm and energy of the students are palpable, as they passionately present their culture and heritage.
                            </p>

                            <p>
                                Faculty members and the director of BIIT actively participate in these events, visiting each stall, appreciating the students' efforts, and offering words of encouragement. Their presence adds to the festive atmosphere and motivates students to continue engaging in such enriching activities.
                            </p>

                            <p>
                                The Cultural and Festival Society of BIIT is not just about organising events; it is about creating memories, building friendships, and celebrating the unique diversity that makes our campus special. Through these events, students learn to appreciate different cultures, work together as a team, and showcase their talents, making the BIIT experience truly unforgettable.
                            </p>

                        </div>
                    </div>
                </div>

                <div id="cyber-content" class="container-flui hidden">
                    <div id="cyber" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Information & Cyber Security Society</h2>
                            <img class="d-block mx-auto" src="assets/img/Cyber.png" />
                            <h4 class="title cyber-head4">About Us</h4>
                            <p>
                                The Information & Cyber Security Society at BIIT is a group for students interested in exploring the various aspects of cyber security. Students can participate in learning about attacks, building home labs, capturing the flags of ethical hacking challenges or just talking about ethical hacking.
                            </p>
                            <h4 class="title festival-head4">Why Join</h4>
                            <p>
                                The society is a great opportunity, not only to meet people who are passionate about cybersecurity, but also to learn more about the cyber-attacks they face in this modern world.
                                We organize all sorts of events to suit our members.
                                You will be able to take part in challenges, workshops and seminars by guest speakers.
                                If you have any suggestions, or would like to be part of the events, please feel free to get in touch via our WhatsApp group named “BIIT Info & Cyber Sec Society” after joining.
                            </p>
                            <h4 class="title festival-head4">Forums and Workshops</h4>
                            <p><strong class="text-success">• Guest speaker talks:</strong> Attend talks by cybersecurity experts, ethical hackers, or professionals from the industry to give talks and presentations on latest trends, threats and best practices in cybersecurity. A seminar titled “Training and Practicing Cybersecurity made available” by <strong class="green-color">Dr. Muhammad Mudassar Yamin (a BIIT alumni).</strong></p>
                            <p><strong class="text-success">• Capture the Flag competitions:</strong> Take part in CTF challenges where members can practice their hacking and defensive skills. In all the workshops.</p>
                            <p><strong class="text-success">• Workshops and training:</strong> Get hands-on experience through workshops on topics like penetration testing, digital forensics, threat analysis or secure coding, providing opportunities for members to learn new skills and explore a range of tools. A workshop titled<strong class="green-color">“A Workshop on Ethical Hacking Basics”</strong> by Shahid Abid. A workshop titled <strong class="green-color">“A Workshop on Firewall Router Design using pfsense”</strong> by Shahid Abid.</p>
                            <p><strong class="text-success">• Cybersecurity conferences:</strong> Attend cybersecurity conferences or meetups to keep up-to-date with latest industry developments.</p>
                            <p><strong class="text-success">• Red team vs blue team exercises:</strong> Take part in simulated cyber-attack scenarios where Red team tries to breach security while Blue team defends against the attacks.</p>
                            <p><strong class="text-success">• Movie nights: </strong> Attend movie screenings related to cybersecurity.</p>
                            <p><strong class="text-success">• Ethical hacking competitions: </strong> Take part in ethical hacking competitions where members can practice their hacking and defensive skills. In all the workshops. Students participated in an event organized by Cyber Security Department, FAST University.</p>
                        </div>
                    </div>
                </div>

                <div id="debate-content" class="container-flui hidden">
                    <div id="debate" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Debating & Content Writing Society</h2>
                            <img class="d-block mx-auto" src="assets/img/debating.jpg" />

                            <h4 class="title text-center text-success mb-3 h3 content-head4">Mission Statement</h4>
                            <p>
                                Debating and Content Writing Society aims to Develop Critical Thinking, create authentic and quality content, improve confidence and clarity in public speaking skills in the students of BIIT to help them grow as efficient leaders in IT and computer science.
                            </p>

                            <h4 class="title text-center text-success mb-3 h3 content-head4">Functions and Responsibilities</h4>
                            <p>

                                BIIT Debating and Content Writing Society performs a variety of functions and responsibilities as following:
                            <ul class="custom-bullets">
                                <li>
                                    <p><strong class="green-color">• Organizes Regular Debates:</strong> Holds debates on various topics about academic, national and international events/days and cultures.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Workshops and Training:</strong> Conducts workshops on debate techniques, public speaking, and argumentation.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Participates in Competitions:</strong> Represents the society in inter-University and national debating competitions.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Invites Guest Speakers:</strong> Invites Host experienced debaters and public speakers for lectures.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Improve Writing Skills:</strong> Enhances the writing abilities of members across different genres.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Encourage Creative Expression:</strong> Fosters creativity and originality in content creation.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Promote Effective Communication:</strong> Develops clear and impactful written communication skills and assists the other societies in the writing, communication and hosting.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Increase Literary Knowledge:</strong> Expands understanding of various writing styles and formats.</p>
                                </li>
                                <li>
                                    <p><strong class="green-color">• Prepare for Professional Writing:</strong> Equips members with skills for careers in writing, journalism, and related fields.</p>
                                </li>
                            </ul>

                            </p>
                        </div>
                    </div>
                </div>

                <div id="gaming-content" class="container-flui hidden">
                    <div id="gaming" class="content">
                        <div class="about-us">
                            <h2 class="gaming-head2">E-Gaming Society</h2>
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="img-container my-4">
                                            <div class="img-item game-image">
                                                <img src="assets/img/Gaming1.jpg" alt="Gaming Image 1" class="responsive-img">
                                            </div>
                                            <div class="img-item game-image">
                                                <img src="assets/img/Gaming2.jpg" alt="Gaming Image 2" class="responsive-img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="justify-text">In the Fall -2023, the BIIT E-Gaming Society Organized 3 major gaming events:</p>

                            <p class="text-justify"><strong class="text-success">1. Tekken 7:</strong> It was a 3v3 competition, 30 students participated in the event, The Members of the society provided gadgets to the students, the tournament was held in LT 11 for 3 days. Week 6 was decided for the tournament on Tuesday, Wednesday, and Thursday. The timing was 5:00 PM to 7:30 PM.</p>
                            <p class="text-justify"><strong class="text-success">2. PUBG:</strong> It was a 4v4 competition, 24 students participated in the event, The Members of the society provided gadgets to the students, the tournament was held in Lab 1 & Lab 2 for 2 days. Week 6 was decided for the tournament on Wednesday and Thursday. The timing was 5:00 PM to 7:30 PM.</p>




                            <p class="text-justify"><strong class="text-success">Prize Distribution:</strong> Prizes were distributed among the Winners and Runner-Ups
                                Tekken 7 Winner and Runner-Ups, Pubg Winner and Runner-Ups, FreeFire Winner.
                            </p>


                        </div>
                    </div>
                </div>

                <div id="dld-content" class="container-flui hidden">
                    <div id="dld" class="content">

                        <div class="about-us">
                            <h2 class="society-page-head">Electronics & DLD Society</h2>
                            <img src="assets/img/about/DLD31.jpg" />
                            <h4 class="title text-center text-success my-4 dld-head4"><strong>Our Mission</strong></h4>
                            <p class="text-justify">
                                The mission of the BIIT Electronics & DLD Society is to foster a community of learners and innovators passionate about digital logic design and related technologies and to provide a platform for students and professionals to enhance their knowledge and skills in digital logic design through workshops, seminars, and hands-on projects. Also to encourage and support innovative projects and research in digital logic design and its applications, promoting creativity and problem-solving among members.
                            </p>

                            <h4 class="title text-center text-success my-4 head4-font"><strong>Our Vision</strong></h4>
                            <p class="text-justify">
                                Our vision is to become a leading and transformative force in the field of digital logic design, shaping the future of technology and innovation. Establish the DLD Society as a premier centre of excellence for digital logic design education and research, recognized globally for its contributions to the field.
                            </p>

                            <h4 class="title text-center text-success my-4 head4-font"><strong>Events</strong></h4>
                            <table class="events-main-table">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date & Day</th>
                                        <th>Location</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>DLD Project Exhibition-Fall 2023 </td>
                                        <td>10<sup>th</sup> January, 2024 (Wednesday)</td>
                                        <td>BIIT Round Stairs</td>
                                    </tr>
                                    <tr>
                                        <td>DLD Project Exhibition- Spring 2024 </td>
                                        <td>14<sup>th</sup> June, 2024 (Friday)</td>
                                        <td>BIIT Round Stairs</td>
                                    </tr>
                                </tbody>
                            </table>

                            <h4 class="title text-center text-success my-4 head4-font"><strong> Events Overview </strong></h4>
                            <p class="text-justify">The DLD Project Exhibition is an annual showcase organised by the BIIT Electronics & DLD Society, dedicated to presenting innovative projects in the field of Digital Logic Design (DLD). This event brings together students, faculty, and technology enthusiasts to celebrate and explore the advancements in digital electronics and logic design. </p>


                            <h4 class="title text-center text-success my-4 head4-font"><strong> Purpose of the Event </strong></h4>
                            <p class="text-justify">The DLD Project Exhibition is an annual showcase organised by the BIIT Electronics & DLD Society, dedicated to presenting innovative projects in the field of Digital Logic Design (DLD). This event brings together students, faculty, and technology enthusiasts to celebrate and explore the advancements in digital electronics and logic design. </p>

                            <p><strong class="text-success">Knowledge Sharing:</strong> To facilitate the exchange of ideas and knowledge among students, faculty, and industry professionals, promoting collaboration and learning within the field. </p>
                            <p><strong class="text-success">Encouragement and Recognition:</strong> To recognize and reward outstanding projects and contributions in digital logic design, encouraging students to pursue excellence in their work.</p>
                            <p><strong class="text-success">Educational Outreach:</strong> To educate attendees about the latest trends, technologies, and applications in digital logic design through project demonstrations, presentations, and interactive sessions.</p>

                            <h4 class="title text-center text-success my-4 head4-font"><strong> Membership </strong></h4>
                            <p><strong class="text-success">How to Join:</strong>BIIT Electronics & DLD Society sets up Information Desk at BIIT Main Gate on Commencement Of Semester i.e(Spring / Fall). The Membership Forms are available there.</p>


                            <h4 class="title text-center text-success my-4 head4-font"><strong> Benefits</strong></h4>
                            <p class="text-justify">Joining the DLD (Digital Logic Design) Society offers numerous benefits for students, and enthusiasts interested in digital logic design and related fields. Here are some key benefits:</p>
                            <p><strong class="text-success">Educational Enhancement:</strong> Workshops and Seminars: Access to exclusive workshops and seminars conducted by experts in the field, providing practical knowledge and advanced concepts in digital logic design.
                                Guest Lectures: Opportunities to attend guest lectures from industry leaders and academicians, offering insights into the latest trends and technologies.</p>

                            <p><strong class="text-success">Hands-on Experience:</strong> Project Development: Participate in hands-on projects and competitions that allow members to apply theoretical knowledge to real-world problems.
                                Lab Access: Gain access to well-equipped labs and resources to work on personal and group projects.
                            </p>

                            <p><strong class="text-success">Career Advancement:</strong> Resume Building: Enhance your resume with memberships, project experiences, and participation in society events, making you a more attractive candidate to potential employers.
                                Career Guidance: Receive mentorship and career advice from experienced members and industry professionals.
                            </p>

                            <p><strong class="text-success">Recognition and Awards: </strong> Competitions: Participate in various competitions and hackathons organised by the society, with opportunities to win awards and recognition for your work. Certificates: Earn certificates for participating in events, workshops, and completing projects, which can be valuable additions to your academic and professional portfolio.
                            </p>

                            <p><strong class="text-success">Resource Access:</strong>Learning Materials: Access to a repository of learning materials, including books, research papers, and online courses focused on digital logic design. Software Tools: Use specialised software tools and applications provided by the society for project development and learning purposes.
                            </p>

                            <p><strong class="text-success">Community Engagement:</strong> Events and Exhibitions: Participate in annual events like the DLD Project Exhibition, where members can showcase their projects and innovations to a wider audience.
                            </p>

                            <p><strong class="text-success">Leadership Opportunities:</strong> Society Roles: Take on leadership roles within the society, such as organising events, leading project teams, or managing workshops, which can help develop managerial and organisational skills.
                            </p>

                            <p><strong class="text-success">Contribution to the Field:</strong> Research and Innovation: Contribute to research and innovation in digital logic design by collaborating on cutting-edge projects and sharing your findings with the community.
                                Impact: Play a role in advancing the field of digital logic design and influencing future technologies and applications.

                            </p>

                        </div>
                    </div>
                </div>

                <div id="enviroment-content" class="container-flui hidden">
                    <div id="enviroment" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">Environmental & Social Services Society</h2>
                            <div class="container society-page">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="img-container enviromental">
                                            <div class="img-item enviromental-image">
                                                <img src="assets/img/Environmental1.jpg" alt="Gaming Image 1" class="responsive-img">
                                            </div>
                                            <div class="img-item services-image">
                                                <img src="assets/img/Environmental2.jpg" alt="Gaming Image 2" class="responsive-img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="title text-center text-success my-4 head4-font" ><strong> About Us</strong></h4>

                            <p class="justify-text">At BIIT, we are committed to fostering a healthy environment and supporting our community through a variety of impactful events and activities. Our Environmental and Social Services Society is dedicated to promoting awareness, education, and positive action in these crucial areas. We believe that by coming together, we can create a thriving society that benefits everyone.</p>
                            <h4 class="title text-center text-success my-4 head4-font" ><strong>Events and Initiatives</strong></h4>
                            <p class="text-justify"><strong class="text-success">Training Programs with 1122 Rescue Team:</strong> Our students receive hands-on training from the 1122 Rescue team, equipping them with essential skills in emergency response and first aid. This training not only enhances their personal safety but also prepares them to assist others in critical situations.</p>
                            <p class="text-justify"><strong class="text-success">Awareness Campaigns:</strong> The society organises awareness campaigns on important international days, such as:</p>
                            <p class="text-justify"><strong class="text-success">1. World Cancer Day:</strong> Educating the community about cancer prevention, detection, and treatment options.</p>
                            <p class="text-justify"><strong class="text-success">2. World Earth Day:</strong> Promoting environmental conservation, sustainable practices, and the importance of protecting our planet.</p>
                            <p class="text-justify"><strong class="text-success">3. Water Preservation Day: </strong> Highlighting the critical need for water conservation and responsible usage.</p>
                            <p class="text-justify"><strong class="text-success">4. Anti-Drug Day: </strong> Raising awareness about the dangers of drug abuse and promoting healthy, drug-free lifestyles.</p>


                            <p class="text-justify"><strong class="text-success">Serving Society:</strong> As part of our commitment to social responsibility, the society distributes lunch boxes and iftar boxes daily to students and the general public throughout the year. This initiative aims to provide nutritious meals and support those in need within our community.
                                Through these activities, the Environmental and Social Services Society at BIIT strives to make a positive impact on both the environment and society. We encourage all students to participate and contribute to these meaningful endeavors, as together we can build a better future for all.
                            </p>
                        </div>
                    </div>
                </div>

                <div id="fyp-content" class="container-flui hidden">
                    <div id="fyp" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">StartUp</h2>
                            <img class="d-block mx-auto" src="assets/img/FYP.jpg" />
                            <h4 class="title text-center text-success my-4 head4-font"><strong>Introduction</strong></h4>
                            <p>
BIIT Startup Society is a community where students, innovators, and aspiring entrepreneurs come together to share ideas, learn new skills, and turn their creative ideas into real businesses. At BIIT, we believe that students have great potential to create innovative solutions, but they need guidance, resources, and a supportive environment to succeed. This is why we created the BIIT Startup Society. Our mission is to encourage entrepreneurship, support innovative projects, and help students develop the skills they need to start their own businesses. We provide mentorship, workshops, networking opportunities, and access to resources that can help turn ideas into successful startups. Whether you have a small idea or a big vision, the BIIT Startup Society is here to guide you, connect you with like-minded people, and inspire you to take your first step into the world of entrepreneurship.
                            </p>
                            <h4 class="title text-center text-success my-4 head4-font"><strong>What We Will Do</strong></h4>
                           <p>At the BIIT Startup Society, our goal is to empower students to explore, learn, and succeed in the world of entrepreneurship. We will provide guidance, resources, and opportunities to help turn innovative ideas into real businesses. Here’s how we will achieve this:
</p>
                            <ul class="custom-bullets">
                                <li class="black-color"><strong class="green-color">Seminars and Workshops: </strong>We will organize seminars on startups, success stories, and financial models. These sessions will introduce students to the fundamentals of starting and running a business, share lessons from successful entrepreneurs, and provide practical knowledge about managing finances. The aim is to inspire students, expand their understanding of entrepreneurship, and equip them with the skills they need to succeed.</li>
                                <li class="black-color"><strong class="green-color">Startup Competitions:</strong> Competitions will be held where students and teams can pitch their innovative ideas. Winners will receive funding, mentorship, and access to resources to help bring their ideas to life. These events encourage creativity, problem-solving, and healthy competition, while also providing real opportunities for students to launch their startups.
</li>
                                <li class="black-color"><strong class="green-color">Incubation Center:
 </strong> We will establish an incubation center that provides students with a dedicated space, tools, and guidance to develop their business ideas. The center will serve as a hub for collaboration, innovation, and practical learning, allowing students to work on real projects and gain hands-on entrepreneurial experience.
</li>
                                <li class="black-color"><strong class="green-color">Networking and Talk Sessions:

 </strong>We will create groups and host interactive sessions where students, faculty, and experienced entrepreneurs can connect. These sessions will encourage knowledge sharing, mentorship, and collaboration, helping students build professional relationships and learn directly from those who have successfully navigated the startup world.
</li>
                            </ul>
                            <p>Through these activities, the BIIT Startup Society will create a nurturing ecosystem where students can gain knowledge, access resources, and develop the confidence to turn their ideas into successful ventures.
</p>
                            <h4 class="title text-center text-success my-4 head4-font"><strong>Join Us in Building the Future
</strong></h4>
                            
                            

                            <p>The BIIT Startup Society is more than just a community; it’s a place where ideas grow, innovation thrives, and students are empowered to become the next generation of entrepreneurs. We invite all students to join us, participate in our activities, and turn their ideas into reality.
Together, let’s inspire, innovate, and create a brighter future!
</p>
<div class="main-card-wrapper">
     <div class="card-box">
    <div class="img-wrapper">
      <img src="assets/img/faculty/MrNauman.jpg" alt="">
    </div>
    <h4>Mr. Nauman</h4>
    <p class="role">Chair Person</p>
  </div>
  <div class="card-box">
    <div class="img-wrapper">
      <img src="assets/img/faculty/TahaSb.jpeg" alt="">
    </div>
    <h4>Mr.Taha</h4>
    <p class="role">Mentors</p>
  </div>

 

  <div class="card-box">
    <div class="img-wrapper">
      <img src="assets/img/faculty/raheem.jpg" alt="">
    </div>
    <h4>Mr. Raheem</h4>
    <p class="role">Mentors</p>
  </div>

  <div class="card-box">
    <div class="img-wrapper">
      <img src="assets/img/faculty/ali hussain.jpg" alt="">
    </div>
    <h4>Ali Hussain</h4>
    <p class="role">Mentors</p>
  </div>
</div>

<style>
    .role{
        text-align: center;
    }
.main-card-wrapper {
  display: flex;
  justify-content: center;
  gap: 25px;
  flex-wrap: wrap;
  margin: 40px 0;
}

.card-box {
  background: #fff;
  width: 260px;
  text-align: center;
  /* padding: 18px; */
  border-radius: 12px;
  border: 1px solid #ddd;
  transition: .3s ease;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.08);
}

.card-box:hover {
  transform: translateY(-5px);
  box-shadow: 0px 10px 20px rgba(0,0,0,0.12);
}

.img-wrapper {
  width:  100%;
  height:270px ;
  /* margin: auto; */
  border-radius: 12px 12px 0 0;
  overflow: hidden;
  /* border: 3px solid #12754dff; */
}

.card-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.card-box h4 {
  font-size: 18px;
  margin-top: 12px;
  margin-bottom: 5px;
  font-weight: 700;
  color: #222;
}

.card-box .role {
  font-size: 14px;
  color: #666;
  margin: 0;
}

@media(max-width: 768px) {
  .card-box {
    width: 90%;
  }
}
</style>

                        </div>
                    </div>
                </div>



                <div id="math-content" class="container-flui hidden">
                    <div id="math" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">Mathematical Society</h2>
                            <img class="d-block mx-auto" src="assets/img/Math.jpg" />
                            <h4 class="title text-center text-success my-4 head4-font"><strong>Introduction</strong></h4>
                            <p>
                                The BIIT Mathematical Society is an active group at the Barani Institute of Information Technology (BIIT), a respected institution offering programs in Computer Science, Artificial Intelligence, and Software Engineering. The society was created in 2022, inspired by the vision of BIIT's Director, Professor Dr. Muhammad Jamil Sawar, to connect Mathematics with Computer Science. It was established under the guidance of Dr. Muhammad Zeeshan Muzaffar. The society's main goal is to help students understand and appreciate mathematics, especially how it is important in fields like computer science, AI, and software engineering. The BIIT Mathematical Society works to show students how math is used in real-life technology, giving them chances to solve real problems and learn by doing. Every semester, the society organizes events like workshops on Mathematics with Python, seminars, and Mathematical Riddles competitions. These activities help students explore advanced math topics and see how they apply to the tech industry.
                            </p>

                            <h4 class="title text-center text-success my-4 head4-font"><strong>Objectives</strong></h4>
                            <p>
                                Here are the main objectives of the BIIT Mathematical Society:
                            <p>• To help students deeply understand and appreciate mathematics, showing how important it is in computer science, artificial intelligence, and software engineering.</p>
                            <p>• To bridge the gap between theoretical mathematics and practical applications by providing students with hands-on learning experiences, problem-solving opportunities, and exposure to real-world scenarios.</p>
                            <p>• To build students' critical thinking and problem-solving skills by involving them in activities like Mathematical Riddles competitions and real-world challenges, preparing them for successful careers in the IT industry.</p>



                            </p>
                            <h4 class="title text-center text-success my-4 head4-font"><strong>Membership of the Society</strong></h4>
                            <p>
                                Membership is open during the first two weeks of the Spring and Fall semesters for anyone interested in learning how math can improve their understanding of computer science. Students can join by filling out this form:<strong><a class="green-color" href="https://docs.google.com/forms/d/e/1FAIpQLScqb8NMdoij2tqiYMlj8Ajb4rrAcT1GeTB_aEmBsezwMTGhWA/viewform" target="_blank"> https://forms.gle/wYJvymU3NmT5xCa5A.</a></strong>
                            </p>

                        </div>
                    </div>
                </div>


                <div id="movie-content" class="container-flui hidden">
                    <div id="movie" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Movie Society</h2>
                            <img class="d-block mx-auto" src="assets/img/movie.jpg" />
                            <h4 class="title text-center text-success my-4 movie-head4"><strong>About Us</strong></h4>
                            <p>
                                Welcome to the BIIT Movie Society, a dynamic community dedicated to fostering creativity, innovation, and learning through the magic of cinema. Our vision is to provide a platform that not only entertains but also educates, inspiring young minds to explore the latest technologies and understand the world through the lens of science fiction. We believe in the power of film to ignite curiosity, enhance language skills, and encourage the creative spirit among students.

                                <br />Join us as we delve into the future with sci-fi movies that challenge perceptions, educate about emerging technologies, and enhance your English language proficiency. Whether you are passionate about filmmaking, storytelling, or simply love to watch and discuss movies, the BIIT Movie Society is your perfect destination. Together, let's create, learn, and explore the universe of possibilities that cinema offers.
                                <br />In the Spring 2024 semester, the BIIT Movie Society organised a compelling short video competition on Palestine’s current affairs. Students were invited to create impactful, 2-minute videos that shed light on the realities and narratives of Palestine. This event not only encouraged students to engage with global issues but also honed their skills in storytelling, scripting, and video production. The competition was a resounding success, with a variety of creative and thought-provoking entries that showcased the power of visual storytelling in raising awareness and fostering empathy.
                                <br />Another highlight of the semester was our Movie Evening, a delightful event where students gathered to enjoy a screening of a popular movie, followed by a sumptuous dinner. This event was designed to provide a relaxed and enjoyable environment for students to unwind, socialise, and discuss their favourite films. The Movie Evening was a perfect blend of entertainment and community bonding, making it a memorable night for all attendees.

                            </p>

                        </div>
                    </div>
                </div>

                <div id="program-content" class="container-flui hidden">
                    <div id="program" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">Programming & Database Society</h2>
                            <img class="d-block mx-auto" src="assets/img/about/PSociety.png" />
                            <h4 class="title text-center text-success mb-3 h3 content-head4">About Us</h4>
                            <p class="text-justify">
                                The Programming Society at BIIT plays a vital part in nurturing a thriving tech community through a different array of events and conditioning. Our charge is to give openings for scholars to enhance their programming chops, foster invention, and unite on instigative systems. Here’s an overview of how we engage our members:
                            </p>


                            <h4 class="title text-center text-success mb-3 h3 content-head4">Forums and Workshops</h4>
                            <p class="text-justify">
                                We regularly host forums and workshops to keep our members streamlined on industry trends and specialized skills. Notable events include:
                            </p>
                            <p>
                            <p><strong class="green-color">Forum on Startups by Vectors Voyage:</strong> An in-depth look into launching and managing startups, providing valuable insights for aspiring entrepreneurs.</p>
                            <p><strong strong class="green-color">Hands-On Workshops:</strong> Practical sessions on LINQ and ERD, designed to consolidate understanding and application of these essential tools.</p>
                            </p>

                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Competitions</h4>
                            <p class="text-justify">
                                Our competitions are designed to challenge and inspire:
                            </p>
                            <ul>
                                <p><strong strong class="green-color">SQL Competition:</strong> A platform for scholars to showcase their database operation skills through complex queries.</p>
                                <p><strong strong class="green-color">Programming Competition:</strong> A major event featuring multiple rounds and two categories — Basic (for 1st and 2nd-semester scholars) and Advanced (open to all semesters). It’s an opportunity for scholars to demonstrate their coding capabilities and compete for top prizes.</p>
                            </ul>

                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Interactive Events</h4>
                            <p class="text-justify">
                                We organize engaging activities that combine learning with fun:
                            </p>
                            <ul>
                                <p><strong strong class="green-color">Scavenger Hunt:</strong> A creative challenge that integrates problem-solving with programming tasks, encouraging cooperation and imagination.</p>
                                <p><strong strong class="green-color">Application Development Challenge:</strong> A 5-hour event where participants design the UI of an app, applying their skills in a practical setting.</p>
                            </ul>

                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Industry Visits</h4>
                            <p class="text-justify">
                                Our society also facilitates valuable industry exposure:
                            </p>
                            <ul>
                                <p><strong class="green-color">Visit to Telenor:</strong> A chance for scholars to explore the telecommunications sector and understand the latest technological advancements.</p>
                            </ul>

                            <p class="text-justify">
                                Through these initiatives, the Programming Society at BIIT fosters a dynamic environment where scholars can grow their technical expertise, unite with peers, and prepare for future career opportunities in the tech industry.
                            </p>
                        </div>
                    </div>
                </div>

                <div id="religion-content" class="container-flui hidden">
                    <div id="religion" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">Religious Society</h2>
                            <div class="container society-page">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="img-container">
                                            <div class="img-item religious-image">
                                                <img src="assets/img/religious1.jpg" alt="Gaming Image 1" class="responsive-img"
                                                >
                                            </div>
                                            <div class="img-item religious-image">
                                                <img src="assets/img//religious2.jpg" alt="Gaming Image 2" class="responsive-img"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="title text-center text-success mb-3 h3 content-head4">About Us</h4>
                            <p>
                                The Religious Society at Barani Institute of Information Technology (BIIT) is dedicated to fostering an environment that promotes religious education, spiritual growth, and ethical conduct among its members. The society aims to provide students with a platform to deepen their understanding of their faith through various educational activities such as lectures, seminars, and discussions. By organizing religious events and celebrations, the society not only enhances participation in religious practices but also strengthens the sense of community among students. Additionally, the Religious Society encourages ethical behavior and personal integrity, aligning with the moral values espoused by the faith. Through interfaith dialogue and inclusive activities, the society also strives to promote mutual understanding and respect among students from diverse religious backgrounds, thereby contributing to a harmonious and respectful campus atmosphere.

                            </p>
                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Mission and Vision</h4>
                            <p>
                                At the core of the society's mission is the provision of a comprehensive platform where students can deepen their understanding of their faith through a wide array of educational activities. These activities include engaging lectures, enlightening seminars, and thought-provoking discussions led by knowledgeable speakers and esteemed scholars.
                            </p>

                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Religious Events and Celebrations</h4>
                            <p>
                                The society is committed to organizing a variety of religious events and celebrations throughout the academic year. These events are designed to enhance participation in religious practices and to cultivate a strong sense of community among students. By actively involving students in religious observances and celebrations, the society helps to strengthen bonds and build a supportive network of individuals who share common values and beliefs.
                            </p>

                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Encouraging Ethical Behavior</h4>
                            <p>
                                In addition to promoting religious engagement, the Religious Society places a significant emphasis on encouraging ethical behavior and personal integrity. The society supports the moral values espoused by the faith and provides guidance and resources to help students align their actions with these principles. By promoting a culture of ethical conduct, the society aims to contribute to the development of responsible and principled individuals who will make positive contributions to society.
                            </p>
                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Interfaith Dialogue and Inclusivity</h4>
                            <p>
                                Recognizing the diverse religious backgrounds of its members, the Religious Society is committed to fostering mutual understanding and respect through interfaith dialogue and inclusive activities. The society organizes events that bring together students from different religious traditions to engage in meaningful conversations and collaborative activities. This approach promotes mutual respect and helps to build a harmonious and respectful campus atmosphere, where diversity is celebrated and all voices are valued.
                            </p>
                            <h4 class="title text-center text-success mb-3 h3 forum-head4">Conclusion</h4>
                            <p>
                                Through its initiatives, the Religious Society at BIIT strives to create an environment where students can grow spiritually, uphold ethical standards, and engage in respectful dialogue, ultimately contributing to a vibrant and cohesive campus community.
                            </p>



                        </div>
                    </div>
                </div>

                <div id="software-content" class="container-flui hidden">
                    <div id="software" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Software Engineering Society</h2>
                            <img class="justify-content-center" src="assets/img/about/se.png" />
                            <h4 class="title text-center text-success font-weight-bold dld-head4">Mission and Vision Statement</h4>

                            <p>
                                The BIIT Software Engineering Society is dedicated to nurturing a vibrant and inclusive community that bridges the gap between academic theory and real-world practice. We aim to provide opportunities for hands-on learning, industry engagement, and collaborative innovation, equipping our members with the technical skills, professional insights, and ethical grounding necessary to excel in the dynamic field of software engineering. Our ultimate goal is to contribute to a more connected, efficient, and sustainable world. We prepare our members to become visionary leaders and impactful contributors to the global technology landscape.
                            </p>


                            <h4 class="title text-center text-success font-weight-bold head4-font">Key Objectives of the Software Engineering Society</h4>
                            <ul class="custom-bullets">
                                <li class="black-color">Empower Through Hands-on Learning</li>
                                <li class="black-color">Strengthen Industry Connections</li>
                                <li class="black-color">Drive Collaborative Innovation</li>
                                <li class="black-color">Foster Joint Research and Development</li>
                                <li class="black-color">Uphold Professional and Ethical Standards</li>
                                <li class="black-color">Cultivate Leadership and Community Spirit</li>
                            </ul>



                            <h4 class="title text-center text-success font-weight-bold head4-font">Highlights from Recent Semesters</h4>
                            <ul class="custom-bullets">

                                <li class="black-color"><strong class="text-success">In-Depth Exploration:</strong> Automate with Selenium Seminar</li>
                                <li class="black-color"><strong class="text-success">Mastering DevOps:</strong> Seamlessly Bridging Development and Operations</li>
                                <li class="black-color"><strong class="text-success">Creative Excellence:</strong> Design Mastery with Figma Workshop</li>
                                <li class="black-color"><strong class="text-success">Advanced IT Solutions:</strong> ServiceNow Masterclass on ITSM and Automation</li>
                                <li class="black-color"><strong class="text-success">Celebrating Success:</strong> ServiceNow Achievers Certificate Awards Ceremony</li>
                                <li class="black-color"><strong class="text-success">Efficient Workflows:</strong> Kanban in Action Seminar</li>
                                <li class="black-color"><strong class="text-success">Innovative Journey: </strong> Digital Excellence Seminar from Design to Entrepreneurship</li>
                                </p>
                        </div>
                    </div>
                </div>

                <div id="sports-content" class="container-flui hidden">
                    <div id="sports" class="content">
                        <div class="about-us">
                            <h2 class="sports-head2">Sports Society</h2>
                            <div class="container society-page">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="img-container enviromental">
                                            <div class="img-item enviromental-image">
                                                <img src="assets/img/cricket.jpg" alt="Gaming Image 1" class="responsive-img d-block mx-auto">
                                            </div>
                                            <div class="img-item services-image">
                                                <img src="assets/img/cricket2.jpg" alt="Gaming Image 2" class="responsive-img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="title text-center text-success font-weight-bold dld-head4">About Us</h4>
                            <p>
                                Welcome to the Sports Society of Barani Institute of Information Technology (BIIT)! At our core, we are dedicated to fostering a vibrant and dynamic sports culture within our institute. Our mission is to promote physical fitness, teamwork, and sportsmanship among students through a diverse range of sports and recreational activities. Whether you're a seasoned athlete or a curious beginner, our society provides opportunities to engage in various sports, from traditional team games to individual challenges. We organize regular events, competitions, and training sessions that cater to all skill levels, ensuring everyone has a chance to shine. Join us in our pursuit of excellence, health, and camaraderie as we build a strong, active community at BIIT.
                            </p>
                            <h4 class="title text-center text-success font-weight-bold head4-font">Our Mission</h4>
                            <p>
                                At the Sports Society of Barani Institute of Information Technology, our mission is to cultivate a spirited and inclusive environment that encourages physical wellness, teamwork, and personal growth through sports. We are committed to providing a platform where students can engage in a variety of athletic activities, enhance their skills, and foster a sense of camaraderie and fair play. By organizing diverse sports events and offering comprehensive training programs, we aim to inspire and support every member of our community to lead an active, balanced lifestyle and excel both on and off the field.
                            </p>
                            <h4 class="title text-center text-success font-weight-bold head4-font">Activities</h4>
                            <p>
                                The BIIT Sports Society organizes a wide range of activities throughout the academic year, including:
                            <ul class="custom-bullets">

                                <li class="black-color"><strong class="text-success">Inter BIIT Sports Competitions:</strong> Regular competitions are held among different departments, including Cricket, Table tennis, Futsal, Tug of war, Race, ARM Wrestling, Volleyball, Chess, Snooker, and Badminton.</li>
                                <li class="black-color"><strong class="text-success">Sports Week:</strong> A week-long event featuring various sports and athletic competitions. It is one of the most anticipated events of the semester, with extensive student participation.</li>
                                <li class="black-color"><strong class="text-success">Workshops and Training Sessions:</strong> Professional coaches and trainers are invited to conduct workshops and training sessions to enhance the skills of student athletes.</li>
                                <li class="black-color"><strong class="text-success">Friendly Matches:</strong> Friendly matches with sports teams from other universities and colleges to build camaraderie and sportsmanship.</li>
                                <li class="black-color"><strong class="text-success">Fitness Programs:</strong> Regular fitness programs and sessions are conducted to encourage students to maintain a healthy lifestyle.</li>
                            </ul>
                            </p>
                            <h4 class="title text-center text-success font-weight-bold head4-font">Achievements</h4>
                            <p>
                                The BIIT Sports Society has achieved significant milestones over the past year:
                            <ul class="custom-bullets">

                                <li class="black-color"><strong class="text-success">Championship Titles:</strong>The institute's teams have won several inter-university championships in Cricket, Table tennis, Futsal, Race, Chess, and Badminton.</li>
                                <li class="black-color"><strong class="text-success">Individual Awards:</strong>Many students have received individual awards for their exceptional performance in various sports.</li>
                                <li class="black-color"><strong class="text-success">Infrastructure Development:</strong>Upgradation of sports facilities, including new courts and gym equipment, to provide students with the best possible environment for physical activities.</li>

                            </ul>
                            </p>

                            <h4 class="title text-center text-success font-weight-bold head4-font">Impact on Students</h4>
                            <p>The Sports Society has had a positive impact on the student body by:</p>
                            <ul class="custom-bullets">

                                <li class="black-color">Enhancing physical health and well-being.</li>
                                <li class="black-color">Improving teamwork, leadership, and communication skills.</li>
                                <li class="black-color">Providing a platform for students to showcase their talents and gain recognition.</li>
                                <li class="black-color">Fostering a sense of community and belonging among students.</li>

                            </ul>

                            <h4 class="title text-center text-success font-weight-bold head4-font">Future Plans</h4>
                            <p>
                                The BIIT Sports Society aims to continue its growth and development with the following future plans:
                            </p>
                            <ul class="custom-bullets">

                                <li class="black-color"><strong class="text-success">Expansion of Sports Facilities:</strong> Further improvement and expansion of sports facilities to accommodate more students and a wider variety of sports.</li>
                                <li class="black-color"><strong class="text-success">Introduction of New Sports:</strong> Inclusion of new sports and recreational activities based on student interest and demand.</li>
                                <li class="black-color"><strong class="text-success">Collaboration with Other Institutions:</strong> Establishing partnerships and collaborations with other educational institutions for joint sports events and competitions.</li>
                                <li class="black-color"><strong class="text-success">Incentives:</strong> Introducing incentives for outstanding athletes to encourage more students to participate in sports.</li>
                                <li class="black-color"><strong class="text-success">Fitness Programs:</strong> Regular fitness programs and sessions are conducted to encourage students to maintain a healthy lifestyle.</li>
                            </ul>

                            <h4 class="title text-center text-success font-weight-bold head4-font">Conclusion</h4>
                            <p>
                                The BIIT Sports Society plays a crucial role in the holistic development of students by promoting physical fitness, teamwork, and sportsmanship. With its wide range of activities, achievements, and future plans, the society continues to be an integral part of the student life at Barani Institute of Information Technology.
                            </p>


                        </div>
                    </div>
                </div>

                <div id="web-content" class="container-flui hidden">
                    <div id="web" class="content">
                        <div class="about-us">
                            <h2 class="society-page-head">Web Society</h2>
                            <img class="d-block mx-auto" src="assets/img/WebSociety.jpg">
                            <h4 class="title text-center text-success font-weight-bold dld-head4">Vision</h4>
                            <p>
                                Our vision is to create a lively and inclusive community where students and faculty come together to explore and advance web technologies. We aim to foster an environment where learning and creativity thrive through engaging workshops, insightful seminars, and exciting web competitions.
                                <br />
                                We strive to be a hub of knowledge and inspiration, providing students with opportunities to deepen their understanding and stay current with industry trends. By focusing on educational events and competitions, we hope to cultivate a culture of continuous growth, collaboration, and innovation in the field of web development.
                            </p>
                            <h4 class="title text-center text-success font-weight-bold head4-font">Recent events</h4>
                            <h4 class="title text-left text-success font-weight-bold recent-event">Workshops</h4>
                            <ul class="custom-bullets">

                                <li class="black-color">Freelancing Workshop</li>
                                <li class="black-color">WordPress Training Workshop</li>
                                <li class="black-color">Mern Workshop</li>
                            </ul>

                            <h4 class="title text-left text-success font-weight-bold recent-event">Seminars</h4>
                            <ul class="custom-bullets">

                                <li class="black-color">Blogging Seminar-I</li>
                                <li class="black-color">Blogging Seminar-II</li>

                            </ul>

                        </div>
                    </div>
                </div>


                <div id="tutor-content" class="container-flui hidden">
                    <div id="tutor" class="content">
                        <div class="about-us">
                            <h2 class="social-head2">Tutoring Society</h2>
                            <img src="assets/img/Tutor1.jpg" />
                            <h4 class="title text-center text-success font-weight-bold" style="font-size: 25px; margin-top:20px;">About Us</h4>
                            <p>
                                Welcome to the Tutoring Society at BIIT, where academic excellence meets dedicated support. Established with a commitment to fostering learning and growth, we strive to empower students on their educational journey. Our society brings together passionate tutors who provide personalized guidance across a spectrum of subjects, ensuring every student receives the assistance they need to excel. Whether it's clarifying complex concepts, preparing for exams, or enhancing study strategies, our tutors are here to support you every step of the way. Join us in cultivating a community of learning and achievement, where knowledge is shared, challenges are overcome, and success is celebrated.
                            </p>
                            <h4 class="title text-center text-success font-weight-bold recent-event">Our Mission</h4>
                            <p>
                                Our mission at the Tutoring Society is to create a supportive and inclusive environment where every student can achieve their academic potential. We are dedicated to providing high-quality, peer-led tutoring services that cater to the diverse needs of our student community. By fostering a culture of collaboration, respect, and continuous learning, we aim to empower students to build confidence, enhance their understanding, and develop the skills necessary for academic success. Our ultimate goal is to contribute to a thriving academic community where knowledge is shared, challenges are met with resilience, and every student has the opportunity to succeed.
                            </p>
                            <h4 class="title text-center text-success font-weight-bold recent-event">What We Do</h4>
                            <p>
                                At the Tutoring Society, we are dedicated to enhancing the academic experience of our peers by offering personalized tutoring services tailored to individual learning needs. Our team of skilled and passionate tutors provides one-on-one and group sessions, covering a wide range of subjects and disciplines. We assist students in mastering course material, improving study techniques, and preparing for exams, all within a supportive and collaborative environment. Beyond academics, we organize workshops, study groups, and peer mentoring programs that foster a community of learning. Our goal is to ensure that every student has access to the resources and guidance needed to succeed in their academic journey.
                            </p>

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
                $('.preloader').fadeOut(150);
            }

            function showTabContent(society) {
                // Hide all content divs
                $('.container-flui').addClass('hidden');

                // Remove 'active' class from all list items and reset styling
                $("ul.custom-list li").removeClass('active').css({
                    'background-color': '#f8f9fa',
                    'color': '#343a40',
                    'border': '1px solid #dee2e6'
                });

                // Show the corresponding div based on the society parameter
                switch (society) {
                    case 'program':
                        $('#program-content').removeClass('hidden').show();
                        break;
                    case 'dld':
                        $('#dld-content').removeClass('hidden').show();
                        break;
                    case 'culture':
                        $('#culture-content').removeClass('hidden').show();
                        break;
                    case 'software':
                        $('#software-content').removeClass('hidden').show(); // Adjust to match your content div
                        break;
                    default:
                        $('#intro-content').removeClass('hidden').show();
                        break;
                }

                // Set 'active' class and styling to the selected list item
                $("ul.custom-list li[data-target='" + society + "']").addClass('active').css({
                    'background-color': '#0C7347',
                    'color': 'white',
                    'border': '1px solid white'
                });

                // Smooth scroll to the top of the content after showing
                $('html, body').animate({
                    scrollTop: $("#" + society + "-content").offset().top - 100 // Adjust the offset value as needed
                }, 500);

                // Hide the loader after content is shown
                hideLoader();
            }

            // Function to get URL parameter by name
            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            $(document).ready(function() {
                setTimeout(hideLoader, 200);

                // Activate the 'intro' list item and show its content by default
                const introListItem = $("ul.custom-list li[data-target='intro']");
                introListItem.addClass('active').css({
                    'background-color': '#0C7347',
                    'color': 'white',
                    'border': '1px solid white'
                });

                // Show the intro content by default

                // Smooth scroll to the intro content on page load
                $('html, body').animate({
                    scrollTop: $("#intro-content").offset().top - 100
                }, 200);

                // Click event for custom list items
                $("ul.custom-list li.custom-list-item").click(function() {
                    var targetId = $(this).data("target");

                    // Remove 'active' class from all list items within the same ul
                    $(this).siblings().removeClass('active');
                    $(this).siblings().css({
                        'background-color': '#f8f9fa',
                        'color': '#343a40',
                        'border': '1px solid #dee2e6'
                    });

                    $(this).addClass('active');
                    $(this).css({
                        'background-color': '#0C7347',
                        'color': 'white',
                        'border': '1px solid white'
                    });

                    // Hide all content divs
                    $('.container-flui').addClass('hidden');

                    // Hide the intro-content if it is currently visible
                    $('#intro-content').hide();

                    // Show the corresponding content
                    $("#" + targetId + "-content").removeClass('hidden').show();

                    // Smooth scrolling to the top of the content section
                    $('html, body').animate({
                        scrollTop: $("#" + targetId + "-content").offset().top - 100
                    }, 500);

                    return false;
                });

                // Check the URL parameter and show corresponding content
                var societyParam = getParameterByName('society');
                if (societyParam) {
                    showTabContent(societyParam);
                } else {
                    // Show intro-content if no society parameter is present
                    showTabContent('intro');
                }
            });
        </script>

















</body>

</html>