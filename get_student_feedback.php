<?php
session_start();
require_once 'assets/connection.php';

// Only admin can access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    http_response_code(403);
    exit();
}

$arid = $_GET['arid'] ?? '';
if (empty($arid)) {
    echo '<div class="alert alert-warning">No ARID provided.</div>';
    exit();
}

// Fetch student feedback answers
$sql = "SELECT q.question_text, a.answer_text
        FROM Company_Jobfair_Candidate_Answers a
        JOIN Company_Jobfair_Candidate_Questions q ON a.question_id = q.question_id
        WHERE a.arid_no = ?
        ORDER BY q.question_id";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $arid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-info">No feedback submitted for this student yet.</div>';
    exit();
}

echo '<table class="table table-bordered feedback-table">';
echo '<thead><tr><th>Question</th><th>Answer</th></tr></thead><tbody>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['question_text']) . '</td>';
    echo '<td>' . htmlspecialchars($row['answer_text']) . '</td>';
    echo '</tr>';
}
echo '</tbody></table>';
mysqli_stmt_close($stmt);
?>