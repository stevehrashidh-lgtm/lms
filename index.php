<?php
// index.php - Main Dashboard with Left Sidebar
?>
<!DOCTYPE html>
<html>
<head>
<title>MKU - LMS Dashboard</title>
<style>
body { margin:0; font-family: Arial; background:#f2f2f2; }
.header { background:#2c4a9e; color:white; text-align:center; padding:20px; }
.header h1 { margin:0; font-size:28px; }
.header p { color:orange; margin:5px 0 0 0; }
.main { display:flex; }

/* LEFT SIDEBAR */
.sidebar { width:280px; background:white; min-height:600px; padding:15px; box-shadow:2px 0 5px #ccc; }
.sidebar h3 { background:#2c4a9e; color:white; padding:10px; text-align:center; margin:20px 0 0 0; font-size:16px; }
.sidebar h3:first-child { margin-top:0; }
.sidebar a { display:block; text-decoration:none; color:#333; padding:10px 15px; border-bottom:1px solid #eee; }
.sidebar a:hover { background:#eef2ff; color:#2c4a9e; }

/* RIGHT CONTENT */
.content { flex:1; padding:30px; }
.content h2 { color:#2c4a9e; }
.welcome-box { background:white; padding:30px; border-radius:8px; box-shadow:0 0 5px #ccc; }
</style>
</head>
<body>

<div class="header">
<h1>LEARNING MANAGEMENT SYSTEM</h1>
<p>Main Dashboard</p>
</div>

<div class="main">

<!-- LEFT SIDE -->
<div class="sidebar">

<h3>ADMIN AREA</h3>
<a href="dashboard.php">Admin Dashboard</a>
<a href="manage_users.php">Manage Users</a>
<a href="manage_courses.php">Manage Courses</a>
<a href="manage_lessons.php">Manage Notices</a>

<h3>STUDENT AREA</h3>
<a href="student.php">Dashboard</a>
<a href="student.php">Academic</a>
<a href="courses.php">My Courses / E-Content</a>
<a href="courses.php">Unit Registration</a>
<a href="manage_lessons.php">Notices</a>
<a href="course.php">Exam / CATs</a>
<a href="course.php">Results</a>
<a href="course.php">Fees</a>

<h3>LECTURER AREA</h3>
<a href="lecturer.php">Lecturer Dashboard</a>
<a href="lecturer.php">My Units</a>
<a href="add_lesson.php">Upload Notes</a>
<a href="add_course.php">Set Exam / CAT</a>
<a href="lecturer.php">Enter Results</a>

</div>

<!-- RIGHT SIDE -->
<div class="content">
<div class="welcome-box">
<h2>Welcome to MKU LMS</h2>
<p>Select from the left sidebar to continue.</p>
<p><b>Admin</b> - Manage Users, Courses and Notices</p>
<p><b>Student</b> - Register Units, View Results, Fees</p>
<p><b>Lecturer</b> - My Units, Upload Notes, Enter Results</p>
</div>
</div>

</div>

</body>
</html>