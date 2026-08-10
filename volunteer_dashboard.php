<?php
session_start();
require_once 'assets/connection.php';

// Error reporting ON for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check login + role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'volunteer') {
    header("Location: studentlogin.php");
    exit();
}

$arid_no = $_SESSION['arid_no'];
$volunteer_name = '';

// Get volunteer name from Student table
$name_query = "SELECT full_name FROM Student WHERE arid_no = '$arid_no'";
$name_result = mysqli_query($conn, $name_query);
if (!$name_result) {
    die("DB Error (Student name): " . mysqli_error($conn));
}
if ($name_row = mysqli_fetch_assoc($name_result)) {
    $volunteer_name = $name_row['full_name'];
}

// Get assigned company and booth info
$company_query = "SELECT u.company_name, c.`booth-info` 
                  FROM user u 
                  LEFT JOIN Company c ON u.company_name = c.company_name 
                  WHERE u.user_id = '$arid_no'";
$company_result = mysqli_query($conn, $company_query);
if (!$company_result) {
    die("DB Error (company query): " . mysqli_error($conn));
}

$assigned_company = '';
$booth_info = '';
if ($company_row = mysqli_fetch_assoc($company_result)) {
    $assigned_company = $company_row['company_name'];
    $booth_info = $company_row['booth-info'];
}

// No company assigned check
if (empty($assigned_company)) {
    $popup_message = "You are not assigned to any company yet. Please contact admin.";
    $popup_type = "error";
    $show_popup = true;
} else {
    $show_popup = false;
}

