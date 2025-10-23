<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #1e1e2f, #2b1055, #7597de);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  font-family: 'Poppins', sans-serif;
  overflow: hidden;
}

/* Animated background circles */
body::before, body::after {
  content: "";
  position: absolute;
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, rgba(255,255,255,0.15), transparent);
  border-radius: 50%;
  animation: float 8s ease-in-out infinite;
}
body::after {
  top: 20%;
  right: 15%;
  animation-delay: 3s;
}
body::before {
  bottom: 15%;
  left: 10%;
}

@keyframes float {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-20px) scale(1.1); }
}

/* Glass card */
.glass-card {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 1.5rem;
  padding: 3rem 2.5rem;
  text-align: center;
  box-shadow: 0 8px 32px rgba(0,0,0,0.3);
  animation: fadeUp 0.8s ease forwards;
  width: 380px;
}

.glass-card h3 {
  font-weight: 600;
  color: #f8f9fa;
  margin-bottom: 1rem;
}

.glass-card span {
  color: #ffd43b;
}

.glass-card p {
  color: #ddd;
  margin-bottom: 2rem;
  font-size: 0.95rem;
}

.btn {
  border-radius: 0.6rem;
  padding: 0.7rem 1.2rem;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn-primary {
  background: linear-gradient(90deg, #007bff, #6610f2);
  border: none;
}
.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}
.btn-outline-light:hover {
  background: rgba(255,255,255,0.2);
  transform: translateY(-2px);
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="glass-card">
  <h3>👋 Hello, <span><?= htmlspecialchars($user['username']) ?></span></h3>
  <p>Welcome back to your space! What would you like to do today?</p>
  <div class="d-grid gap-2">
    <a href="all_users.php" class="btn btn-primary">View All Users</a>
    <a href="logout.php" class="btn btn-outline-light">Logout</a>
  </div>
</div>

</body>
</html>
