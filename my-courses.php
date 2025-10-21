<?php
session_start();
include 'db.php'; // Database connection file include koro

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get registered courses for this user
$sql = "SELECT c.course_name, c.description, c.credits, c.schedule
        FROM registrations r
        JOIN courses c ON r.course_id = c.course_id
        WHERE r.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>My Courses</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 20px 0;
    }
    .brand span {
      font-size: 22px;
      font-weight: bold;
      color: #007bff;
    }
    .card {
      margin-bottom: 15px;
      border-radius: 12px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .footer {
      margin-top: 30px;
      text-align: center;
      color: gray;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="container">
    <header class="header">
      <div class="brand"><span>Course Registration</span></div>
    </header>

    <main>
      <h3>My Registered Courses</h3>
      <p class="text-muted">You have registered for the following courses:</p>

      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="card">
            <h5><?= htmlspecialchars($row['course_name']) ?></h5>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <p><strong>Credits:</strong> <?= htmlspecialchars($row['credits']) ?></p>
            <p><strong>Schedule:</strong> <?= htmlspecialchars($row['schedule']) ?></p>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="alert alert-info">You haven’t registered for any courses yet.</div>
      <?php endif; ?>

    </main>

    <footer class="footer">© 2025 CourseReg</footer>
  </div>
</body>
</html>
