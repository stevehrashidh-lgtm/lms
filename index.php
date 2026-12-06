<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>MKU - LMS Dashboard</title>
<style>
body{margin:0;font-family:Arial;background:#f2f2f2}
.header{background:#003366;color:#fff;padding:20px;text-align:center}
.header p{color:#ffcc00}
.container{display:flex;gap:20px;padding:20px;flex-wrap:wrap;justify-content:center}
.role{background:#fff;width:300px;border-radius:10px;box-shadow:0 0 10px #ccc;text-align:center;overflow:hidden}
.role h2{background:#003366;color:#fff;margin:0;padding:15px}
.role a{display:block;padding:12px;text-decoration:none;color:#003366;border-bottom:1px solid #eee;font-weight:bold}
.role a:hover{background:#ffcc00;color:#000}
</style>
</head>
<body>
<div class="header"><h1>LEARNING MANAGEMENT SYSTEM</h1><p> Main Dashboard</p></div>
<div class="container">
<div class="role"><h2>ADMIN AREA</h2>
<a href="admin.php">Admin Dashboard</a>
<a href="admin.php">Manage Users</a>
<a href="admin.php">Manage Courses</a>
<a href="admin.php">Manage Notices</a>
</div>
<div class="role"><h2>STUDENT AREA</h2>
<a href="student.php?page=dashboard">Dashboard</a>
<a href="student.php?page=academic">Academic</a>
<a href="student.php?page=my_courses">My Courses / E-Content</a>
<a href="student.php?page=unit_registration">Unit Registration</a>
<a href="student.php?page=notices">Notices</a>
<a href="student.php?page=exam">Exam / CATs</a>
<a href="student.php?page=results">Results</a>
<a href="student.php?page=fees">Fees</a>
</div>
<div class="role"><h2>LECTURER AREA</h2>
<a href="lecturer.php">Lecturer Dashboard</a>
<a href="lecturer.php">My Units</a>
<a href="lecturer.php">Upload Notes</a>
<a href="lecturer.php">Set Exam / CAT</a>
<a href="lecturer.php">Enter Results</a>
</div>
</div>
</body>
</html>