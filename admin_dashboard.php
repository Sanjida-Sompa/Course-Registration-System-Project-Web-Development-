<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}

echo "<h2>Admin Dashboard</h2>";
echo "<a href='manage-courses.php'>Manage Courses</a><br>";
echo "<a href='add_course.php'>Add New Course</a><br>";


$result = mysqli_query($conn, "SELECT * FROM courses");
echo "<h3>All Courses:</h3>";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['course_name'] . " - " . $row['credits'] . " Credits 
    <a href='delete_course.php?cid=".$row['course_id']."'>Delete</a><br>";
}

echo "<h3>All Registrations:</h3>";
$res = mysqli_query($conn, "SELECT users.name, courses.course_name FROM registrations 
                            JOIN users ON registrations.user_id = users.user_id 
                            JOIN courses ON registrations.course_id = courses.course_id");
while ($row = mysqli_fetch_assoc($res)) {
    echo $row['name'] . " → " . $row['course_name'] . "<br>";
}
?>
