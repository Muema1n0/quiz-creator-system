<?php
session_start();
require_once "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = "";

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];

    // If password is filled, update it
    if (!empty($_POST["password"])) {
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
        $stmt->execute([$username, $email, $password, $user_id]);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
        $stmt->execute([$username, $email, $user_id]);
    }

    $message = "Profile updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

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
    background: linear-gradient(135deg, #0f172a, #1e293b);
    display: flex;
    flex-direction: column;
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
    width: 420px;
    max-width: 95%;
    margin: auto;
    margin-top: 60px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.95);
    color: #0f172a;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 15px;
}

/* MESSAGE */
.success {
    background: #10b981;
    color: white;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 15px;
    font-size: 13px;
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

/* LABEL */
label {
    font-size: 12px;
    color: #64748b;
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

    <div class="card">

        <h2>Edit Profile</h2>

        <?php if ($message): ?>
            <div class="success"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <label>New Password (optional)</label>
            <input type="password" name="password" placeholder="Leave blank to keep current password">

            <button type="submit">Save Changes</button>

        </form>

    </div>

</div>

</body>
</html>