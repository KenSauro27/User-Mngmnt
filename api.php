<?php
session_start();

// Always return JSON
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 1 if you want to debug PHP errors directly

try {
    // Connect to the database
    $pdo = new PDO("mysql:host=localhost;dbname=user_mgmt;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Determine the requested action
    $action = $_GET['action'] ?? '';

    // -----------------------------
    // REGISTER USER
    // -----------------------------
    if ($action === 'register') {
        $data = json_decode(file_get_contents("php://input"), true);

        $username = trim($data['username'] ?? '');
        $firstname = trim($data['firstname'] ?? '');
        $lastname = trim($data['lastname'] ?? '');
        $password = trim($data['password'] ?? '');
        $confirm = trim($data['confirm'] ?? '');
        $is_admin = 0;

        if (empty($username) || empty($firstname) || empty($lastname) || empty($password) || empty($confirm)) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
            exit;
        }

        if ($password !== $confirm) {
            echo json_encode(['status' => 'error', 'message' => 'Passwords do not match']);
            exit;
        }

        if (strlen($password) < 8) {
            echo json_encode(['status' => 'error', 'message' => 'Password must be at least 8 characters']);
            exit;
        }

        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'Username already exists']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);

        echo json_encode(['status' => 'success', 'message' => 'User registered successfully']);
        exit;
    }

    // -----------------------------
    // LOGIN USER
    // -----------------------------
    if ($action === 'login') {
        $data = json_decode(file_get_contents("php://input"), true);

        $username = trim($data['username'] ?? '');
        $password = trim($data['password'] ?? '');

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'is_admin' => $user['is_admin']
        ];

        echo json_encode(['status' => 'success', 'message' => 'Login successful']);
        exit;
    }

    // -----------------------------
    // SEARCH USER
    // -----------------------------
    if ($action === 'search') {
        $keyword = $_GET['keyword'] ?? '';
        $stmt = $pdo->prepare("SELECT username, firstname, lastname, is_admin, date_added FROM users WHERE username LIKE ?");
        $stmt->execute(["%$keyword%"]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    // -----------------------------
    // ADD USER (ADMIN FUNCTION)
    // -----------------------------
    if ($action === 'add_user') {
        $data = json_decode(file_get_contents("php://input"), true);

        $username = trim($data['username'] ?? '');
        $firstname = trim($data['firstname'] ?? '');
        $lastname = trim($data['lastname'] ?? '');
        $password = trim($data['password'] ?? '');
        $confirm = trim($data['confirm'] ?? '');
        $is_admin = $data['is_admin'] ?? 0;

        if (empty($username) || empty($firstname) || empty($lastname) || empty($password) || empty($confirm)) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
            exit;
        }

        if ($password !== $confirm) {
            echo json_encode(['status' => 'error', 'message' => 'Passwords do not match']);
            exit;
        }

        if (strlen($password) < 8) {
            echo json_encode(['status' => 'error', 'message' => 'Password must be at least 8 characters']);
            exit;
        }

        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'Username already exists']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);

        echo json_encode(['status' => 'success', 'message' => 'User added successfully']);
        exit;
    }

    // -----------------------------
    // INVALID ACTION
    // -----------------------------
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    exit;

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
    exit;
}
?>
