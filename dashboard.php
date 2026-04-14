<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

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
    width: 850px;
    max-width: 95%;
    margin: auto;
    margin-top: 60px;
    text-align: center;
}

/* TITLE */
.container h2 {
    color: #fff;
    margin-bottom: 25px;
    font-size: 28px;
    font-weight: 700;
}

/* CARD GRID */
.card {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    backdrop-filter: blur(10px);
}

/* DASHBOARD BUTTONS */
a.button {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    text-decoration: none;
    border-radius: 14px;
    font-weight: 600;
    font-size: 15px;
    transition: 0.3s ease;
    box-shadow: 0 8px 20px rgba(37,99,235,0.25);
}

a.button:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(37,99,235,0.35);
}

/* SECOND BUTTON STYLE DIFFERENT COLORS */
a.button:nth-child(2) {
    background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 8px 20px rgba(16,185,129,0.25);
}

a.button:nth-child(2):hover {
    box-shadow: 0 15px 30px rgba(16,185,129,0.35);
}

a.button:nth-child(3) {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 8px 20px rgba(245,158,11,0.25);
}

a.button:nth-child(3):hover {
    box-shadow: 0 15px 30px rgba(245,158,11,0.35);
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .container h2 {
        font-size: 22px;
    }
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
    <h2>Welcome to Your Dashboard</h2>

    <div class="card">
        <a class="button" href="quiz_list.php"> Take a Quiz</a>
        <a class="button" href="score_history.php">View Results</a>
        <a class="button" href="profile.php"> Edit Profile</a>
    </div>
</div>

</body>
</html>