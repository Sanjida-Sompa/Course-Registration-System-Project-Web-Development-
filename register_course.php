<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "You must log in first.";
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = $_POST['course_id'];

// চেক করো ইউজার আগে রেজিস্টার করেছে কিনা
$check = $conn->prepare("SELECT * FROM registrations WHERE user_id=? AND course_id=?");
$check->bind_param("ii", $user_id, $course_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('You are already registered for this course!'); window.location.href='student_dashboard.html';</script>";
    exit;
}

// যদি না করে থাকে তাহলে রেজিস্টার করাও
$sql = $conn->prepare("INSERT INTO registrations (user_id, course_id) VALUES (?, ?)");
$sql->bind_param("ii", $user_id, $course_id);

if ($sql->execute()) {
    echo "<script>alert('Successfully registered for the course!'); window.location.href='student_dashboard.html';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
