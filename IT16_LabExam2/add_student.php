<?php
include("auth.php");
include("db.php");
include("db.php");

if(isset($_POST['add'])){

$student_id = trim($_POST['student_id']);
$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$course = trim($_POST['course']);
$course_description = trim($_POST['course_description']);

if(
empty($student_id) ||
empty($fullname) ||
empty($email) ||
empty($course)
){
    die("All fields are required.");
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    die("Invalid Email.");
}

if(!preg_match('/^[0-9]+$/',$student_id)){
    die("Student ID must contain numbers only.");
}

   $stmt = $conn->prepare(
"INSERT INTO students
(student_id,fullname,email,course,course_description)
VALUES(?,?,?,?,?)");

$stmt->bind_param(
"sssss",
$student_id,
$fullname,
$email,
$course,
$course_description
);

$stmt->execute();

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
<title>Add Student</title>
</head>
<body>

<<div class="form-container">

<h2>Add Student</h2>

<form method="POST">

<label>Student ID</label>
<input type="text" name="student_id">

<label>Full Name</label>
<input type="text" name="fullname">

<label>Email</label>
<input type="email" name="email">

<label>Course</label>
<input type="text" name="course">

<label>Course Description</label>
<input type="text" name="course_description">

<button name="add">Add Student</button>

</form>

</div>

</body>
</html>