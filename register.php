<?php
session_start();

// If the user is already logged in, redirect to index.php
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4 bg-light">
<div class="container col-md-4">
    <h3 class="mb-3 text-center">Register</h3>

    <div class="card p-4 shadow-sm">
        <input type="text" id="username" class="form-control mb-2" placeholder="Username">
        <input type="text" id="firstname" class="form-control mb-2" placeholder="First name">
        <input type="text" id="lastname" class="form-control mb-2" placeholder="Last name">
        <input type="password" id="password" class="form-control mb-2" placeholder="Password">
        <input type="password" id="confirm" class="form-control mb-3" placeholder="Confirm password">

        <button class="btn btn-primary w-100" id="registerBtn">Register</button>
        <a href="login.php" class="d-block text-center mt-3">Already have an account? Login</a>
    </div>
</div>

<script>
document.getElementById('registerBtn').addEventListener('click', async () => {
    const username = document.getElementById('username').value.trim();
    const firstname = document.getElementById('firstname').value.trim();
    const lastname = document.getElementById('lastname').value.trim();
    const password = document.getElementById('password').value.trim();
    const confirm = document.getElementById('confirm').value.trim();

    // Client-side validation before sending
    if (!username || !firstname || !lastname || !password || !confirm) {
        Swal.fire('Error', 'All fields are required', 'error');
        return;
    }

    const data = { username, firstname, lastname, password, confirm };

    try {
        const res = await fetch('api.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        // Try to parse JSON safely
        const text = await res.text();
        let json;
        try {
            json = JSON.parse(text);
        } catch (e) {
            console.error('Invalid JSON from server:', text);
            Swal.fire('Error', 'Server returned invalid response.', 'error');
            return;
        }

        Swal.fire(json.status === 'success' ? 'Success' : 'Error', json.message, json.status);

        if (json.status === 'success') {
            setTimeout(() => window.location.href = 'login.php', 1500);
        }
    } catch (err) {
        console.error('Fetch error:', err);
        Swal.fire('Error', 'Network or server issue occurred.', 'error');
    }
});
</script>
</body>
</html>
