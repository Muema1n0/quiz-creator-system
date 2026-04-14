<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->query("SELECT * FROM quizzes WHERE status='published'");
$quizzes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Quizzes</title>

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
    width: 900px;
    max-width: 95%;
    margin: auto;
    margin-top: 50px;
}

h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
    font-weight: 700;
}

/* QUIZ GRID */
.quiz-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* QUIZ CARD */
.quiz {
    background: rgba(255,255,255,0.95);
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    transition: 0.3s ease;
    position: relative;
    overflow: hidden;
}

.quiz:hover {
    transform: translateY(-6px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.35);
}

/* QUIZ TITLE */
.quiz a {
    text-decoration: none;
    color: #1e293b;
    font-weight: 700;
    font-size: 16px;
    display: block;
    margin-bottom: 10px;
}

/* BADGE */
.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

/* DIFFICULTY COLORS */
.easy {
    background: #10b981;
}

.medium {
    background: #f59e0b;
}

.hard {
    background: #ef4444;
}

/* TAKE QUIZ BUTTON LOOK */
.quiz a::after {
    content: " →";
    color: #2563eb;
    font-weight: bold;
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
    <h2>Available Quizzes</h2>

    <div class="quiz-grid">
        <?php foreach ($quizzes as $q): ?>
            <div class="quiz">

                <a href="quiz_take.php?id=<?= $q['id'] ?>">
                    <?= htmlspecialchars($q['title']) ?>
                </a>

                <?php
                $difficulty = strtolower($q['difficulty']);
                if (!in_array($difficulty, ['easy','medium','hard'])) {
                    $difficulty = 'medium';
                }
                ?>

                <span class="badge <?= $difficulty ?>">
                    <?= ucfirst($q['difficulty']) ?>
                </span>

            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>