<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Basic stats (optional but powerful UI upgrade)
$users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$quizzes = $conn->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();
$results = $conn->query("SELECT COUNT(*) FROM results")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    background: #0f172a;
    color: white;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #020617;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.sidebar h2 {
    font-size: 18px;
    margin-bottom: 20px;
    color: #38bdf8;
}

.sidebar a {
    color: #cbd5e1;
    text-decoration: none;
    padding: 10px;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
}

.sidebar a:hover {
    background: #1e293b;
    color: white;
}

/* MAIN */
.main {
    flex: 1;
    padding: 30px;
}

/* HEADER */
.header {
    margin-bottom: 30px;
}

.header h1 {
    font-size: 26px;
    font-weight: 700;
}

/* STATS GRID */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

/* CARD */
.card {
    background: #1e293b;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* NUMBERS */
.card h3 {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 10px;
}

.card p {
    font-size: 28px;
    font-weight: 700;
    color: #38bdf8;
}

/* ACTION GRID */
.actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* ACTION BUTTON CARD */
.action {
    background: #1e293b;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    transition: 0.3s;
}

.action:hover {
    transform: translateY(-6px);
    background: #334155;
}

.action a {
    display: inline-block;
    margin-top: 10px;
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="admin_dashboard.php"> Dashboard</a>
    <a href="admin_create_quiz.php">Create Quiz</a>
    <a href="admin_manage_quizzes.php"> Manage Quizzes</a>
    <a href="admin_manage_users.php"> Manage Users</a>
    <a href="admin_logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">
        <h1>Welcome Admin</h1>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="card">
            <h3>Total Users</h3>
            <p><?= $users ?></p>
        </div>

        <div class="card">
            <h3>Total Quizzes</h3>
            <p><?= $quizzes ?></p>
        </div>

        <div class="card">
            <h3>Total Attempts</h3>
            <p><?= $results ?></p>
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="actions">

        <div class="action">
            <h3>Create Quiz</h3>
            <a href="admin_create_quiz.php">Open</a>
        </div>

        <div class="action">
            <h3>Manage Quizzes</h3>
            <a href="admin_manage_quizzes.php">Open</a>
        </div>

        <div class="action">
            <h3>Manage Users</h3>
            <a href="admin_manage_users.php">Open</a>
        </div>

    </div>

</div>

</body>
</html>