// Handle Conduct Interview button
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['conduct_interview'])) {
    $student_arid = mysqli_real_escape_string($conn, $_POST['student_arid']);
    
    $check_sql = "SELECT id FROM volunteer_conducted_interviews 
                  WHERE volunteer_arid_no = '$arid_no' 
                  AND student_arid_no = '$student_arid' 
                  AND company_name = '$assigned_company'";
    $check_result = mysqli_query($conn, $check_sql);
    if (!$check_result) {
        die("DB Error (check interview): " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($check_result) == 0) {
        $insert_sql = "INSERT INTO volunteer_conducted_interviews (volunteer_arid_no, student_arid_no, company_name) 
                       VALUES ('$arid_no', '$student_arid', '$assigned_company')";
        if (!mysqli_query($conn, $insert_sql)) {
            die("DB Error (insert interview): " . mysqli_error($conn));
        }
        $popup_message = "Interview recorded successfully!";
        $popup_type = "success";
        $show_popup = true;
    }
    // Refresh page to avoid resubmission
    header("Location: volunteer_dashboard.php");
    exit();
}

// Fetch company interests and matching students
$company_interests = '';
$matching_students = [];

if (!empty($assigned_company)) {
    // Get company interests from Company_Interest
    $ci_sql = "SELECT fields_of_interest FROM Company_Interest WHERE company_name = '$assigned_company'";
    $ci_result = mysqli_query($conn, $ci_sql);
    if (!$ci_result) {
        die("DB Error (company interests): " . mysqli_error($conn));
    }
    if ($ci_row = mysqli_fetch_assoc($ci_result)) {
        $company_interests = $ci_row['fields_of_interest'];
    }
    
    if (!empty($company_interests)) {
        $interests_array = array_map('trim', explode(',', $company_interests));
        $like_parts = [];
        foreach ($interests_array as $interest) {
            $escaped = mysqli_real_escape_string($conn, $interest);
            $like_parts[] = "si.fields_of_interest LIKE '%$escaped%'";
        }
        $where_clause = implode(' OR ', $like_parts);
        
        // Fetch students with matching interests
        $students_sql = "SELECT DISTINCT s.arid_no, s.full_name, s.degree_name, s.cgpa, s.student_email
                         FROM Student s
                         JOIN Students_Interest si ON s.arid_no = si.arid_no
                         WHERE $where_clause
                         GROUP BY s.arid_no";
        $students_result = mysqli_query($conn, $students_sql);
        if (!$students_result) {
            die("DB Error (students): " . mysqli_error($conn));
        }
        
        while ($row = mysqli_fetch_assoc($students_result)) {
            // Check if already conducted
            $check = mysqli_query($conn, 
                "SELECT id FROM volunteer_conducted_interviews 
                 WHERE volunteer_arid_no = '$arid_no' 
                 AND student_arid_no = '{$row['arid_no']}' 
                 AND company_name = '$assigned_company'"
            );
            $row['already_conducted'] = ($check && mysqli_num_rows($check) > 0);
            $matching_students[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Dashboard - BIIT Job Fair</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background-color: #f8f9fa; }
        .dashboard-container { margin-top: 100px; margin-bottom: 40px; }
        .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card-header { 
            background-color: #0c7347; 
            color: white; 
            border-radius: 10px 10px 0 0 !important; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 15px 20px;
        }
        .btn-conduct { background-color: #0c7347; color: white; border: none; }
        .btn-conduct:hover { background-color: #095d36; color: white; }
        .btn-conducted { background-color: #6c757d; color: white; border: none; cursor: not-allowed; }
        .interest-badge { background-color: #e9f5ef; color: #0c7347; padding: 5px 10px; border-radius: 20px; margin: 2px; display: inline-block; }
        .booth-info { font-weight: bold; color: #0c7347; }

        /* Popup Styles */
        .popup-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center;
            z-index: 9999;
        }
        .popup-box {
            background: #fff; width: 350px; padding: 20px; border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); text-align: center;
        }
        .popup-box.success h3 { color: #28a745; }
        .popup-box.error h3 { color: #e74c3c; }
        .popup-box p { margin: 15px 0; color: #333; }
        .popup-box button { background: #0c7347; border: none; color: white; padding: 8px 18px; border-radius: 5px; cursor: pointer; }
        .popup-box.error button { background: #e74c3c; }
        
        /* Search box */
        .search-box input {
            border-radius: 30px;
            padding: 8px 15px;
            border: none;
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .search-box input::placeholder {
            color: rgba(255,255,255,0.8);
        }
        .search-box input:focus {
            outline: none;
            background: white;
            color: #333;
        }
        
         h5 { font-weight: bold;
    color: #fff; }
    </style>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/navbar.php'; ?>

    <div class="container dashboard-container">
        <div class="row">
            <div class="col-md-12">
                <h2>Welcome <?php echo htmlspecialchars($volunteer_name ?: $arid_no); ?></h2>
                <hr>
            </div>
        </div>

        <?php if (!empty($assigned_company)): ?>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Assigned Company: <?php echo htmlspecialchars($assigned_company); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Booth Info:</strong> 
                                <span class="booth-info"><?php echo htmlspecialchars($booth_info ?: 'Not available'); ?></span>
                            </div>
                            <div class="col-md-6">
                                <strong>Company Interests:</strong><br>
                                <?php if (!empty($company_interests)): ?>
                                    <?php foreach (explode(',', $company_interests) as $interest): ?>
                                        <span class="interest-badge"><?php echo htmlspecialchars(trim($interest)); ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">No interests specified.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Students Matching Company Interests</h5>
                        <!-- Search Box -->
                        <div class="search-box" style="width: 260px;">
                            <input type="text" id="studentSearch" class="form-control form-control-sm" placeholder="🔍 Search by name, ARID, degree...">
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($matching_students)): ?>
                            <p class="text-muted">No matching students found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover" id="studentsTable">
                                    <thead>
                                        <tr>
                                            <th>ARID No</th>
                                            <th>Full Name</th>
                                            <th>Degree</th>
                                            <th>CGPA</th>
                                            <th>Email</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($matching_students as $student): ?>
                                            <tr class="student-row">
                                                <td class="arid"><?php echo htmlspecialchars($student['arid_no']); ?></td>
                                                <td class="name"><?php echo htmlspecialchars($student['full_name']); ?></td>
                                                <td class="degree"><?php echo htmlspecialchars($student['degree_name'] ?: 'N/A'); ?></td>
                                                <td class="cgpa"><?php echo htmlspecialchars($student['cgpa'] ?: 'N/A'); ?></td>
                                                <td class="email"><?php echo htmlspecialchars($student['student_email']); ?></td>
                                                <td>
                                                    <?php if ($student['already_conducted']): ?>
                                                        <button class="btn btn-conducted btn-sm" disabled>Already Conducted</button>
                                                    <?php else: ?>
                                                        <form method="POST" onsubmit="return confirm('Record interview for <?php echo addslashes($student['full_name']); ?>?');">
                                                            <input type="hidden" name="student_arid" value="<?php echo htmlspecialchars($student['arid_no']); ?>">
                                                            <button type="submit" name="conduct_interview" class="btn btn-conduct btn-sm">Conduct Interview</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="noResults" style="display: none;" class="text-muted text-center py-3">No matching students found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>

    <?php if (isset($show_popup) && $show_popup): ?>
    <div class="popup-overlay" id="popup">
        <div class="popup-box <?php echo $popup_type; ?>">
            <h3><?php echo ucfirst($popup_type); ?></h3>
            <p><?php echo htmlspecialchars($popup_message); ?></p>
            <button onclick="document.getElementById('popup').style.display='none'">OK</button>
        </div>
    </div>
    <?php endif; ?>

    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    
    <!-- Search Functionality -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('studentSearch');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll('#studentsTable tbody .student-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const arid = row.querySelector('.arid')?.textContent.toLowerCase() || '';
                    const name = row.querySelector('.name')?.textContent.toLowerCase() || '';
                    const degree = row.querySelector('.degree')?.textContent.toLowerCase() || '';
                    const cgpa = row.querySelector('.cgpa')?.textContent.toLowerCase() || '';
                    const email = row.querySelector('.email')?.textContent.toLowerCase() || '';
                    
                    const text = arid + ' ' + name + ' ' + degree + ' ' + cgpa + ' ' + email;
                    
                    if (text.includes(filter)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                const noResultsDiv = document.getElementById('noResults');
                if (noResultsDiv) {
                    noResultsDiv.style.display = (visibleCount === 0 && rows.length > 0) ? 'block' : 'none';
                }
            });
        }
    });
    </script>
</body>
</html>