<?php
include 'db.php';
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h1 style="text-align:center;">Voting Results</h1>
    <div style="text-align:center; margin-bottom:20px;">
        <a href="vote.php" class="btn">Back to Voting</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>

    <?php
    // Get all positions
    $positions_result = $conn->query("SELECT DISTINCT position FROM candidates");
    $positions = [];
    while($row = $positions_result->fetch_assoc()) $positions[] = $row['position'];

    foreach($positions as $position){
        echo "<h2 style='text-align:center;'>$position Results</h2>";

        $candidates = $conn->query("SELECT * FROM candidates WHERE position='$position' ORDER BY votes DESC");

        // Find total votes for this position
        $total_votes_result = $conn->query("SELECT SUM(votes) AS total FROM candidates WHERE position='$position'");
        $total_votes = $total_votes_result->fetch_assoc()['total'];
        if($total_votes == 0) $total_votes = 1; // prevent division by zero

        echo "<div style='margin:0 auto; max-width:600px;'>";
        while($c = $candidates->fetch_assoc()){
            $percentage = ($c['votes'] / $total_votes) * 100;
            echo "<div class='result-card'>";
            echo "<h3>".$c['name']."</h3>";
            echo "<div class='progress-bar-bg'>";
            echo "<div class='progress-bar-fill' data-percent='".round($percentage)."'></div>";
            echo "</div>";
            echo "<p style='margin-top:5px;'>Votes: ".$c['votes']." (".round($percentage)."%)</p>";
            echo "</div>";
        }
        echo "</div><br>";
    }
    ?>
</div>

<style>
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(-45deg, #FFDEE9, #B5FFFC, #FFDEE9, #B5FFFC);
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

.container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background: rgba(255,255,255,0.95);
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

h1, h2 { text-align: center; margin-bottom: 20px; }

.result-card {
    background: #FAD0C4;
    padding: 15px 20px;
    border-radius: 10px;
    margin: 10px 0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}
.result-card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    background: #FF9A9E;
}

.progress-bar-bg {
    background: #ddd;
    border-radius: 10px;
    overflow: hidden;
    height: 20px;
    margin-top: 10px;
}

.progress-bar-fill {
    background: #74ebd5;
    height: 100%;
    width: 0; /* start from 0 for animation */
    border-radius: 10px;
    transition: width 1.5s ease-in-out;
}

.btn {
    display: inline-block;
    margin: 10px;
    padding: 12px 25px;
    background: #ACB6E5;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    transition: background 0.3s, transform 0.3s;
}
.btn:hover { background: #74ebd5; transform: scale(1.05); }
</style>

<script>
// Animate progress bars after page loads
document.addEventListener('DOMContentLoaded', () => {
    const bars = document.querySelectorAll('.progress-bar-fill');
    bars.forEach(bar => {
        const percent = bar.getAttribute('data-percent');
        setTimeout(() => {
            bar.style.width = percent + '%';
        }, 100); // small delay for animation
    });
});
</script>
