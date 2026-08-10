<?php
session_start();
require_once 'assets/connection.php';

$company_name = $_SESSION['user_id'] ?? '';
$company = null;
if ($company_name) {
  $company_name_escaped = mysqli_real_escape_string($conn, $company_name);
  $result = mysqli_query($conn, "SELECT * FROM Company WHERE company_name='$company_name_escaped'");
  if ($result && mysqli_num_rows($result) > 0) {
    $company = mysqli_fetch_assoc($result);
  }
}

// Fetch company interests if company is set
$company_interests = [];
if (isset($company)) {
  $interest_result = mysqli_query($conn, "SELECT fields_of_interest FROM Company_Interest WHERE company_name='$company_name_escaped' ORDER BY JFAY DESC LIMIT 1");
  if ($interest_result && mysqli_num_rows($interest_result) > 0) {
    $row = mysqli_fetch_assoc($interest_result);
    $company_interests = array_map('trim', explode(',', $row['fields_of_interest']));
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <link rel=icon href="assets/img/about/BIIT_logo.png" sizes="30x30" type="image/png" />
  <title>Registration For Job Fair</title>
  <style>
    * {
      font-family: "Open Sans", sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --grey: #fff;
      --dark-grey: #8d8d8d;
      --light: #fff;
      --dark: #000;
      --green: #81d43a;
      --light-green: #e3ffcb;
      --blue: #1775f1;
      --light-blue: #d0e4ff;
      --dark-blue: #0c5fcd;
      --red: #fc3b56;
      --primary: #0c7347;
    }

    body {
      background: #f5f7fa;
      overflow-x: hidden;
      background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e7f1 100%);
    }

    nav {
      background: var(--light);
      height: 70px;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 0 20px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    nav .profile img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      cursor: pointer;
    }

    h2 {
      color: var(--primary);
      font-weight: 700;
      font-size: 1.5rem;
    }

    main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    main .title {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      margin: 20px 0 10px;
      color: var(--primary);
    }

    main .subtitle {
      text-align: center;
      font-size: 16px;
      color: #666;
      margin-bottom: 30px;
    }

    .content-data {
      background: var(--light);
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      padding: 30px;
      margin-bottom: 30px;
    }

    .content-data .head {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 24px;
      border-bottom: 2px solid var(--primary);
      padding-bottom: 15px;
    }

    .content-data .head h3 {
      font-size: 22px;
      font-weight: 600;
      color: var(--primary);
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      margin: 0 -15px;
    }

    .col-md-6 {
      flex: 0 0 50%;
      max-width: 50%;
      padding: 0 15px;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #444;
    }

    .form-control {
      width: 100%;
      padding: 12px 15px;
      font-size: 16px;
      border: 1px solid #ddd;
      border-radius: 6px;
      color: #333;
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(12, 115, 71, 0.1);
      outline: none;
    }

    .btn-container {
      display: flex;
      justify-content: center;
      margin-top: 25px;
    }

    .btn {
      padding: 12px 30px;
      font-size: 16px;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
      border: none;
    }

    .btn-primary {
      background-color: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      background-color: #0a5f3a;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(12, 115, 71, 0.3);
    }

    .form-note {
      font-size: 14px;
      color: #666;
      margin-top: 5px;
      font-style: italic;
    }

    .file-container {
      display: flex;
      align-items: center;
    }

    .file-container input {
      flex: 1;
      margin-right: 10px;
    }

    .file-container img {
      max-width: 50px;
      border-radius: 4px;
      border: 1px solid #ddd;
    }

    @media screen and (max-width: 768px) {
      .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
      }

      main .title {
        font-size: 24px;
      }

      .btn {
        padding: 10px 20px;
        font-size: 15px;
      }
    }

    .ui-datepicker {
      font-size: 14px;
      border-radius: 5px;
      border: 2px solid var(--primary);
      background-color: #fff;
      box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    }

    .ui-datepicker-header {
      background-color: var(--primary);
      color: #fff;
      padding: 5px;
      border-top-left-radius: 5px;
      border-top-right-radius: 5px;
      text-align: center;
    }

    .required:after {
      content: " *";
      color: #e32;
    }

    .other-container {
      flex-basis: 100%;
      margin-top: 15px;
    }

    .other-input {
      display: none;
      width: 100%;
      margin-top: 10px;
    }

    #other-area-label {
      margin-bottom: 0;
    }
  </style>
</head>

