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
     .list-group-item.active {
      color: white !important;
   
   border-color: transparent;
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
.qec-sidebar{
    background-color: white; 
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); 
    font-weight: bold !important;
    font-size: 18px !important;
    height:300px;
    margin-top:-20px;
}
.qec-sidebar1{
  display: flex; 
  flex-direction: column; 
  height: 250px; 
}
.qec-sidebar-main{
  flex: 1; 
  display: flex; 
  flex-direction: column; 
  justify-content: space-between;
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

        th, td {
            padding: 8px;
            border: 1px solid #ccc;
            width: 50px !important;
        }

        /* Responsive table */
        .table-container {
            overflow-x: auto;
        }

        @media (max-width: 600px) {
            th, td {
                padding: 5px !important; /* Adjust padding for smaller screens */
                font-size: 14px !important; /* Adjust font size for smaller screens */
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
 
  <div class="section best-deal qec-top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading qec-main-head">
            <h3>Quality Enhancement Cell (QEC)</h3>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
      <div class="row qec-content">
      <div class="col-lg-7 mt-1">
          
          
    <div class="image-container qec-image">
        <img src="assets/img/qec.jpg" alt="img">
    </div>
</div>

          <div class="col-lg-4 mt-4">
            <div class="card qec-sidebar">
              <div class="card-body qec-sidebar1">
                <div class="info-table qec-sidebar-main">
                  <ul class="qec-sidebar-list">
                  <li class="list-group-item" data-target="intro">Introduction</li>
                    <li class="list-group-item" data-target="qec-flow-chart">Flow Chart (Hierarchy)</li>
                    <!-- <li class="list-group-item" data-target="qec-team">QEC Team</li> -->
                    <li class="list-group-item" data-target="qec-functions">Functions of QEC</li>
                    <li class="list-group-item" data-target="qec-events">Events</li>
                    <!-- <li class="list-group-item" data-target="download">Downloads</li> -->
                  </ul>
                </div>
              </div>
            </div>
          </div>


        </div>
      </div>

      <div class="container">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11 qec-content-area">

            <h2 class="green-color">Introduction</h2>
            <p>
              The Quality Enhancement Cell (QEC) at Barani Institute of Information Technology (BIIT) is a dedicated department committed to ensuring the highest standards of academic excellence and quality education. Established to promote a culture of quality and excellence, the QEC works tirelessly to enhance the institutional effectiveness and academic rigor at BIIT. Our mission is to foster a culture of continuous improvement, innovation, and excellence in teaching, learning, and research, preparing our students to succeed in an increasingly complex and interconnected world.
            </p>
          </div>
        </div>


        <div id="qec-flow-chart-content" class="container-fluid hidden">
          <div id="qec-flow-chart" class="content col-lg-11 qec-content-area">
              <h2 class="qec-flowchart">Flow Chart</h2>
              <div class="container d-flex justify-content-center flowchart">
                <div class="col-md-8 col-lg-9 offset-lg-2">
                  <div class="tree flow-diagram">
                    <ul>
                      <li>
                        <a class="qec-director">Director</a>
                        <ul>
                          <li>
                            <a class="qec-director">Deputy Director</a>
                            <ul>

                              <li>
                                <a class="qec-director">Assistant Director</a>
                                <ul>

                                  <li><a class="qec-director"> Assistant Director QEC</a></li>

                                </ul>
                              </li>

                            </ul>
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
          </div>
        </div>







        <div id="qec-functions-content" class="container hidden">
          <div id="qec-functions" class="content col-lg-11 qec-content-area">
            <div class="row">
              <div class="col-sm-12 function">
                <h2 class="green-color">
                  Functions of QEC
                </h2>
                <p>
                  The Quality Enhancement Cell (QEC) team at BIIT has several important functions:
                  <br><br>
                 <strong class="green-color"> Quality Assurance:</strong>
                  The QEC at BIIT ensures that the institute maintains high standards of education and services. They monitor teaching quality, facilities, and academic programs to ensure they meet or exceed set benchmarks.
                  <br><br>
                   <strong class="green-color">Accreditation:</strong>
                  The QEC team assists BIIT in obtaining accreditation from NCEAC. Accreditation assures stakeholders that BIIT provides education meeting certain standards.
                  <br><br>
                   <strong class="green-color">Program Evaluation:</strong>
                  The QEC evaluates the effectiveness of academic programs at BIIT. They gather feedback from students, faculty, and employers to identify strengths and areas for improvement in the curriculum and teaching methods.
                  <br><br>
                   <strong class="green-color">Training and Development:</strong>
                  The QEC organises workshops and training sessions for BIIT's faculty and staff to enhance their teaching and administrative skills. This ensures everyone is equipped to deliver quality education and support services.
                  <br><br>
                  <strong class="green-color"> Data Analysis:</strong>
                  The QEC collects and analyses data related to BIIT's operations, such as student performance, graduation rates, and employment outcomes. This data-driven approach helps identify trends and areas for improvement.
                  <br><br>
                   <strong class="green-color">Continuous Improvement:</strong>
                  The QEC fosters a culture of continuous improvement within BIIT. They encourage feedback mechanisms and implement strategies to address any issues or challenges that arise, aiming for ongoing enhancement of educational quality and services.
                  <br><br>
                  <strong class="green-color"> Compliance:</strong>
                  The QEC ensures BIIT complies with regulatory requirements and standards set by HEC & QEC UAAR. This includes adhering to guidelines related to academic governance, infrastructure, and student support services.
                  <br><br>
                  Overall, the QEC team at BIIT plays a crucial role in maintaining and enhancing the quality of education and services offered by the institute, contributing to its overall success and reputation.

                </p>





              </div>
            </div>
          </div>
        </div>



        <div id="qec-events-content" class="container event-display">
          <div id="qec-events" class="content col-lg-11 qec-content-area">
          <h2 class="green-color">
                 Events
                </h2>
            <table class="event-table">
              <thead>
                <tr>
                  <th>Event</th>
                  <th>Date</th>
                  <th>Location</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Training Workshop</td>
                  <td>25<sup>th</sup> August, 2021</td>
                  <td>Conference Room, BIIT</td>
                </tr>
                <tr>
                  <td>Training Workshop</td>
                  <td>14<sup>th</sup> October, 2021</td>
                  <td>Conference Room, BIIT</td>
                </tr>
                <tr>
                  <td>Importance of Conducting Surveys for Effective Self Assessment Report</td>
                  <td>3<sup>rd</sup> June, 2022</td>
                  <td>UIBB Seminar Room.</td>
                </tr>
              
                <tr>
                  <td>Training Workshop</td>
                  <td>24<sup>th</sup> March, 2024</td>
                  <td>PMAS, AAUR</td>
                </tr>
                <tr>
                  <td>DQE Seminar on SAR Preparation</td>
                  <td>13<sup>th</sup> June, 2024</td>
                  <td>PKCBC Seminar Room, PMAS, AAUR</td>
                </tr>
              </tbody>
            </table>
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
    $('.preloader').fadeOut(100);
  }

  $(document).ready(function() {
    setTimeout(hideLoader, 200);

    // Activate the 'intro' list item and show its content by default
    const introListItem = $("ul li[data-target='intro']");
    introListItem.addClass('active').css({
      'background-color': '#0C7347',
      'color': 'white',
     
    });

    // Show the intro content by default
    $("#intro-content").show();

    // Smooth scroll to the intro content on page load
    $('html, body').animate({
      scrollTop: $("#intro-content").offset().top - 100
    }, 500);

    $('#qec-flow-chart ul li a').hover(
      function() {
        $(this).closest('li').find('a').addClass('highlight');
      },
      function() {
        $(this).closest('li').find('a').removeClass('highlight');
      }
    );

    $("ul li").click(function() {
      var targetId = $(this).data("target");

      // Remove 'active' class from all list items within the same ul
      $(this).siblings().removeClass('active');
      $(this).siblings().css({
        'background-color': 'transparent',
        'color': 'black'
      });

      $(this).addClass('active');
      $(this).css({
        'background-color': '#0C7347',
        'color': 'white',
       
      });

      $(".content").hide();
      $(".info-table").show();
      $("#" + targetId).show().attr('aria-current', 'true');
      $("#" + targetId + "-content").show();

      // Smooth scrolling to the top of the content section
      $('html, body').animate({
        scrollTop: $("#" + targetId + "-content").offset().top - 100
      }, 500);

      return false;
    });
  });
</script>

    





</body>


</body>

</html>