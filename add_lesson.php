<?php
include 'db_connect.php';

if (isset($_POST['add'])) {
    $course_id = $_POST['course_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $conn->query("INSERT INTO lessons (course_id, title, content) VALUES ('$course_id', '$title', '$content')");
    echo "Lesson added successfully! <a href='courses.php'>View Courses</a>";
}
?>

<h2>Add New Lesson</h2>
<form method="POST">
    Select Course:<br>
    <select name="course_id">
        <?php
        $result = $conn->query("SELECT * FROM courses");
        while($row = $result->fetch_assoc()){
            echo "<option value='".$row['id']."'>".$row['title']."</option>";
        }
        ?>
    </select><br><br>

    Lesson Title:<br>
    <input type="text" name="title" required><br><br>

    Lesson Content:<br>
    <textarea name="content" rows="5" cols="40" required></textarea><br><br>

    <input type="submit" name="add" value="Add Lesson">
</form>
<br>
<a href="courses.php">Back to Courses</a>