<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if($result && password_verify($password, $result['password'])){
        $_SESSION['user_id'] = $result['id'];
        $_SESSION['username'] = $username;
        header("Location: vote.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="login-container">
    <div class="login-box">
        <h2>Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit" name="login">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

<style>
/* Full screen gradient background */
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: Arial, sans-serif;
    background: linear-gradient(-45deg, #74ebd5, #ACB6E5, #FF9A9E, #FAD0C4);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

/* Gradient animation */
@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Center login container */
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

/* Login box styling */
.login-box {
    background: rgba(255,255,255,0.95);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    text-align: center;
    width: 350px;
    animation: fadeIn 1s ease;
}

/* Inputs and button */
.login-box input {
    width: 90%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}

.login-box button {
    width: 95%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: #ACB6E5;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
}

.login-box button:hover {
    background: #74ebd5;
    transform: scale(1.05);
}

/* Error message */
.error {
    color: red;
    margin-bottom: 15px;
}

/* Fade in animation */
@keyframes fadeIn {
    0% {opacity: 0; transform: translateY(-20px);}
    100% {opacity: 1; transform: translateY(0);}
}

/* Links */
.login-box a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

.login-box a:hover {
    color: #74ebd5;
}
</style>
