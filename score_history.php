<?php
session_start();
require_once "database.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
SELECT q.title, r.score, r.total, r.taken_at
FROM results r
JOIN quizzes q ON r.quiz_id=q.id
WHERE r.user_id=?
ORDER BY r.taken_at DESC
");
$stmt->execute([$user_id]);
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Score History</title>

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
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1e293b;
    font-size: 26px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    padding: 12px;
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
    border-bottom: 2px solid #e2e8f0;
}

td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b;
}

/* ROW HOVER */
tr:hover {
    background: #f8fafc;
}

/* SCORE BADGES */
.badge {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.good { background: #10b981; }
.mid { background: #f59e0b; }
.bad { background: #ef4444; }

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

<h2>Your Performance History </h2>

<table>
<tr>
    <th>Quiz</th>
    <th>Score</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php foreach ($data as $row): ?>

<?php
$percent = ($row['total'] > 0) ? ($row['score'] / $row['total']) * 100 : 0;

if ($percent >= 80) {
    $class = "good";
    $status = "Excellent";
} elseif ($percent >= 50) {
    $class = "mid";
    $status = "Average";
} else {
    $class = "bad";
    $status = "Weak";
}
?>

<tr>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= $row['score'] ?>/<?= $row['total'] ?></td>
    <td><span class="badge <?= $class ?>"><?= $status ?></span></td>
    <td><?= $row['taken_at'] ?></td>
</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>