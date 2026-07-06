<?php
include("db.php");
include("auth.php");
include("db.php");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>

        <div class="nav">
            <a href="add_student.php" class="add-btn">Add Student</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <h3>Student List</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['student_id']) ?></td>
    <td><?= htmlspecialchars($row['fullname']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['course']) ?></td>

    <td>
        <a class="delete-btn"
           href="delete_student.php?id=<?= $row['id'] ?>">
            Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>