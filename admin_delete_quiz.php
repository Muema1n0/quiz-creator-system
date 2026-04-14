<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$quiz_id = $_GET["id"] ?? null;

if (!$quiz_id) {
    header("Location: admin_manage_quizzes.php");
    exit();
}

try {
    // Step 1: Get all questions for this quiz
    $stmt = $conn->prepare("SELECT id FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Step 2: Delete answers first (important for DB integrity)
    foreach ($questions as $q) {
        $stmt = $conn->prepare("DELETE FROM answers WHERE question_id = ?");
        $stmt->execute([$q['id']]);
    }

    // Step 3: Delete questions
    $stmt = $conn->prepare("DELETE FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);

    // Step 4: Delete results (optional but recommended)
    $stmt = $conn->prepare("DELETE FROM results WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);

    // Step 5: Delete quiz
    $stmt = $conn->prepare("DELETE FROM quizzes WHERE id = ?");
    $stmt->execute([$quiz_id]);

    // Redirect back
    header("Location: admin_manage_quizzes.php?deleted=1");
    exit();

} catch (Exception $e) {
    echo "Error deleting quiz: " . $e->getMessage();
}
?>