<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $teacher = $_POST['teacher'];

    $sql = "INSERT INTO courses (title, description, teacher) VALUES ('$title', '$description', '$teacher')";
    if ($conn->query($sql) === TRUE) {
        echo "Course added successfully! <a href='courses.php'>View Courses</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add New Course</h2>
<form method="POST">
    Title: <input type="text" name="title" required><br><br>
    Description: <br><textarea name="description"></textarea><br><br>
    Teacher: <input type="text" name="teacher"><br><br>
    <input type="submit" value="Add Course">
</form>
<a href="dashboard.php">Back to Dashboard</a>