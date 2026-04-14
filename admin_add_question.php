<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$quiz_id = $_GET["quiz_id"];


// Get current quiz info
$stmt = $conn->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle publish/draft action
if (isset($_GET['action'])) {

    if ($_GET['action'] == 'publish') {
        $stmt = $conn->prepare("UPDATE quizzes SET status='published' WHERE id=?");
        $stmt->execute([$quiz_id]);
    }

    if ($_GET['action'] == 'draft') {
        $stmt = $conn->prepare("UPDATE quizzes SET status='draft' WHERE id=?");
        $stmt->execute([$quiz_id]);
    }

    header("Location: admin_add_question.php?quiz_id=$quiz_id");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $_POST["question"];

    $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text) VALUES (?, ?)");
    $stmt->execute([$quiz_id, $question]);

    $question_id = $conn->lastInsertId();

    for ($i = 1; $i <= 4; $i++) {
        $text = $_POST["option$i"];
        $correct = ($_POST["correct"] == $i) ? 1 : 0;

        $stmt = $conn->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $text, $correct]);
    }

    header("Location: admin_add_question.php?quiz_id=$quiz_id&success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Questions</title>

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
    width: 600px;
    max-width: 95%;
    margin: 40px auto;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #0f172a;
}

/* INPUTS */
input[type="text"] {
    width: 100%;
    padding: 12px 14px;
    margin: 8px 0;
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

/* QUESTION BOX */
.question-box {
    margin-bottom: 20px;
}

/* OPTIONS GRID */
.options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

/* OPTION STYLE */
.option {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* RADIO SECTION */
.radio-group {
    margin-top: 15px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: linear-gradient(90deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(16,185,129,0.3);
}

/* SUCCESS */
.success {
    text-align: center;
    background: #10b981;
    color: white;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-size: 14px;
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

<div class="card">

    <h2>Add Question</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">Question added successfully!</div>
    <?php endif; ?>

    <div style="margin-bottom:15px; text-align:center;">

    <strong>Status:</strong>

    <span style="
        padding:5px 10px;
        border-radius:20px;
        font-size:12px;
        color:white;
        background: <?= ($quiz['status'] ?? 'draft') == 'published' ? '#10b981' : '#f59e0b' ?>;
    ">
        <?= ucfirst($quiz['status'] ?? 'draft') ?>
    </span>

</div>

<div style="text-align:center; margin-bottom:20px;">

    <?php if (($quiz['status'] ?? 'draft') == 'draft'): ?>
        <a href="?quiz_id=<?= $quiz_id ?>&action=publish"
           style="padding:8px 12px; background:#10b981; color:white; border-radius:8px; text-decoration:none;">
            Publish Quiz
        </a>
    <?php else: ?>
        <a href="?quiz_id=<?= $quiz_id ?>&action=draft"
           style="padding:8px 12px; background:#f59e0b; color:white; border-radius:8px; text-decoration:none;">
            Move to Draft
        </a>
    <?php endif; ?>

</div>

    <form method="POST">

        <div class="question-box">
            <input type="text" name="question" placeholder="Enter your question" required>
        </div>

        <div class="options">
            <input type="text" name="option1" placeholder="Option 1" required>
            <input type="text" name="option2" placeholder="Option 2" required>
            <input type="text" name="option3" placeholder="Option 3" required>
            <input type="text" name="option4" placeholder="Option 4" required>
        </div>

        <div class="radio-group">
            <label><input type="radio" name="correct" value="1" required> Option 1</label>
            <label><input type="radio" name="correct" value="2"> Option 2</label>
            <label><input type="radio" name="correct" value="3"> Option 3</label>
            <label><input type="radio" name="correct" value="4"> Option 4</label>
        </div>

        <button type="submit">Add Question</button>

    </form>

</div>

</div>

</body>
</html>