<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if (!$_SESSION['user']['is_admin']) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body {
  background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
  min-height: 100vh;
  padding: 40px 0;
  font-family: 'Poppins', sans-serif;
}
.card-container {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 1rem;
  padding: 2rem;
  width: 90%;
  max-width: 1100px;
  margin: auto;
  box-shadow: 0 8px 24px rgba(0,0,0,0.2);
  animation: fadeIn 0.6s ease;
}
h3 {
  font-weight: 600;
  color: #333;
}
.table {
  border-radius: 0.5rem;
  overflow: hidden;
}
.table thead {
  background: #007bff;
  color: white;
}
.table-hover tbody tr {
  transition: all 0.3s ease;
}
.table-hover tbody tr:hover {
  background-color: #f0f8ff;
  transform: scale(1.01);
}
.fade-in {
  animation: fadeIn 0.6s ease forwards;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}
.modal-content {
  border-radius: 1rem;
}
.btn {
  border-radius: 0.5rem;
  transition: 0.3s ease;
}
.btn:hover {
  transform: translateY(-2px);
}
.header-bar {
  background: rgba(255,255,255,0.2);
  backdrop-filter: blur(8px);
  padding: 1rem 1.5rem;
  border-radius: 0.75rem;
  margin-bottom: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header-bar h3 {
  color: white;
  margin: 0;
}
.search-bar {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1.5rem;
}
.search-bar input {
  flex: 1;
}
</style>
</head>
<body>

<div class="card-container">
  <div class="header-bar">
    <h3>👥 Manage Users</h3>
    <button class="btn btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addModal">+ Add User</button>
  </div>

  <div class="search-bar">
    <input type="text" id="search" class="form-control" placeholder="🔍 Search username...">
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead>
        <tr>
          <th>Username</th>
          <th>Firstname</th>
          <th>Lastname</th>
          <th>Admin</th>
          <th>Date Added</th>
        </tr>
      </thead>
      <tbody id="userTable"></tbody>
    </table>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="username" class="form-control mb-2" placeholder="Username">
        <input type="text" id="firstname" class="form-control mb-2" placeholder="First name">
        <input type="text" id="lastname" class="form-control mb-2" placeholder="Last name">
        <input type="password" id="password" class="form-control mb-2" placeholder="Password">
        <input type="password" id="confirm" class="form-control mb-2" placeholder="Confirm password">
        <select id="is_admin" class="form-select mb-2">
          <option value="0">User</option>
          <option value="1">Admin</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="saveUser">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
const userTable = document.getElementById('userTable');
const search = document.getElementById('search');
const saveUser = document.getElementById('saveUser');

async function loadUsers(keyword = '') {
  const res = await fetch(`api.php?action=search&keyword=${keyword}`);
  const data = await res.json();
  userTable.innerHTML = data.map(u => `
    <tr class="fade-in">
      <td>${u.username}</td>
      <td>${u.firstname}</td>
      <td>${u.lastname}</td>
      <td>${u.is_admin == 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
      <td>${u.date_added ?? ''}</td>
    </tr>`).join('');
}

search.addEventListener('input', e => loadUsers(e.target.value));

saveUser.addEventListener('click', async () => {
  const username = document.getElementById('username').value.trim();
  const firstname = document.getElementById('firstname').value.trim();
  const lastname = document.getElementById('lastname').value.trim();
  const password = document.getElementById('password').value.trim();
  const confirm = document.getElementById('confirm').value.trim();
  const is_admin = document.getElementById('is_admin').value;

  const data = { username, firstname, lastname, password, confirm, is_admin };

  const res = await fetch('api.php?action=add_user', { 
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });

  const json = await res.json();
  Swal.fire(json.status === 'success' ? '✅ Success' : '⚠️ Error', json.message, json.status);

  if (json.status === 'success') {
    loadUsers();
    document.querySelector('#addModal .btn-close').click();
  }
});

loadUsers();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
