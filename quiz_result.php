<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$score = $_GET["score"];
$total = $_GET["total"];

$percent = ($total > 0) ? ($score / $total) * 100 : 0;
$percentRounded = round($percent);

if ($percent >= 80) {
    $status = "Excellent ";
    $colorClass = "good";
} elseif ($percent >= 50) {
    $status = "Good ";
    $colorClass = "mid";
} else {
    $status = "Needs Improvement ";
    $colorClass = "bad";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.25);
    backdrop-filter: blur(12px);
    padding: 14px 20px;
    display: flex;
    justify-content: center;
    gap: 25px;
    position: sticky;
    top: 0;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    padding: 8px 12px;
    border-radius: 8px;
    transition: 0.3s ease;
}

.navbar a:hover {
    background: rgba(255,255,255,0.15);
}

/* CONTAINER */
.container {
    width: 420px;
    max-width: 95%;
    margin: auto;
    margin-top: 70px;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    text-align: center;
    backdrop-filter: blur(10px);
}

/* TITLE */
.container h2 {
    margin-bottom: 20px;
    color: #1e293b;
    font-size: 24px;
}

/* SCORE */
.score {
    font-size: 34px;
    font-weight: 700;
    margin: 15px 0;
}

/* STATUS COLORS */
.good { color: #10b981; }
.mid { color: #f59e0b; }
.bad { color: #ef4444; }

/* STATUS TEXT */
.status {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
}

/* PROGRESS BAR */
.progress-bar {
    width: 100%;
    height: 12px;
    background: #e2e8f0;
    border-radius: 50px;
    overflow: hidden;
    margin: 20px 0;
}

.progress {
    height: 100%;
    background: linear-gradient(90deg, #2563eb, #1d4ed8);
    transition: width 0.5s ease;
}

/* BUTTON */
a.button {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 18px;
    background: linear-gradient(90deg, #2563eb, #1d4ed8);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: 0.3s ease;
}

a.button:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(37,99,235,0.3);
}
</style>
</head>

<body>

<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="quiz_list.php">Take Quiz</a>
    <a href="score_history.php">History</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Quiz Completed</h2>

    <div class="score <?= $colorClass ?>">
        <?= $score ?> / <?= $total ?>
    </div>

    <div class="status <?= $colorClass ?>">
        <?= $percentRounded ?>% — <?= $status ?>
    </div>

   <div class="progress-bar">
    <div class="progress" style="width: <?= $percentRounded ?>%;"></div>
</div>

    <a class="button" href="quiz_list.php">Try Another Quiz</a>
</div>

</body>
</html>