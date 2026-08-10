<?php
session_start();

if (!empty($_SESSION['error'])) {
    $error = htmlspecialchars($_SESSION['error']);
    $error_type = !empty($_SESSION['error_type']) ? htmlspecialchars($_SESSION['error_type']) : 'Error';
?>
    <style>
        .popup-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .popup-box {
            background: #fff;
            width: 350px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            animation: scaleIn 0.3s ease;
        }
        .popup-box h3 {
            margin: 0;
            color: #e74c3c;
        }
        .popup-box p {
            margin: 15px 0;
            color: #333;
            text-align:left;
        }
        .popup-box button {
            background: #e74c3c;
            border: none;
            color: #fff;
            padding: 8px 18px;
            border-radius: 5px;
            cursor: pointer;
        }
        .popup-box button:hover {
            background: #c0392b;
        }
        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>

    <div class="popup-overlay" id="popup">
        <div class="popup-box">
            <h3><?= ucfirst($error_type) ?></h3>
            <p><?= $error ?></p>
            <button onclick="closePopup()">OK</button>
        </div>
    </div>

    <script>
        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
        // auto close after 4 seconds
        setTimeout(closePopup, 6000);
    </script>
<?php
    unset($_SESSION['error'], $_SESSION['error_type']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login/Register Modal</title>
  <title>Barani Institute of Information Technology</title>
 <!-- Canonical URL -->
    <link rel="canonical" href="https://www.biit.edu.pk/">
    
    <!-- Favicon -->
    <link rel="icon" href="https://biit.edu.pk/assets/img/about/BIIT_logo.webp" type="image/x-icon">
      <link rel=apple-touch-icon href="assets/img/about/BIIT_logo.png" />
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css?v=1.0">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin-top: 100;
      padding: 0;
       
    }
    .main{
       height:100%;
        width:100%;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    /* Modal Container */
    .modal {
      position: relative;
      z-index: 1;
      left: 0;
      top: 0;
      margin-top:150px;
      
      width: 100vw;
      height: fit-content; 
      overflow: auto;
      /* background: rgba(0, 0, 0, 0.4); */
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: #fff;
      padding: 30px 20px 20px 20px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      position: relative;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .close {
      position: absolute;
      right: 20px;
      top: 10px;
      font-size: 28px;
      color: #0c7347;
      cursor: pointer;
    }

    .modal-tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .tab-btn {
      background: none;
      border: none;
      font-size: 18px;
      font-weight: 600;
      color: #0c7347;
      padding: 10px 20px;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      transition: border 0.2s;
    }

    .tab-btn.active {
      border-bottom: 2px solid #0c7347;
    }

    .tab-content {
      margin-top: 10px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #0c7347;
    }

    .form-control {
      width: 100%;
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    .job-fair-button {
      background-color: #0c7347;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      width: 100%;
      transition: background 0.3s;
    }

    .job-fair-button:hover {
      background-color: #095d36;
    }

    .modal-icon {
      width: 28px;
      height: 28px;
      margin-right: 8px;
      vertical-align: middle;
      filter: invert(21%) sepia(99%) saturate(749%) hue-rotate(101deg)
        brightness(97%) contrast(101%);
    }

    h3 {
      display: flex;
      align-items: center;
      color: #0c7347;
      margin-bottom: 15px;
    }

    a.switch-to-login {
      color: #0c7347;
      text-decoration: none;
      font-weight: 600;
    }

    a.switch-to-login:hover {
      text-decoration: underline;
    }
    .img {
      position: absolute;
      top: 100;
      z-index: -100;
      height: 88%;
      width: 100%;
    }
    /*.img{*/
    /*    position: absolute;*/
    /*    top:100;*/
    /*    z-index: -100;*/
    /*    height:160%;*/
    /*    width:100%;*/
    /*}*/
  </style>
</head>
<body>
      <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar new-navbar">
    <?php include 'navbar.php'; ?>
  </div>
  <div class="main">
            <img class="img" src="assets\img\banner-2\BIIT banner.webp" alt="Background Image">

    
    <div id="studentModal" class="modal"  >
        <!-- <img class="img" src="assets\new\bg\BS42.png" alt="Background Image"> -->
        <div class="modal-content">
        <!-- <span class="close" id="closeStudentModal">&times;</span> -->

        <!-- Tabs -->
        <div class="modal-tabs">
            <button class="tab-btn active" id="loginTab">Login</button>
            <button class="tab-btn" id="registerTab">Register</button>
        </div>

        <!-- LOGIN FORM -->
        <div id="loginForm" class="tab-content">
            <h3>
            <img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon">
            Sign In as Student
            </h3>

            <form action="job_fair_login.php" method="POST">
            <input type="hidden" name="form_type" value="student">
            <div class="form-group">
                <label for="student-login-email" style="color:black;">Email Address</label>
                <input type="email" id="student-login-email" name="login_id" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="student-login-password" style="color:black;">Password</label>
                <input type="password" id="student-login-password" name="login_password" class="form-control" placeholder="Enter your password" required minlength="6">
            </div>
            <button type="submit" class="job-fair-button">Login</button>
            </form>
        </div>

        <!-- REGISTER FORM -->
        <div id="registerForm" class="tab-content" style="display:none;">
            <h3>
            <img src="assets/icons/people.svg" alt="Student Icon" class="modal-icon">
            Sign Up as Student
            </h3>

            <form action="assets/student_operations.php" method="POST">
            <div class="form-group">
                <label for="student-register-arid-no" style="color:black;">Arid No</label>
                <input type="text" id="student-register-arid-no" name="student-register-arid-no" class="form-control" placeholder="Enter your arid no" required>
            </div>
            <div class="form-group">
                <label for="student-register-email" style="color:black;">Email</label>
                <input type="email" id="student-register-email" name="student-register-email" class="form-control" placeholder="Enter your Email" required>
            </div>
            <div class="form-group">
                <label for="student-register-name" style="color:black;">Name</label>
                <input type="text" id="student-register-name" name="student-register-name" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="student-register-password" style="color:black;">Password</label>
                <input type="password" id="student-register-password" name="student-register-password" class="form-control" placeholder="Enter your password" required minlength="6">
            </div>
            <div class="form-group">
                <label for="student-register-confirm-password" style="color:black;">Confirm Password</label>
                <input type="password" id="student-register-confirm-password" name="student-register-confirm-password" class="form-control" placeholder="Confirm your password" required minlength="6">
            </div>
            <button type="submit" class="job-fair-button">Register</button>
            </form>

            <p style="margin-top:10px; text-align:center;">
            Already have an account?
            <a href="#" id="student-switch-login" class="switch-to-login">Sign in here</a>
            </p>
        </div>
        </div>
    </div>
  </div>
   <!-- <a href="https://wa.me/+923360572652" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
  </a> --> 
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
    document.addEventListener("DOMContentLoaded", function () {
      const loginTab = document.getElementById("loginTab");
      const registerTab = document.getElementById("registerTab");
      const loginForm = document.getElementById("loginForm");
      const registerForm = document.getElementById("registerForm");
      const switchToLogin = document.getElementById("student-switch-login");

      // Show login form by default
      loginTab.classList.add("active");
      loginForm.style.display = "block";
      registerForm.style.display = "none";

      // When Register Tab is clicked
      registerTab.addEventListener("click", function () {
        registerTab.classList.add("active");
        loginTab.classList.remove("active");
        registerForm.style.display = "block";
        loginForm.style.display = "none";
      });

      // When Login Tab is clicked
      loginTab.addEventListener("click", function () {
        loginTab.classList.add("active");
        registerTab.classList.remove("active");
        loginForm.style.display = "block";
        registerForm.style.display = "none";
      });

      // “Already have an account? Sign in here”
      if (switchToLogin) {
        switchToLogin.addEventListener("click", function (e) {
          e.preventDefault();
          loginTab.classList.add("active");
          registerTab.classList.remove("active");
          loginForm.style.display = "block";
          registerForm.style.display = "none";
        });
      }

    //   Close modal functionality (optional)
    //   const closeModal = document.getElementById("closeStudentModal");
    //   closeModal.addEventListener("click", function () {
    //     document.getElementById("studentModal").style.display = "none";
    //   });
    });
  </script>
</body>
</html>