<body>
  <nav>
    <div class="profile">
      <a href="login_home.php" data-toggle="tooltip" title="Home"><img src="./assets/img/about/BIIT_logo.png" alt="BIIT Logo" style="width:40px; height:40px; border-radius:50%; object-fit:cover;" /></a>
    </div>
    <h2 class="text-center">
      Company Details
    </h2>
    <a href="logout.php">
      <i class="fa-solid fa-right-from-bracket fa-rotate-180" style="font-size:x-large;color: #0c7347; margin-left: 24px;"></i>
    </a>
  </nav>
  <main>
    <h1 class="title">
        <?php 
            echo isset($company) 
                ? htmlspecialchars($company['company_name'] ?? '') . ' - Your Company Information' 
                : 'Enter Your Company Information'; 
        ?>
    </h1>
    <p class="subtitle">Please fill in all required fields to complete your registration for job fair 2026</p>
    <div class="content-data">
      <div class="head">
      </div>
      <form id="companyForm" action="assets/company_operations.php" method="POST" enctype="multipart/form-data">
        <div class="row">
          <div class="col-md-6">
              <label for="companyName" class="required">Company Name</label>
              <input type="text" 
                     name="companyName" 
                     id="companyName" 
                     class="form-control" 
                     required 
                     placeholder="e.g. ABC Technologies Pvt Ltd"
                     value="<?php echo isset($company) ? htmlspecialchars($company['company_name'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="companyAddress" class="required">Company Address</label>
              <input type="text" 
                     name="companyAddress" 
                     id="companyAddress" 
                     class="form-control" 
                     required 
                     placeholder="e.g. 123, Main Street, Mumbai"
                     value="<?php echo isset($company) ? htmlspecialchars($company['company_address'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="CompanyWebsite" class="required">Company Website</label>
              <input type="text" 
                     name="CompanyWebsite" 
                     id="CompanyWebsite" 
                     class="form-control" 
                     required 
                     placeholder="e.g. https://www.example.com"
                     value="<?php echo isset($company) ? htmlspecialchars($company['website_url'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="contact" class="required">Contact No (WhatsApp)</label>
              <input type="tel" 
                     name="contact" 
                     id="contact" 
                     class="form-control" 
                     required 
                     minlength="7"
                     maxlength="15"
                     placeholder="e.g. 919876543210"
                     value="<?php echo isset($company) ? htmlspecialchars($company['company_contact_number'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="companyEmail" class="required">Company Email</label>
              <input type="email" 
                     name="companyEmail" 
                     id="companyEmail" 
                     class="form-control" 
                     required 
                     placeholder="e.g. hr@example.com"
                     value="<?php echo isset($company) ? htmlspecialchars($company['company_email'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="noOfInterviewers" class="required">Number of Interviewers to Visit</label>
              <input type="number" 
                     name="noOfInterviewers" 
                     min="1" 
                     id="noOfInterviewers" 
                     class="form-control" 
                     required 
                     placeholder="e.g. 3"
                     value="<?php echo isset($company) ? htmlspecialchars($company['no_of_interviewers'] ?? '') : ''; ?>" />
            </div>
            
            <div class="col-md-6">
              <label for="availablePositions" class="required">Number of Available Positions</label>
              <input type="number" 
                     name="availablePositions" 
                     min="0" 
                     id="availablePositions" 
                     class="form-control" 
                     required 
                     placeholder="e.g. 10"
                     value="<?php echo isset($company) ? htmlspecialchars($company['available_positions'] ?? '') : ''; ?>" />
            </div>

          <div class="col-md-6">
            <label for="timeSlot" class="required">Time Slot</label>
            <select name="timeSlot" id="timeSlot" required style="color: #0c7347;" class="form-control form-control-md" onfocus="this.style.borderColor = '#0c7347'; this.style.boxShadow = '0 0 5px #0c7347';" onblur="this.style.borderColor = ''; this.style.boxShadow = 'none';">
              <option value="" disabled <?php echo (!isset($company) || empty($company['time_slot'])) ? 'selected' : ''; ?>>Select Required Time Slot</option>
              <option value="9:00AM to 12:00PM" <?php echo (isset($company) && $company['time_slot'] == '10:00AM to 2:00PM') ? 'selected' : ''; ?>>10:00AM to 2:00PM</option>
              <option value="2:00PM to 5:00PM" <?php echo (isset($company) && $company['time_slot'] == '2:00PM to 5:00PM') ? 'selected' : ''; ?>>2:00PM to 5:00PM</option>
              <option value="allDay" <?php echo (isset($company) && $company['time_slot'] == 'allDay') ? 'selected' : ''; ?>>All Day</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="logo">Branding/Logo</label>
            <div class="file-container">
              <input type="file" name="logo" id="logo" class="form-control" accept="image/*" />
              <img id="logoPreview" src="https://via.placeholder.com/50" alt="Preview" style="max-width: 50px; display: none;">
            </div>
            <div class="form-note">Max 5MB file allowed (JPG, PNG)</div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-4" style="margin-top:10px;">
            <label style="margin-bottom:8px; font-weight:600; color:#444;">
              <h2>Recruitment Area(s) :(Please click as many as you want)</h2>
            </label>
            <div style="display:flex; flex-wrap:wrap; gap:20px; align-items:center;">
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="iOS Development" name="areas_of_interest[]" <?php echo in_array('iOS Development', $company_interests) ? 'checked' : ''; ?>> iOS Development
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Flutter" name="areas_of_interest[]" <?php echo in_array('Flutter', $company_interests) ? 'checked' : ''; ?>> Flutter
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Database Development" name="areas_of_interest[]" <?php echo in_array('Database Development', $company_interests) ? 'checked' : ''; ?>> Database Development
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Web Development (ASP .Net)" name="areas_of_interest[]" <?php echo in_array('Web Development (ASP .Net)', $company_interests) ? 'checked' : ''; ?>> Web Development (ASP .Net)
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Android Development" name="areas_of_interest[]" <?php echo in_array('Android Development', $company_interests) ? 'checked' : ''; ?>> Android Development
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="React Native" name="areas_of_interest[]" <?php echo in_array('React Native', $company_interests) ? 'checked' : ''; ?>> React Native
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="React JS" name="areas_of_interest[]" <?php echo in_array('React JS', $company_interests) ? 'checked' : ''; ?>> React JS
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Mobile Applications" name="areas_of_interest[]" <?php echo in_array('Mobile Applications', $company_interests) ? 'checked' : ''; ?>> Mobile Applications
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Freelancing" name="areas_of_interest[]" <?php echo in_array('Freelancing', $company_interests) ? 'checked' : ''; ?>> Freelancing
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Teaching" name="areas_of_interest[]" <?php echo in_array('Teaching', $company_interests) ? 'checked' : ''; ?>> Teaching
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Python Developer" name="areas_of_interest[]" <?php echo in_array('Python Developer', $company_interests) ? 'checked' : ''; ?>> Python Developer
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="SEO" name="areas_of_interest[]" <?php echo in_array('SEO', $company_interests) ? 'checked' : ''; ?>> SEO
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Graphic Designer" name="areas_of_interest[]" <?php echo in_array('Graphic Designer', $company_interests) ? 'checked' : ''; ?>> Graphic Designer
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Digital Marketing" name="areas_of_interest[]" <?php echo in_array('Digital Marketing', $company_interests) ? 'checked' : ''; ?>> Digital Marketing
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Video Editing" name="areas_of_interest[]" <?php echo in_array('Video Editing', $company_interests) ? 'checked' : ''; ?>> Video Editing
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="ADMIN" name="areas_of_interest[]" <?php echo in_array('ADMIN', $company_interests) ? 'checked' : ''; ?>> ADMIN
              </label>
              <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="HR" name="areas_of_interest[]" <?php echo in_array('HR', $company_interests) ? 'checked' : ''; ?>> HR
              </label>
        
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Full Stack Developer" name="areas_of_interest[]" <?php echo in_array('Full Stack Developer', $company_interests) ? 'checked' : ''; ?>> Full Stack Developer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;" value="Frontend Developer" name="areas_of_interest[]" <?php echo in_array('Frontend Developer', $company_interests) ? 'checked' : ''; ?>> Frontend Developer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Backend Developer" name="areas_of_interest[]"
                           <?php echo in_array('Backend Developer', $company_interests) ? 'checked' : ''; ?>>
                    Backend Developer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Data Analyst" name="areas_of_interest[]"
                           <?php echo in_array('Data Analyst', $company_interests) ? 'checked' : ''; ?>>
                    Data Analyst
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Machine Learning / AI Engineer" name="areas_of_interest[]"
                           <?php echo in_array('Machine Learning / AI Engineer', $company_interests) ? 'checked' : ''; ?>>
                    Machine Learning / AI Engineer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="DevOps Engineer" name="areas_of_interest[]"
                           <?php echo in_array('DevOps Engineer', $company_interests) ? 'checked' : ''; ?>>
                    DevOps Engineer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Cloud Engineer (AWS / Azure / GCP)" name="areas_of_interest[]"
                           <?php echo in_array('Cloud Engineer (AWS / Azure / GCP)', $company_interests) ? 'checked' : ''; ?>>
                    Cloud Engineer (AWS / Azure / GCP)
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Software Tester / QA" name="areas_of_interest[]"
                           <?php echo in_array('Software Tester / QA', $company_interests) ? 'checked' : ''; ?>>
                    Software Tester / QA
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="UI/UX Designer" name="areas_of_interest[]"
                           <?php echo in_array('UI/UX Designer', $company_interests) ? 'checked' : ''; ?>>
                    UI/UX Designer
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Cybersecurity / Ethical Hacker" name="areas_of_interest[]"
                           <?php echo in_array('Cybersecurity / Ethical Hacker', $company_interests) ? 'checked' : ''; ?>>
                    Cybersecurity / Ethical Hacker
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Project Manager" name="areas_of_interest[]"
                           <?php echo in_array('Project Manager', $company_interests) ? 'checked' : ''; ?>>
                    Project Manager
                </label>
                
                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="Business Developer" name="areas_of_interest[]"
                           <?php echo in_array('Business Developer', $company_interests) ? 'checked' : ''; ?>>
                    Business Developer
                </label>
                  <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="CSR(Urdu)" name="areas_of_interest[]"
                           <?php echo in_array('CSR(Urdu)', $company_interests) ? 'checked' : ''; ?>>
                    CSR(Urdu)
                </label>

                <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;">
                    <input type="checkbox" style="width:22px; height:22px; margin-right:8px;"
                           value="CSR(English)" name="areas_of_interest[]"
                           <?php echo in_array('CSR(English)', $company_interests) ? 'checked' : ''; ?>>
                    CSR(English)
                </label>

              <label id="other-area-label" style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px; margin-bottom:0;">
                <input type="checkbox" id="other-area-checkbox" style="width:22px; height:22px; margin-right:8px;" value="Other" name="areas_of_interest[]" <?php echo in_array('Other', $company_interests) ? 'checked' : ''; ?>> Other
              </label>
              <input type="text" id="other-area-input" class="other-input form-control" name="areas_of_interest_other" placeholder="Please specify other areas" style="display:none; margin-left:0; flex-basis:100%; width:100%; margin-top:10px;" />
            </div>
          </div>
        </div>
        <div class="btn-container">
          <button type="submit" class="btn btn-primary">Save Information</button>
        </div>
      </form>
    </div>
  </main>
  <script>
    function validateAlphabets(input) {
      input.value = input.value.replace(/[^A-Za-z\s]/g, '');
    }

    function validateContactNo(input) {
      // Remove non-numeric characters
      input.value = input.value.replace(/[^0-9]/g, '');

      // Validate length
      if (input.value.length > 11) {
        input.value = input.value.slice(0, 11); // Trim to 11 digits
        showError(input, "Contact number should not exceed 11 digits");
      } else if (input.value.length < 7) {
        showError(input, "Number should be at least 7 digits");
      } else {
        clearError(input);
      }
    }

    document.addEventListener("DOMContentLoaded", function() {
      const otherCheckbox = document.getElementById('other-area-checkbox');
      const otherInput = document.getElementById('other-area-input');

      if (otherCheckbox && otherInput) {
        otherCheckbox.addEventListener('change', function() {
          if (this.checked) {
            otherInput.style.display = 'block';
            otherInput.required = true;
          } else {
            otherInput.style.display = 'none';
            otherInput.required = false;
            otherInput.value = '';
          }
        });
      }

      // Add contact number validation
      const contact = document.getElementById('contact');
      contact.addEventListener('input', () => validateContactNo(contact));

      const form = document.getElementById('companyForm');
      if (form) {
        form.addEventListener('submit', function(e) {
          if (otherCheckbox.checked && !otherInput.value.trim()) {
            e.preventDefault();
            alert('Please specify other recruitment areas');
            otherInput.focus();
            return false;
          }

          const logoInput = document.getElementById('logo');
          if (logoInput.files.length > 0) {
            const file = logoInput.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            const maxSize = 5 * 1024 * 1024;

            if (!validTypes.includes(file.type)) {
              e.preventDefault();
              alert('Only JPG, PNG images are allowed');
              return false;
            }

            if (file.size > maxSize) {
              e.preventDefault();
              alert('File size exceeds 5MB limit');
              return false;
            }
          }

          return true;
        });
      }

      const logoInput = document.getElementById('logo');
      const logoPreview = document.getElementById('logoPreview');

      logoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            logoPreview.src = e.target.result;
            logoPreview.style.display = 'block';
          }
          reader.readAsDataURL(file);
        }
      });
    });
  </script>
</body>

</html>