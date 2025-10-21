<?php
// register.php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // sanitize basic (optional: use prepared statements later)
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters'); window.location.href='register.html';</script>";
        exit();
    }

    // hash the password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // check if email already exists
    $check = $conn->query("SELECT user_id FROM users WHERE email='$email'");
    if ($check && $check->num_rows > 0) {
        echo "<script>alert('Email already registered. Try login.'); window.location.href='login.html';</script>";
        exit();
    }

    // insert with prepared statement (safer)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='login.html';</script>";
    } else {
        // debugging info
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    // not POST
    header("Location: register.html");
    exit();
}
?>
