<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Quizzes</title>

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
    width: 900px;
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
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

/* CARD */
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

/* QUIZ TITLE */
.card h3 {
    font-size: 16px;
    margin-bottom: 15px;
}

/* ACTIONS */
.actions {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 10px;
}

.actions a {
    flex: 1;
    text-align: center;
    padding: 8px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

/* BUTTONS */
.add {
    background: #2563eb;
    color: white;
}

.add:hover {
    background: #1d4ed8;
}

.delete {
    background: #ef4444;
    color: white;
}

.delete:hover {
    background: #dc2626;
}

</style>
</head>

<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_create_quiz.php">Create Quiz</a>
    <a href="admin_manage_users.php">Manage Users</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="container">

    <h2>Manage Quizzes</h2>

    <div class="grid">

        <?php foreach($quizzes as $quiz): ?>
            <div class="card">

                <h3><?= htmlspecialchars($quiz["title"]) ?></h3>

                <div class="actions">
                    <a class="add" href="admin_add_question.php?quiz_id=<?= $quiz["id"] ?>">
                        + Questions
                    </a>

                    <a class="delete" href="admin_delete_quiz.php?id=<?= $quiz["id"] ?>"
                       onclick="return confirm('Delete this quiz?')">
                        Delete
                    </a>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>