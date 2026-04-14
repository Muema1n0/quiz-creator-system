<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];

    // FIX: set status to published
    $stmt = $conn->prepare("INSERT INTO quizzes (title, status) VALUES (?, ?)");
    $stmt->execute([$title, 'published']);

    $quiz_id = $conn->lastInsertId();

    header("Location: admin_add_question.php?quiz_id=$quiz_id");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Quiz</title>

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
    display: flex;
    flex-direction: column;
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
    width: 420px;
    max-width: 95%;
    margin: auto;
    margin-top: 80px;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    text-align: center;
}

/* TITLE */
.container h2 {
    margin-bottom: 10px;
    color: #0f172a;
    font-size: 22px;
}

/* SUBTEXT */
.subtitle {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 20px;
}

/* INPUT */
input {
    width: 100%;
    padding: 12px 14px;
    margin: 10px 0;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
    transition: 0.3s ease;
}

input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: linear-gradient(90deg, #2563eb, #1d4ed8);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(37,99,235,0.3);
}

/* INFO BOX */
.info {
    margin-top: 15px;
    font-size: 12px;
    color: #94a3b8;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_manage_quizzes.php">Manage Quizzes</a>
    <a href="admin_manage_users.php">Manage Users</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="container">

    <h2>Create New Quiz</h2>
    <div class="subtitle">Start by giving your quiz a title</div>

    <form method="POST">
        <input type="text" name="title" placeholder="Enter quiz title (e.g. Networking Basics)" required>
        <button type="submit">Continue ➜ Add Questions</button>
    </form>

    <div class="info">
        After creating, you will be redirected to the question builder.
    </div>

</div>

</body>
</html>