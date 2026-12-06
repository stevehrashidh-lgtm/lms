<?php
include 'db_connect.php';
$course_id = $_GET['course_id'];
$course = $conn->query("SELECT * FROM courses WHERE id='$course_id'")->fetch_assoc();
echo "<h2>Lessons for: " . $course['title'] . "</h2>";
$result = $conn->query("SELECT * FROM lessons WHERE course_id='$course_id'");
while($row = $result->fetch_assoc()){
    echo "<h3>" . $row['title'] . "</h3>";
    echo "<p>" . $row['content'] . "</p><hr>";
}
?>
<a href="courses.php">Back to Courses</a>