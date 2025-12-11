<?php
session_start();
include 'db.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all unique positions
$positions_result = $conn->query("SELECT DISTINCT position FROM candidates");
$positions = [];
while($row = $positions_result->fetch_assoc()){
    $positions[] = $row['position'];
}

// Handle voting
foreach($positions as $position){
    $safe_position = str_replace(' ', '_', $position); // replace spaces with underscore
    if(isset($_POST["vote_$safe_position"])){
        $candidate_id = $_POST[$safe_position];

        // Insert vote
        $conn->query("INSERT INTO votes (user_id, position, candidate_id) VALUES ($user_id, '$position', $candidate_id)");
        // Update candidate votes
        $conn->query("UPDATE candidates SET votes = votes + 1 WHERE id = $candidate_id");

        echo "<script>window.location='vote.php';</script>";
        exit;
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h1>Welcome <?php echo $_SESSION['username']; ?>! Vote Now</h1>

    <!-- Navigation buttons -->
    <div style="text-align:center; margin-bottom:20px;">
        <a href="results.php" class="btn">See Results</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>

    <?php
    foreach($positions as $position){
        echo "<h2 style='text-align:center;'>$position</h2>";

        $candidates = $conn->query("SELECT * FROM candidates WHERE position='$position'");
        $voted = $conn->query("SELECT * FROM votes WHERE user_id=$user_id AND position='$position'")->num_rows;

        $safe_position = str_replace(' ', '_', $position);

        if($voted > 0){
            echo "<p style='text-align:center;'>You have already voted for $position</p>";
        } else {
            echo "<form method='POST' style='text-align:center;'>";
            while($c = $candidates->fetch_assoc()){
                echo "<div class='card'>";
                echo "<input type='radio' id='cand".$c['id']."' name='".$safe_position."' value='".$c['id']."' required>";
                echo "<label for='cand".$c['id']."'>".$c['name']."</label>";
                echo "</div>";
            }
            echo "<br><button type='submit' name='vote_$safe_position'>Vote</button>";
            echo "</form>";
        }
    }
    ?>
</div>

<style>
/* Animated gradient background */
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(-45deg, #74ebd5, #ACB6E5, #FF9A9E, #FAD0C4);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    color: #333;
    margin: 0;
    padding: 0;
}

@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Container */
.container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background: rgba(255,255,255,0.95);
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Headings */
h1, h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Candidate cards */
.card {
    display: inline-block;
    width: 45%;
    background: #fff;
    margin: 10px;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

/* Hide radio buttons */
.card input[type="radio"] {
    display: none;
}

/* Label as button */
.card label {
    display: block;
    font-size: 18px;
    padding: 10px;
    cursor: pointer;
    transition: background 0.3s, color 0.3s;
    border-radius: 5px;
}

.card input[type="radio"]:checked + label {
    background: #74ebd5;
    color: #fff;
}

/* Buttons */
button, .btn {
    display: inline-block;
    margin: 10px;
    padding: 12px 25px;
    font-size: 16px;
    background: #ACB6E5;
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
    text-decoration: none;
    font-weight: bold;
}

button:hover, .btn:hover {
    background: #74ebd5;
    transform: scale(1.05);
}

/* Links */
a {
    text-decoration: none;
}
</style>
