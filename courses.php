<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM courses");
?>

<h2>All Courses</h2>
<a href="add_course.php">+ Add New Course</a> | <a href="dashboard.php">Back to Dashboard</a><br><br>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<b>" . $row['title'] . "</b> - by " . $row['teacher'] . "<br>";
        echo $row['description'] . "<hr>";
    }
} else {
    echo "No courses yet. Add one!";
}
?>