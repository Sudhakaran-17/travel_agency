<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs securely
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $destination = $conn->real_escape_string(trim($_POST['destination']));
    $package = $conn->real_escape_string(trim($_POST['package']));
    $date = $conn->real_escape_string(trim($_POST['date']));
    $people = intval($_POST['people']);
    
    // Basic server-side validation
    if (empty($name) || empty($email) || empty($phone) || empty($destination) || empty($package) || empty($date) || $people <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all fields accurately.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
        exit;
    }

    // Insert into DB using Prepared Statements to defend against SQL Injection
    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, destination, package, date, people) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssssssi", $name, $email, $phone, $destination, $package, $date, $people);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => "Booking successful! Get ready for your adventure."]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Could not save the booking: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to prepare statement.']);
    }

    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
