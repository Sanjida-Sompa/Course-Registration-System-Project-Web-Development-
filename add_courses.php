<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['course_name'];
    $desc = $_POST['description'];
    $credits = $_POST['credits'];
    $schedule = $_POST['schedule'];

    $sql = "INSERT INTO courses (course_name, description, credits, schedule)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $name, $desc, $credits, $schedule);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Course added successfully!'); window.location.href='admin_dashboard.html';</script>";
    } else {
        echo "<script>alert('❌ Failed to add course.'); window.location.href='admin_dashboard.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
