<?php
session_start();
include 'db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Portal - LMS</title>
<style>
body{font-family:Arial;margin:0;background:#f2f2f2}
.top{background:#003366;color:white;padding:15px;display:flex;justify-content:space-between}
.top b{font-size:20px}
.menu{background:white;width:220px;float:left;height:100vh;padding:15px;box-shadow:2px 0 5px #ccc}
.menu a{display:block;padding:10px;text-decoration:none;color:#003366;border-bottom:1px solid #eee}
.menu a:hover{background:#e6f0ff}
.main{margin-left:250px;padding:20px}
.card{background:white;padding:20px;border-radius:10px;box-shadow:0 0 5px #ccc;margin-bottom:15px}
.btn{display:inline-block;background:#003366;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;margin:5px}
.btn2{background:#28a745}
</style>
</head>
<body>

<div class="top">
<b>🎓 LMS - STUDENT PORTAL</b>
<span>Welcome, Student | <a href="index.php" style="color:white">Logout</a></span>
</div>

<div class="menu">
<b>MENU</b><br><br>
<a href="student.php">🏠 Dashboard</a>
<a href="student.php?section=academic">🎓 Academic</a>
<a href="student.php?section=notices">📢 Notices</a>
<a href="student.php?section=exam">📝 Exam</a>
<a href="student.php?section=holiday">📅 Holiday List</a>
<a href="courses.php">📚 E-Content (Download)</a>
<a href="student.php?section=units">📘 Unit Registration</a>
<a href="student.php?section=fees">💰 Fees</a>
<a href="student.php?section=timetable">🕐 Time Table</a>
<a href="student.php?section=library">📖 Library</a>
<a href="student.php?section=credit">🔄 Credit Transfer</a>
</div>

<div class="main">
<div class="card">
<h2>Welcome Back, Student!</h2>
<p><b>Name:</b> Demo Student | <b>Reg No:</b> LMS/001/2026 | <b>Course:</b> Introduction to Computers</p>
<p>Semester: Semester 1 | Status: <span style="color:green"><b>Active</b></span></p>
</div>

<?php
$section = $_GET['section'] ?? 'home';
if($section == 'fees'){
 echo "<div class='card'><h3>💰 Fees</h3><p>Total Fees: Ksh 25,000</p><p>Paid: Ksh 15,000</p><p><b>Balance: Ksh 10,000</b></p><p><i>Fee payment module - Coming in full version</i></p></div>";
} elseif($section == 'exam'){
 echo "<div class='card'><h3>📝 Exam</h3><p>Upcoming Exam: Introduction to Computers - CAT 1</p><p>Date: Next Week</p><p><a class='btn' href='courses.php'>Take Exam / View Questions</a></p></div>";
} elseif($section == 'units'){
 echo "<div class='card'><h3>📘 Unit Registration</h3><p>Select units for this semester:</p>";
 $res = $conn->query("SELECT * FROM courses");
 while($row = $res->fetch_assoc()){
   echo "<p><input type='checkbox'> ".$row['course_name']." - ".$row['course_code']."</p>";
 }
 echo "<a class='btn btn2' href='#'>Register Selected Units</a></div>";
} elseif($section == 'notices'){
 echo "<div class='card'><h3>📢 Notices</h3><p>1. Classes resume on Monday 8am</p><p>2. CAT 1 will be next week</p><p>3. Pay fees before exam</p></div>";
} elseif($section == 'timetable'){
 echo "<div class='card'><h3>🕐 Time Table</h3><p>Mon 8am - Introduction to Computers</p><p>Tue 10am - Mathematics Form 1</p><p>Wed 9am - Introduction to HTML</p></div>";
} elseif($section == 'library'){
 echo "<div class='card'><h3>📖 Library</h3><p>Books Available: Computer Basics, HTML Guide, Maths Form 1</p></div>";
} elseif($section == 'academic'){
 echo "<div class='card'><h3>🎓 Academic</h3><p>Results: Introduction to Computers - Awaiting</p><p>Attendance: 90%</p></div>";
} elseif($section == 'holiday'){
 echo "<div class='card'><h3>📅 Holiday List</h3><p>Christmas Holiday: Dec 20 - Jan 5</p></div>";
} elseif($section == 'credit'){
 echo "<div class='card'><h3>🔄 Credit Transfer</h3><p>No pending credit transfer requests.</p></div>";
} else {
 echo "<div class='card'><h3>📚 My Courses / E-Content</h3>";
 $res = $conn->query("SELECT * FROM courses");
 while($row = $res->fetch_assoc()){
   echo "<p><b>".$row['course_name']."</b> (".$row['course_code'].") - <a href='view_lessons.php?course_id=".$row['id']."'>View Lessons</a></p>";
 }
 echo "</div>";
}
?>
<div class="card">
<a class="btn" href="courses.php">Browse Courses</a>
<a class="btn btn2" href="index.php">Back to Main Dashboard</a>
</div>
</div>
</body>
</html>