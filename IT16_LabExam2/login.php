<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
$password = $_POST['password'];

if(empty($username) || empty($password)){
    die("Username and Password are required.");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify($password,$user['password'])){

        session_regenerate_id(true);

        $_SESSION['user']=$user['username'];

        header("Location: dashboard.php");
        exit();

    }else{

        echo "Invalid Username or Password.";

    }

}else{

    echo "Invalid Username or Password.";

}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>