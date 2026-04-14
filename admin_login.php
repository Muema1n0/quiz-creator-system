<?php
session_start();
require_once "database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {
        $_SESSION["admin_id"] = $admin["id"];
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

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
    background: linear-gradient(135deg, #020617, #0f172a, #1e3a8a);
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.4);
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

/* LOGIN CARD */
.container {
    width: 360px;
    max-width: 95%;
    margin: auto;
    margin-top: 80px;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    text-align: center;
    backdrop-filter: blur(10px);
}

/* TITLE */
.container h2 {
    margin-bottom: 20px;
    color: #0f172a;
    font-size: 22px;
    font-weight: 700;
}

/* INPUTS */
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
    background: linear-gradient(90deg, #111827, #1f2937);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

/* ERROR */
.error {
    color: #ef4444;
    margin-bottom: 10px;
    font-size: 14px;
}

/* SECURITY LABEL */
.security {
    margin-top: 12px;
    font-size: 12px;
    color: #64748b;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="admin_create_quiz.php">Create Quiz</a>
    <a href="admin_manage_quizzes.php">Manage Quizzes</a>
    <a href="admin_manage_users.php">Manage Users</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="container">

    <h2>Admin Portal</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Secure Login</button>
    </form>

 
</div>

</body>
</html>