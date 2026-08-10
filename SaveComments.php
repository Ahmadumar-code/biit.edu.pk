<?php
// Database configuration
$servername = "localhost";
$username = "dionesoftware"; // default username for MySQL
$password = "dionesoftware"; // empty password
$dbname = "BIIT";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and trim whitespace
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Check for empty fields with non-whitespace validation
    if (!preg_match('/\S/', $name) || !preg_match('/\S/', $email) || !preg_match('/\S/', $phone) || !preg_match('/\S/', $subject) || !preg_match('/\S/', $message)) {
        echo "All fields are required and cannot be just spaces.";
        exit; // Stop script execution
    }

    // Validate email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit; // Stop script execution
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO Leads (Name, Email, Phone, Subject, Message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

    // Execute statement
    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();

    // Close connection
    $conn->close();
}
?>
