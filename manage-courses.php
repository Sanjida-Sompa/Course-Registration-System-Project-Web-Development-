<?php
include 'db.php'; // database connection file

// Add course
if (isset($_POST['add_course'])) {
    $name = $_POST['course_name'];
    $description = $_POST['description'];
    $credits = $_POST['credits'];
    $schedule = $_POST['schedule'];

    $query = "INSERT INTO courses (course_name, description, credits, schedule) VALUES ('$name', '$description', '$credits', '$schedule')";
    mysqli_query($conn, $query);
    header("Location: manage-courses.php");
    exit;
}

// Delete course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM courses WHERE course_id=$id");
    header("Location: manage-courses.php");
    exit;
}

// Edit course
if (isset($_POST['update_course'])) {
    $id = $_POST['course_id'];
    $name = $_POST['course_name'];
    $description = $_POST['description'];
    $credits = $_POST['credits'];
    $schedule = $_POST['schedule'];

    $query = "UPDATE courses SET course_name='$name', description='$description', credits='$credits', schedule='$schedule' WHERE course_id=$id";
    mysqli_query($conn, $query);
    header("Location: manage-courses.php");
    exit;
}

$courses = mysqli_query($conn, "SELECT * FROM courses");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Manage Courses</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
  <div class="container py-4">
    <h2 class="mb-4">Manage Courses</h2>

    <!-- Add / Edit Course Form -->
    <form method="POST" class="card p-3 mb-4">
      <input type="hidden" name="course_id" id="course_id">
      <div class="mb-3">
        <label>Course Name</label>
        <input type="text" name="course_name" id="course_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label>Credits</label>
        <input type="number" name="credits" id="credits" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Schedule</label>
        <input type="text" name="schedule" id="schedule" class="form-control">
      </div>
      <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
      <button type="submit" name="update_course" id="updateBtn" class="btn btn-success" style="display:none;">Update</button>
    </form>

    <!-- Courses Table -->
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th>Course</th>
          <th>Credits</th>
          <th>Schedule</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($courses)) { ?>
          <tr>
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['credits'] ?></td>
            <td><?= $row['schedule'] ?></td>
            <td>
              <button class="btn btn-sm btn-warning editBtn"
                data-id="<?= $row['course_id'] ?>"
                data-name="<?= $row['course_name'] ?>"
                data-desc="<?= $row['description'] ?>"
                data-credits="<?= $row['credits'] ?>"
                data-schedule="<?= $row['schedule'] ?>">Edit</button>
              <a href="manage-courses.php?delete=<?= $row['course_id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Are you sure?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    document.querySelectorAll('.editBtn').forEach(btn => {
      btn.onclick = () => {
        document.getElementById('course_id').value = btn.dataset.id;
        document.getElementById('course_name').value = btn.dataset.name;
        document.getElementById('description').value = btn.dataset.desc;
        document.getElementById('credits').value = btn.dataset.credits;
        document.getElementById('schedule').value = btn.dataset.schedule;

        document.getElementById('updateBtn').style.display = 'inline-block';
      }
    });
  </script>
</body>
</html>
