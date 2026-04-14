<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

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
    background: #0f172a;
    color: white;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(10px);
    padding: 14px 20px;
    display: flex;
    justify-content: center;
    gap: 25px;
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
    width: 1000px;
    max-width: 95%;
    margin: 40px auto;
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

/* USER CARD */
.card {
    background: rgba(255,255,255,0.95);
    color: #0f172a;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
}

/* USER INFO */
.card h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

.card p {
    font-size: 13px;
    color: #475569;
    margin-bottom: 5px;
}

/* BADGE STYLE */
.badge {
    display: inline-block;
    margin-top: 10px;
    padding: 5px 10px;
    font-size: 11px;
    border-radius: 20px;
    background: #2563eb;
    color: white;
    font-weight: 600;
}

</style>
</head>

<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_create_quiz.php">Create Quiz</a>
    <a href="admin_manage_quizzes.php">Manage Quizzes</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="container">

    <h2>User Management</h2>

    <div class="grid">

        <?php foreach($users as $u): ?>
            <div class="card">

                <h3><?= htmlspecialchars($u["username"]) ?></h3>

                <p> <?= htmlspecialchars($u["email"]) ?></p>
                <p> ID: <?= $u["id"] ?></p>

                <span class="badge">Active User</span>

            </div>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>