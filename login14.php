<?php
session_start();
include "db14.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $message = " All fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users14 WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows===1){
            $row = $result->fetch_assoc();
            if(password_verify($password,$row['password'])){
                $_SESSION['username']=$username;
                $_SESSION['role']=$row['role'];
                header("Location: dashboard14.php");
                exit;
            } else $message=" Incorrect password!";
        } else $message=" Username not found!";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login 14</title>
    <style>
        body{background:#f0e6ff;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh;}
        .box{background:#ca79e0;padding:30px;border-radius:12px;width:350px;color:white;text-align:center;box-shadow:0 0 10px #888;}
        input{width:90%;padding:10px;margin:8px 0;border-radius:5px;border:none;}
        button{width:95%;padding:10px;background:#8e2f9e;border:none;color:white;border-radius:6px;cursor:pointer;font-weight:bold;}
        .msg{margin-top:10px;background:white;color:#8e2f9e;padding:6px;border-radius:6px;font-weight:bold;}
        a{color:yellow;text-decoration:none;}
    </style>
</head>
<body>
<div class="box">
    <h2> Login 14</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
    <p>New user? <a href="register14.php">Register</a></p>
</div>
</body>
</html>
