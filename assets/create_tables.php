<?php
// Include the database connection
require_once 'connection.php';

// User table
$user_table = "CREATE TABLE IF NOT EXISTS user(
    user_id VARCHAR(30) PRIMARY KEY,
    user_password VARCHAR(40),
    user_role ENUM('Student', 'Company', 'Admin') DEFAULT 'Admin'
)";
mysqli_query($conn, $user_table);

// Student table
$student_table = "CREATE TABLE IF NOT EXISTS Student(
    arid_no VARCHAR(30) PRIMARY KEY,
    student_email VARCHAR(50) UNIQUE,
    full_name VARCHAR(100), 
    father_name VARCHAR(40),
    degree_name VARCHAR(30),
    DOB DATE,
    CV VARCHAR(300),
    phone_number VARCHAR(20),
    student_address TEXT,
    cgpa DECIMAL(3,2),
    semester INT,
    is_enrolled BOOLEAN DEFAULT FALSE,
    student_category ENUM ('student','alumni') DEFAULT 'student',
    FOREIGN KEY (arid_no) REFERENCES user(user_id) ON DELETE CASCADE
)";
mysqli_query($conn, $student_table);

// Company table
$company_table = "CREATE TABLE IF NOT EXISTS Company(
    company_name VARCHAR(50) PRIMARY KEY,
    company_email VARCHAR(50),
    company_address TEXT,
    company_contact_number VARCHAR(15),
    website_url VARCHAR(100),
    company_logo VARCHAR(300), 
    no_of_interviewers INT, 
    time_slot VARCHAR(30),
    available_positions NUMERIC(2,0), 
    FOREIGN KEY (company_name) REFERENCES user(user_id) ON DELETE CASCADE
)";
mysqli_query($conn, $company_table);

// Student Interest table
$student_interest_table = "CREATE TABLE IF NOT EXISTS Students_Interest(
    arid_no VARCHAR(30),
    fields_of_interest VARCHAR(300),
    JFAY DATE,
    FOREIGN KEY (arid_no) REFERENCES Student(arid_no) ON DELETE CASCADE
)";
mysqli_query($conn, $student_interest_table);

// Company Interest table
$company_interest_table = "CREATE TABLE IF NOT EXISTS Company_Interest(
    company_name VARCHAR(50),
    fields_of_interest VARCHAR(300),
    JFAY DATE,
    FOREIGN KEY (company_name) REFERENCES Company(company_name) ON DELETE CASCADE
)";
mysqli_query($conn, $company_interest_table);

//company jobfair feedback questions table
$company_jobfair_feedback_questions_table = "CREATE TABLE IF NOT EXISTS Company_Jobfair_Feedback_Questions(
   question_id INT AUTO_INCREMENT    PRIMARY KEY,
    question_text VARCHAR(255) NOT NULL
)";
mysqli_query($conn, $company_jobfair_feedback_questions_table);

//company jobfair feedback answers table
    $company_jobfair_feedback_answers_table = "CREATE TABLE IF NOT EXISTS Company_Jobfair_Feedback_Answers(
        question_id INT,
        answer_id INT PRIMARY KEY, 
        company_name VARCHAR(50),
        answer_text TEXT,
        FOREIGN KEY (question_id) REFERENCES Company_Jobfair_Feedback_Questions(question_id) ON DELETE CASCADE,
        FOREIGN KEY (company_name) REFERENCES Company(company_name) ON DELETE CASCADE
    )";
mysqli_query($conn, $company_jobfair_feedback_answers_table);

//Company jobfair candidate feedback questions table
$company_jobfair_candidate_questions_table = "CREATE TABLE IF NOT EXISTS Company_Jobfair_Candidate_Questions(
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    question_text VARCHAR(255) NOT NULL
)";
mysqli_query($conn, $company_jobfair_candidate_questions_table);


//Company jobfair candidate feedback answers table
$company_jobfair_candidate_answers_table = "CREATE TABLE IF NOT EXISTS Company_Jobfair_Candidate_Answers(
    question_id INT,
    answer_id INT PRIMARY KEY, 
    arid_no VARCHAR(30),
    answer_text TEXT,
    FOREIGN KEY (question_id) REFERENCES Company_Jobfair_Candidate_Questions(question_id) ON DELETE CASCADE,
    FOREIGN KEY (arid_no) REFERENCES Student(arid_no) ON DELETE CASCADE
)";
mysqli_query($conn, $company_jobfair_candidate_answers_table);

// Create interview tracking table
$interview_tracking_table = "CREATE TABLE IF NOT EXISTS Interview_Tracking(
    interview_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(50),
    arid_no VARCHAR(30),
    interview_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    interview_status ENUM('Conducted') DEFAULT 'Conducted',
    FOREIGN KEY (company_name) REFERENCES Company(company_name) ON DELETE CASCADE,
    FOREIGN KEY (arid_no) REFERENCES Student(arid_no) ON DELETE CASCADE,
    UNIQUE KEY unique_company_student (company_name, arid_no)
)";

if (mysqli_query($conn, $interview_tracking_table)) {
    echo "Interview tracking table created successfully.";
} else {
    echo "Error creating interview tracking table: " . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
echo "All tables created successfully.";
?>
