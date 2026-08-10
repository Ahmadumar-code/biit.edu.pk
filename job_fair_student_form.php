<?php
session_start();
require_once 'assets/connection.php';

$arid_no = $_SESSION['arid_no'] ?? '';
$student = null;
if ($arid_no) {
    $result = mysqli_query($conn, "SELECT * FROM Student WHERE arid_no='$arid_no'");
    if ($result && mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
    }
}

// Fetch student interests if student is set
$student_interests = [];
if (isset($student)) {
    $interest_result = mysqli_query($conn, "SELECT fields_of_interest FROM Students_Interest WHERE arid_no='$arid_no' ORDER BY JFAY DESC LIMIT 1");
    if ($interest_result && mysqli_num_rows($interest_result) > 0) {
        $row = mysqli_fetch_assoc($interest_result);
        $student_interests = array_map('trim', explode(',', $row['fields_of_interest']));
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
        /* your existing CSS - keep as is */
        * { font-family: "Open Sans", sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        :root { --grey: #fff; --dark-grey: #8d8d8d; --light: #fff; --dark: #000; --green: #81d43a; --light-green: #e3ffcb; --blue: #1775f1; --light-blue: #d0e4ff; --dark-blue: #0c5fcd; --red: #fc3b56; --primary: #0c7347; }
        body { background: #f5f7fa; overflow-x: hidden; background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e7f1 100%); }
        nav { background: var(--light); height: 70px; display: flex; justify-content: center; align-items: center; padding: 0 20px; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        nav .profile img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; cursor: pointer; }
        h2 { color: var(--primary); font-weight: 700; font-size: 1.5rem; }
        main { max-width: 1200px; margin: 0 auto; padding: 20px; }
        main .title { text-align: center; font-size: 28px; font-weight: 700; margin: 20px 0 10px; color: var(--primary); }
        main .subtitle { text-align: center; font-size: 16px; color: #666; margin-bottom: 30px; }
        .content-data { background: var(--light); border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); padding: 30px; margin-bottom: 30px; }
        .content-data .head { display: flex; justify-content: center; align-items: center; margin-bottom: 24px; border-bottom: 2px solid var(--primary); padding-bottom: 15px; }
        .content-data .head h3 { font-size: 22px; font-weight: 600; color: var(--primary); }
        .row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
        .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        .form-control { width: 100%; padding: 12px 15px; font-size: 16px; border: 1px solid #ddd; border-radius: 6px; color: #333; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(12,115,71,0.1); outline: none; }
        .btn-container { display: flex; justify-content: center; margin-top: 25px; }
        .btn { padding: 12px 30px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer; border: none; }
        .btn-primary { background-color: var(--primary); color: white; }
        .btn-primary:hover { background-color: #0a5f3a; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(12,115,71,0.3); }
        .form-note { font-size: 14px; color: #666; margin-top: 5px; font-style: italic; }
        .file-container { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        .file-container input { flex: 1; margin-right: 10px; }
        .file-container img { max-width: 50px; border-radius: 4px; border: 1px solid #ddd; }
        @media screen and (max-width: 768px) { .col-md-6 { flex: 0 0 100%; max-width: 100%; } main .title { font-size: 24px; } .btn { padding: 10px 20px; font-size: 15px; } }
        .ui-datepicker { font-size: 14px; border-radius: 5px; border: 2px solid var(--primary); background-color: #fff; box-shadow: 0px 10px 20px rgba(0,0,0,0.2); }
        .ui-datepicker-header { background-color: var(--primary); color: #fff; padding: 5px; border-top-left-radius: 5px; border-top-right-radius: 5px; text-align: center; }
        .required:after { content: " *"; color: #e32; }
        .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 6px; font-weight: 500; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
<nav>
    <div class="profile">
        <a href="login_home.php" data-toggle="tooltip" title="Home"><img src="./assets/img/about/BIIT_logo.png" alt="BIIT Logo" style="width:40px; height:40px; border-radius:50%; object-fit:cover;" /></a>
    </div>
    <h2 class="text-center">Student Details</h2>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket fa-rotate-180" style="font-size:x-large;color: #0c7347; margin-left: 24px;"></i></a>
</nav>
<main>
    <h1 class="title">Personal Information</h1>
    <p class="subtitle">Please fill in all required fields to complete your personal information</p>

    <!-- Display session messages -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="content-data">
        <form action="assets/student_operations.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <label for="firstName" class="required">First Name</label>
                    <input type="text" name="firstName" id="firstName" class="form-control" required value="<?= isset($student) ? htmlspecialchars(explode(' ', $student['full_name'])[0]) : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="lastName" class="required">Last Name</label>
                    <input type="text" name="lastName" id="lastName" class="form-control" required value="<?= isset($student) ? htmlspecialchars(explode(' ', $student['full_name'])[1] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="fatherName" class="required">Father Name</label>
                    <input type="text" name="fatherName" id="fatherName" class="form-control" required value="<?= isset($student) ? htmlspecialchars($student['father_name'] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="contact" class="required">Contact No</label>
                    <input type="tel" name="contact" id="contact" class="form-control" required value="<?= isset($student) ? htmlspecialchars($student['phone_number'] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="degreeName" class="required">Degree Name</label>
                    <select name="degreeName" id="degreeName" required class="form-control">
                        <option value="" disabled <?= (!isset($student) || empty($student['degree_name'])) ? 'selected' : '' ?>>Select Degree</option>
                        <option value="BSCS(GC)" <?= (isset($student) && $student['degree_name'] == 'BSCS(GC)') ? 'selected' : '' ?>>BSCS(GC)</option>
                        <option value="BSCS(AI)" <?= (isset($student) && $student['degree_name'] == 'BSCS(AI)') ? 'selected' : '' ?>>BSCS(AI)</option>
                        <option value="BSCS(SE)" <?= (isset($student) && $student['degree_name'] == 'BSCS(SE)') ? 'selected' : '' ?>>BSCS(SE)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="mailingAddress" class="required">Mailing Address</label>
                    <input type="text" name="mailingAddress" id="mailingAddress" class="form-control" required value="<?= isset($student) ? htmlspecialchars($student['student_address'] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="birthDate">Date of Birth</label>
                    <input type="date" name="birthDate" id="birthDate" class="form-control" required value="<?= isset($student) ? htmlspecialchars($student['DOB'] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="cgpa" class="required">CGPA</label>
                    <input type="number" step="0.01" min="0" max="4" name="cgpa" id="cgpa" class="form-control" required value="<?= isset($student) ? htmlspecialchars($student['cgpa'] ?? '') : '' ?>" />
                </div>
                <div class="col-md-6">
                    <label for="applicantType" class="required">Applicant Type</label>
                    <select name="applicantType" id="applicantType" required class="form-control">
                        <option value="" disabled selected>Select Type</option>
                        <option value="student" <?= (isset($student) && $student['student_category'] == 'student') ? 'selected' : '' ?>>Student</option>
                        <option value="alumni" <?= (isset($student) && $student['student_category'] == 'alumni') ? 'selected' : '' ?>>Alumni</option>
                    </select>
                    <div id="semester-container" style="display:none; margin-top: 10px;">
                        <label for="semester" class="required">Semester</label>
                        <select name="semester" id="semester" class="form-control">
                            <option value="" disabled <?= (!isset($student) || empty($student['semester'])) ? 'selected' : '' ?>>Select Semester</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>" <?= (isset($student) && $student['semester'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="cv_image">CV Image</label>
                    <div class="file-container">
                        <input type="file" name="cv_image" id="cv_image" class="form-control" accept=".jpg,.jpeg,.png,.pdf"  required/>
                        <?php
                        if (!empty($student["CV"])) {
                            $cv = $student["CV"];
                            $ext = strtolower(pathinfo($cv, PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
                                if ($ext == 'pdf') {
                                    echo '<a href="'.htmlspecialchars($cv).'" target="_blank">View Uploaded CV (PDF)</a>';
                                } else {
                                    echo '<img src="'.htmlspecialchars($cv).'" style="width:50px; margin-top:8px;">';
                                }
                            } else {
                                echo '<p>Uploaded file format not supported</p>';
                            }
                        } else {
                            echo '<p>No CV uploaded yet</p>';
                        }
                        ?>
                    </div>
                    <div class="form-note">Max 5MB file allowed (JPG, PNG, PDF)</div>
                </div>
                <div class="col-md-12" style="margin-top:10px;">
                    <label><h2>Area(s) of Interest</h2></label>
                    <div style="display:flex; flex-wrap:wrap; gap:20px;">
                        <!-- All your checkboxes remain unchanged -->
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="iOS Development" name="areas_of_interest[]" <?= in_array('iOS Development', $student_interests) ? 'checked' : '' ?>> iOS Development</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Flutter" name="areas_of_interest[]" <?= in_array('Flutter', $student_interests) ? 'checked' : '' ?>> Flutter</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Database Development" name="areas_of_interest[]" <?= in_array('Database Development', $student_interests) ? 'checked' : '' ?>> Database Development</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Web Development (ASP .Net)" name="areas_of_interest[]" <?= in_array('Web Development (ASP .Net)', $student_interests) ? 'checked' : '' ?>> Web Development (ASP .Net)</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Android Development" name="areas_of_interest[]" <?= in_array('Android Development', $student_interests) ? 'checked' : '' ?>> Android Development</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="React Native" name="areas_of_interest[]" <?= in_array('React Native', $student_interests) ? 'checked' : '' ?>> React Native</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="React JS" name="areas_of_interest[]" <?= in_array('React JS', $student_interests) ? 'checked' : '' ?>> React JS</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Mobile Applications" name="areas_of_interest[]" <?= in_array('Mobile Applications', $student_interests) ? 'checked' : '' ?>> Mobile Applications</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Freelancing" name="areas_of_interest[]" <?= in_array('Freelancing', $student_interests) ? 'checked' : '' ?>> Freelancing</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Teaching" name="areas_of_interest[]" <?= in_array('Teaching', $student_interests) ? 'checked' : '' ?>> Teaching</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Python Developer" name="areas_of_interest[]" <?= in_array('Python Developer', $student_interests) ? 'checked' : '' ?>> Python Developer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="SEO" name="areas_of_interest[]" <?= in_array('SEO', $student_interests) ? 'checked' : '' ?>> SEO</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Graphic Designer" name="areas_of_interest[]" <?= in_array('Graphic Designer', $student_interests) ? 'checked' : '' ?>> Graphic Designer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Digital Marketing" name="areas_of_interest[]" <?= in_array('Digital Marketing', $student_interests) ? 'checked' : '' ?>> Digital Marketing</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Video Editing" name="areas_of_interest[]" <?= in_array('Video Editing', $student_interests) ? 'checked' : '' ?>> Video Editing</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="ADMIN" name="areas_of_interest[]" <?= in_array('ADMIN', $student_interests) ? 'checked' : '' ?>> ADMIN</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="HR" name="areas_of_interest[]" <?= in_array('HR', $student_interests) ? 'checked' : '' ?>> HR</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Full Stack Developer" name="areas_of_interest[]" <?= in_array('Full Stack Developer', $student_interests) ? 'checked' : '' ?>> Full Stack Developer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Frontend Developer" name="areas_of_interest[]" <?= in_array('Frontend Developer', $student_interests) ? 'checked' : '' ?>> Frontend Developer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Backend Developer" name="areas_of_interest[]" <?= in_array('Backend Developer', $student_interests) ? 'checked' : '' ?>> Backend Developer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Data Analyst" name="areas_of_interest[]" <?= in_array('Data Analyst', $student_interests) ? 'checked' : '' ?>> Data Analyst</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Machine Learning / AI Engineer" name="areas_of_interest[]" <?= in_array('Machine Learning / AI Engineer', $student_interests) ? 'checked' : '' ?>> Machine Learning / AI Engineer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="DevOps Engineer" name="areas_of_interest[]" <?= in_array('DevOps Engineer', $student_interests) ? 'checked' : '' ?>> DevOps Engineer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Cloud Engineer (AWS / Azure / GCP)" name="areas_of_interest[]" <?= in_array('Cloud Engineer (AWS / Azure / GCP)', $student_interests) ? 'checked' : '' ?>> Cloud Engineer (AWS / Azure / GCP)</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Software Tester / QA" name="areas_of_interest[]" <?= in_array('Software Tester / QA', $student_interests) ? 'checked' : '' ?>> Software Tester / QA</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="UI/UX Designer" name="areas_of_interest[]" <?= in_array('UI/UX Designer', $student_interests) ? 'checked' : '' ?>> UI/UX Designer</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Cybersecurity / Ethical Hacker" name="areas_of_interest[]" <?= in_array('Cybersecurity / Ethical Hacker', $student_interests) ? 'checked' : '' ?>> Cybersecurity / Ethical Hacker</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Project Manager" name="areas_of_interest[]" <?= in_array('Project Manager', $student_interests) ? 'checked' : '' ?>> Project Manager</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="Business Developer" name="areas_of_interest[]" <?= in_array('Business Developer', $student_interests) ? 'checked' : '' ?>> Business Developer</label>
                         <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="CDR(Urdu)" name="areas_of_interest[]" <?= in_array('CDR(Urdu)', $student_interests) ? 'checked' : '' ?>> CSR(Urdu)</label>
                        <label style="font-weight:500; display:inline-flex; align-items:center; flex-basis:48%; min-width:180px;"><input type="checkbox" value="CSR(English)" name="areas_of_interest[]" <?= in_array('CSR(English)', $student_interests) ? 'checked' : '' ?>> CSR(English)</label>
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
    // Your existing JS functions (validateAlphabets, validateContactNo, etc.) remain as is
    function validateAlphabets(input) { input.value = input.value.replace(/[^A-Za-z\s]/g, ''); }
    function validateContactNo(input) {
        input.value = input.value.replace(/[^0-9]/g, '');
        if (input.value.length > 11) input.value = input.value.slice(0, 11);
    }
    function isValidDate(date) {
        const pattern = /^\d{4}-\d{2}-\d{2}$/;
        if (!pattern.test(date)) return false;
        const parts = date.split("-");
        const year = parseInt(parts[0]), month = parseInt(parts[1]), day = parseInt(parts[2]);
        const monthLength = [31,28,31,30,31,30,31,31,30,31,30,31];
        if (year % 400 === 0 || (year % 100 !== 0 && year % 4 === 0)) monthLength[1] = 29;
        return year >= 1000 && year <= 3000 && month >= 1 && month <= 12 && day > 0 && day <= monthLength[month-1];
    }
    function calculateAge(dateString) {
        const today = new Date();
        const birthDate = new Date(dateString);
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
        return age;
    }
    function validateDate() {
        const field = document.getElementById('birthDate');
        const value = field.value;
        if (value) {
            if (!isValidDate(value)) field.setCustomValidity('Invalid date format. Use YYYY-MM-DD');
            else {
                const age = calculateAge(value);
                field.setCustomValidity(age < 17 || age > 100 ? 'Age must be between 17 and 100 years' : '');
            }
        }
    }
    $(function() {
        $("#birthDate").datepicker({ dateFormat: "yy-mm-dd", changeYear: true, changeMonth: true, yearRange: "c-100:c", maxDate: new Date() });
    });
    document.addEventListener("DOMContentLoaded", function() {
        ['firstName', 'lastName', 'fatherName'].forEach(id => {
            const input = document.getElementById(id);
            if(input) input.addEventListener('input', () => validateAlphabets(input));
        });
        const contact = document.getElementById('contact');
        if(contact) contact.addEventListener('input', () => validateContactNo(contact));

        const applicantType = document.getElementById('applicantType');
        const semesterContainer = document.getElementById('semester-container');
        const semesterSelect = document.getElementById('semester');
        if(applicantType && semesterContainer && semesterSelect) {
            applicantType.addEventListener('change', function() {
                if (this.value === 'student') {
                    semesterContainer.style.display = 'block';
                    semesterSelect.setAttribute('required', 'required');
                } else {
                    semesterContainer.style.display = 'none';
                    semesterSelect.removeAttribute('required');
                }
            });
            // trigger on load to set initial state
            if(applicantType.value === 'student') {
                semesterContainer.style.display = 'block';
                semesterSelect.setAttribute('required', 'required');
            } else {
                semesterContainer.style.display = 'none';
                semesterSelect.removeAttribute('required');
            }
        }
    });
</script>
</body>
</html>