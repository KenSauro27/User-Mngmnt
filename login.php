<?php session_start(); if (isset($_SESSION['user'])) header("Location: index.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4">
<div class="container">
<h3>Login</h3>
<input type="text" id="username" class="form-control mb-2" placeholder="Username">
<input type="password" id="password" class="form-control mb-2" placeholder="Password">
<button class="btn btn-success" id="loginBtn">Login</button>
<a href="register.php" class="ms-3">Register</a>
</div>

<script>
loginBtn.addEventListener('click', async () => {
    const data = { username: username.value, password: password.value };
    const res = await fetch('api.php?action=login', { method: 'POST', body: JSON.stringify(data) });
    const json = await res.json();
    Swal.fire(json.status === 'success' ? 'Success' : 'Error', json.message, json.status)
    .then(() => { if (json.status === 'success') window.location = 'index.php'; });
});
</script>
</body>
</html>
