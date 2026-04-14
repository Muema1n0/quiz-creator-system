<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$quiz_id = $_GET["id"] ?? null;

$stmt = $conn->prepare("SELECT * FROM quizzes WHERE id = ? AND status='published'");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) die("Quiz not available");

// Questions
$stmt = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Answers
$answers = [];
$stmt = $conn->prepare("SELECT * FROM answers WHERE question_id IN (SELECT id FROM questions WHERE quiz_id=?)");
$stmt->execute([$quiz_id]);

foreach ($stmt as $row) {
    $answers[$row['question_id']][] = $row;
}

// Timer logic
$time_per_q = $quiz['difficulty'] == 'easy' ? 60 : ($quiz['difficulty']=='medium' ? 30 : 15);
$total_time = count($questions) * $time_per_q;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;

    foreach ($_POST["answers"] as $qid => $aid) {
        $stmt = $conn->prepare("SELECT is_correct FROM answers WHERE id=?");
        $stmt->execute([$aid]);
        if ($stmt->fetchColumn()) $score++;
    }

    $total = count($questions);

    $stmt = $conn->prepare("INSERT INTO results (user_id, quiz_id, score, total) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION["user_id"], $quiz_id, $score, $total]);

    header("Location: quiz_result.php?score=$score&total=$total");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($quiz['title']) ?></title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
    min-height: 100vh;
}

/* TIMER */
.timer {
    position: sticky;
    top: 0;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(10px);
    color: white;
    text-align: center;
    padding: 12px;
    font-weight: 600;
    font-size: 16px;
}

/* CONTAINER */
.container {
    max-width: 800px;
    margin: 30px auto;
    padding: 20px;
}

/* TITLE */
h2 {
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

/* QUESTION CARD */
.question {
    background: rgba(255,255,255,0.95);
    padding: 20px;
    border-radius: 16px;
    margin-bottom: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}

/* QUESTION TEXT */
.question p {
    font-weight: 600;
    margin-bottom: 12px;
    color: #1e293b;
}

/* OPTIONS */
.option {
    display: block;
    padding: 10px 12px;
    margin: 8px 0;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s ease;
    background: #fff;
}

.option:hover {
    border-color: #2563eb;
    transform: translateX(5px);
}

.option input {
    margin-right: 10px;
}

/* SUBMIT */
button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 20px;
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(16,185,129,0.3);
}
</style>
</head>

<body>

<div class="timer" id="timer">
    Loading timer...
</div>

<h2><?= htmlspecialchars($quiz['title']) ?></h2>

<div class="container">

<form method="POST">

<?php foreach ($questions as $q): ?>
    <div class="question">

        <p><?= htmlspecialchars($q['question_text']) ?></p>

        <?php foreach ($answers[$q['id']] as $a): ?>
            <label class="option">
                <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $a['id'] ?>" required>
                <?= htmlspecialchars($a['answer_text']) ?>
            </label>
        <?php endforeach; ?>

    </div>
<?php endforeach; ?>

<button type="submit">Submit Quiz</button>

</form>

</div>

<script>
let time = <?= $total_time ?>;

function tick() {
    let m = Math.floor(time / 60);
    let s = time % 60;

    document.getElementById("timer").innerText =
        `Time Remaining: ${m}:${s < 10 ? '0' + s : s}`;

    if (time-- <= 0) {
        document.forms[0].submit();
    }

    setTimeout(tick, 1000);
}

tick();
</script>

</body>
</html>