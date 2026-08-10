<?php
session_start();
require_once 'assets/connection.php';

// Restrict access to Admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: studentlogin.php");
    exit();
}

$admin_name = $_SESSION['user_id'] ?? 'Administrator';

// Stats queries (same as before)
$count_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Company"))['total'] ?? 0;
$count_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Student"))['total'] ?? 0;
$count_interviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Interview_Tracking WHERE interview_status = 'Conducted'"))['total'] ?? 0;
$count_volunteers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM user WHERE user_role = 'volunteer'"))['total'] ?? 0;

// Fetch all companies
$companies_result = mysqli_query($conn, "
    SELECT company_name, company_email, company_contact_number, `booth-info`, isFormFilled
    FROM Company ORDER BY company_name
");

// Fetch all students
$students_result = mysqli_query($conn, "
    SELECT arid_no, full_name, student_email, degree_name, cgpa, student_category
    FROM Student ORDER BY arid_no
");

// Fetch all conducted interviews (combined from both Interview_Tracking and volunteer_conducted_interviews)
$interviews_sql = "
    SELECT 
        'company' AS source,
        it.company_name,
        it.arid_no,
        it.interview_date AS conducted_at,
        s.full_name AS student_name,
        c.company_name AS company_display
    FROM Interview_Tracking it
    JOIN Student s ON it.arid_no = s.arid_no
    JOIN Company c ON it.company_name = c.company_name
    WHERE it.interview_status = 'Conducted'
    UNION
    SELECT 
        'volunteer' AS source,
        v.company_name,
        v.student_arid_no AS arid_no,
        v.conducted_at,
        s.full_name AS student_name,
        c.company_name AS company_display
    FROM volunteer_conducted_interviews v
    JOIN Student s ON v.student_arid_no = s.arid_no
    JOIN Company c ON v.company_name = c.company_name
    ORDER BY conducted_at DESC
";
$interviews_result = mysqli_query($conn, $interviews_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BIIT Job Fair</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Same existing styles + additions for modal */
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7fc; }
        
        .sidebar {
            position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
            background: linear-gradient(180deg, #0a5c36 0%, #0c7347 100%);
            color: white; padding: 20px 0; box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            transition: all 0.3s; z-index: 1000;
        }
        .sidebar .logo { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar .logo h4 { font-weight: 700; margin: 0; color: white; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8); padding: 12px 20px; margin: 4px 12px;
            border-radius: 10px; font-weight: 500; transition: all 0.2s; cursor: pointer;
        }
        .sidebar .nav-link i { width: 24px; margin-right: 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.15); color: white; }
        
        .main-content { margin-left: 260px; padding: 20px 30px; min-height: 100vh; }
        
        .top-navbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; padding: 15px 0; border-bottom: 1px solid #e0e7ed;
        }
        .page-title h2 { font-weight: 700; color: #1e293b; margin: 0; }
        .admin-profile { display: flex; align-items: center; gap: 15px; }
        .admin-profile span { font-weight: 600; color: #334155; }
        .admin-profile img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; }
        
        .stat-card {
            background: white; border-radius: 16px; padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid #edf2f7;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.05); }
        .stat-icon {
            width: 55px; height: 55px; background: #e8f3ee; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: #0c7347; font-size: 26px; margin-bottom: 15px;
        }
        .stat-card h3 { font-size: 32px; font-weight: 700; margin: 0; color: #0f172a; }
        .stat-card p { color: #64748b; margin: 5px 0 0; font-weight: 500; }
        
        .export-card {
            background: white; border-radius: 20px; padding: 30px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.03); border: 1px solid #eef2f6;
        }
        .btn-export {
            padding: 14px 28px; border-radius: 14px; font-weight: 600; font-size: 16px;
            transition: all 0.2s; border: none;
        }
        .btn-export i { margin-right: 10px; }
        .btn-export-success { background: #0c7347; color: white; }
        .btn-export-success:hover { background: #095d36; color: white; }
        .btn-export-primary { background: #2563eb; color: white; }
        .btn-export-primary:hover { background: #1d4ed8; color: white; }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        .table-card {
            background: white; border-radius: 20px; padding: 20px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.03); border: 1px solid #eef2f6;
            margin-top: 30px;
        }
        .table-container { max-height: 500px; overflow-y: auto; }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar .logo h4, .sidebar .nav-link span { display: none; }
            .sidebar .nav-link i { margin-right: 0; font-size: 22px; }
            .sidebar .nav-link { text-align: center; padding: 15px 0; }
            .main-content { margin-left: 80px; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 15px; }
            .top-navbar { flex-direction: column; align-items: start; gap: 15px; }
        }
        
        /* Modal table styles */
        .feedback-table th { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo"><h4>BIIT Admin</h4></div>
        <nav class="nav flex-column">
            <a class="nav-link active" data-tab="dashboard"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a class="nav-link" data-tab="companies"><i class="fas fa-building"></i> <span>Companies</span></a>
            <a class="nav-link" data-tab="students"><i class="fas fa-user-graduate"></i> <span>Students</span></a>
            <a class="nav-link" data-tab="interviews"><i class="fas fa-calendar-check"></i> <span>Interviews</span></a>
            <a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-navbar">
            <div class="page-title">
                <h2 id="tabTitle">Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($admin_name); ?></p>
            </div>
            <div class="admin-profile">
                <span><?php echo htmlspecialchars($admin_name); ?></span>
                <img src="assets/img/about/BIIT_logo.png" alt="Admin">
            </div>
        </div>

        <!-- ========== DASHBOARD PANEL ========== -->
        <div id="panel-dashboard" class="tab-panel active">
            <!-- Stats Cards Row -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-building"></i></div>
                        <h3><?php echo $count_companies; ?></h3>
                        <p>Total Companies</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                        <h3><?php echo $count_students; ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                        <h3><?php echo $count_interviews; ?></h3>
                        <p>Interviews Conducted</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                        <h3><?php echo $count_volunteers; ?></h3>
                        <p>Volunteers</p>
                    </div>
                </div>
            </div>

            <!-- Export Section -->
            <div class="export-card">
                <div class="d-flex align-items-center mb-4">
                    <i class="fas fa-download fa-2x me-3" style="color: #0c7347;"></i>
                    <h4 class="mb-0 fw-bold">Export Data</h4>
                </div>
                <p class="text-secondary mb-4">Download complete records of companies and students in CSV format.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="export_companies.php" class="btn btn-export btn-export-success">
                        <i class="fas fa-building"></i> Export Companies Data
                    </a>
                    <a href="export_students.php" class="btn btn-export btn-export-primary">
                        <i class="fas fa-user-graduate"></i> Export Students Data
                    </a>
                </div>
            </div>

            <!-- Recent Interview Records (summary) -->
            <div class="table-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-clock me-2" style="color: #0c7347;"></i>Recent Interview Records</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Student</th><th>Company</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent = mysqli_query($conn, "
                                SELECT s.full_name AS student_name, c.company_name, it.interview_date
                                FROM Interview_Tracking it
                                JOIN Student s ON it.arid_no = s.arid_no
                                JOIN Company c ON it.company_name = c.company_name
                                WHERE it.interview_status = 'Conducted'
                                ORDER BY it.interview_date DESC LIMIT 5
                            ");
                            while($rec = mysqli_fetch_assoc($recent)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rec['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($rec['company_name']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($rec['interview_date'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========== COMPANIES PANEL ========== -->
        <div id="panel-companies" class="tab-panel">
            <div class="table-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-building me-2" style="color: #0c7347;"></i>All Registered Companies</h5>
                    <a href="export_companies.php" class="btn btn-sm btn-success"><i class="fas fa-download"></i> Export</a>
                </div>
                <div class="table-container">
                    <table class="table table-hover align-middle">
                        <thead class="table-light sticky-top">
                            <tr><th>Company Name</th><th>Email</th><th>Contact</th><th>Booth Info</th><th>Form Filled</th></tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($companies_result) > 0): ?>
                                <?php while($comp = mysqli_fetch_assoc($companies_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($comp['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($comp['company_email']); ?></td>
                                    <td><?php echo htmlspecialchars($comp['company_contact_number'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($comp['booth-info'] ?? 'N/A'); ?></td>
                                    <td><span class="badge <?php echo $comp['isFormFilled'] ? 'bg-success' : 'bg-warning text-dark'; ?>"><?php echo $comp['isFormFilled'] ? 'Yes' : 'No'; ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No companies registered yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========== STUDENTS PANEL ========== -->
        <div id="panel-students" class="tab-panel">
            <div class="table-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-user-graduate me-2" style="color: #0c7347;"></i>All Registered Students</h5>
                    <a href="export_students.php" class="btn btn-sm btn-primary"><i class="fas fa-download"></i> Export</a>
                </div>
                <div class="table-container">
                    <table class="table table-hover align-middle">
                        <thead class="table-light sticky-top">
                            <tr><th>ARID No</th><th>Full Name</th><th>Email</th><th>Degree</th><th>CGPA</th><th>Category</th></tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($students_result) > 0): ?>
                                <?php while($stu = mysqli_fetch_assoc($students_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($stu['arid_no']); ?></td>
                                    <td><?php echo htmlspecialchars($stu['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($stu['student_email']); ?></td>
                                    <td><?php echo htmlspecialchars($stu['degree_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($stu['cgpa'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars(ucfirst($stu['student_category'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No students registered yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========== INTERVIEWS PANEL ==========
        <div id="panel-interviews" class="tab-panel">
            <div class="table-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-calendar-check me-2" style="color: #0c7347;"></i>All Conducted Interviews</h5>
                <div class="table-container">
                    <table class="table table-hover align-middle">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Student Name</th>
                                <th>ARID No</th>
                                <th>Company</th>
                                <th>Interview Date</th>
                                <th>Source</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($interviews_result) > 0): ?>
                                <?php while($intv = mysqli_fetch_assoc($interviews_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($intv['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($intv['arid_no']); ?></td>
                                    <td><?php echo htmlspecialchars($intv['company_display']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($intv['conducted_at'])); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo ucfirst($intv['source']); ?></span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary view-feedback-btn"
                                                data-arid="<?php echo htmlspecialchars($intv['arid_no']); ?>"
                                                data-student="<?php echo htmlspecialchars($intv['student_name']); ?>"
                                                data-bs-toggle="modal" data-bs-target="#feedbackModal">
                                            <i class="fas fa-eye"></i> View Feedback
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No interviews conducted yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> -->


        <!-- ========== INTERVIEWS PANEL ========== -->
<div id="panel-interviews" class="tab-panel">
    <!-- Company Conducted Interviews -->
    <div class="table-card mb-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-building me-2" style="color: #0c7347;"></i>Company Conducted Interviews</h5>
        <div class="table-container">
            <table class="table table-hover align-middle">
                <thead class="table-light sticky-top">
                    <tr>
                        <th>Student Name</th>
                        <th>ARID No</th>
                        <th>Company</th>
                        <th>Interview Date</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $company_interviews = mysqli_query($conn, "
                        SELECT it.company_name, it.arid_no, it.interview_date AS conducted_at,
                               s.full_name AS student_name, c.company_name AS company_display
                        FROM Interview_Tracking it
                        JOIN Student s ON it.arid_no = s.arid_no
                        JOIN Company c ON it.company_name = c.company_name
                        WHERE it.interview_status = 'Conducted'
                        ORDER BY it.interview_date DESC
                    ");
                    if (mysqli_num_rows($company_interviews) > 0):
                        while($intv = mysqli_fetch_assoc($company_interviews)):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($intv['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($intv['arid_no']); ?></td>
                        <td><?php echo htmlspecialchars($intv['company_display']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($intv['conducted_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary view-feedback-btn"
                                    data-arid="<?php echo htmlspecialchars($intv['arid_no']); ?>"
                                    data-student="<?php echo htmlspecialchars($intv['student_name']); ?>"
                                    data-bs-toggle="modal" data-bs-target="#feedbackModal">
                                <i class="fas fa-eye"></i> View Feedback
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No company conducted interviews yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Volunteer Conducted Interviews -->
    <div class="table-card">
        <h5 class="fw-bold mb-3"><i class="fas fa-user-tie me-2" style="color: #0c7347;"></i>Volunteer Conducted Interviews</h5>
        <div class="table-container">
            <table class="table table-hover align-middle">
                <thead class="table-light sticky-top">
                    <tr>
                        <th>Student Name</th>
                        <th>ARID No</th>
                        <th>Company</th>
                        <th>Volunteer ARID</th>
                        <th>Interview Date</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $volunteer_interviews = mysqli_query($conn, "
                        SELECT v.volunteer_arid_no, v.student_arid_no AS arid_no, v.company_name, v.conducted_at,
                               s.full_name AS student_name, c.company_name AS company_display
                        FROM volunteer_conducted_interviews v
                        JOIN Student s ON v.student_arid_no = s.arid_no
                        JOIN Company c ON v.company_name = c.company_name
                        ORDER BY v.conducted_at DESC
                    ");
                    if (mysqli_num_rows($volunteer_interviews) > 0):
                        while($intv = mysqli_fetch_assoc($volunteer_interviews)):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($intv['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($intv['arid_no']); ?></td>
                        <td><?php echo htmlspecialchars($intv['company_display']); ?></td>
                        <td><?php echo htmlspecialchars($intv['volunteer_arid_no']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($intv['conducted_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary view-feedback-btn"
                                    data-arid="<?php echo htmlspecialchars($intv['arid_no']); ?>"
                                    data-student="<?php echo htmlspecialchars($intv['student_name']); ?>"
                                    data-bs-toggle="modal" data-bs-target="#feedbackModal">
                                <i class="fas fa-eye"></i> View Feedback
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No volunteer conducted interviews yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-clipboard-list me-2"></i>Candidate Feedback - <span id="modalStudentName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="feedbackModalBody">
                    <div class="text-center py-4">Loading feedback...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching
            const navLinks = document.querySelectorAll('.sidebar .nav-link[data-tab]');
            const panels = {
                dashboard: document.getElementById('panel-dashboard'),
                companies: document.getElementById('panel-companies'),
                students: document.getElementById('panel-students'),
                interviews: document.getElementById('panel-interviews')
            };
            const tabTitle = document.getElementById('tabTitle');
            const titles = { dashboard: 'Dashboard', companies: 'Companies', students: 'Students', interviews: 'Interviews' };

            function switchTab(tabId) {
                Object.values(panels).forEach(p => p?.classList.remove('active'));
                if (panels[tabId]) panels[tabId].classList.add('active');
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.dataset.tab === tabId) link.classList.add('active');
                });
                tabTitle.textContent = titles[tabId] || 'Dashboard';
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = this.dataset.tab;
                    if (tab) switchTab(tab);
                });
            });

            // Feedback Modal Logic
            const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            const modalBody = document.getElementById('feedbackModalBody');
            const modalStudentSpan = document.getElementById('modalStudentName');

            document.querySelectorAll('.view-feedback-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const arid = this.dataset.arid;
                    const studentName = this.dataset.student;
                    modalStudentSpan.textContent = studentName + ' (' + arid + ')';
                    
                    // Fetch feedback via AJAX
                    modalBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-success" role="status"></div></div>';
                    
                    fetch('get_student_feedback.php?arid=' + encodeURIComponent(arid))
                        .then(response => response.text())
                        .then(html => { modalBody.innerHTML = html; })
                        .catch(err => { modalBody.innerHTML = '<div class="alert alert-danger">Failed to load feedback.</div>'; });
                });
            });
        });
    </script>
</body>
</html>