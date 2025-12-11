<?php
session_start();
include 'db.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if($stmt->execute()){
        $_SESSION['message'] = "Registration successful!";
        header("Location: login.php");
        exit;
    } else {
        $error = "Username already exists!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="login-container">
    <div class="login-box">
        <h2>Register</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit" name="register">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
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

@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Center container */
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

/* Register box */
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

/* Fade-in animation */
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
