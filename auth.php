<?php
session_start();

$users = [
    'admin'    => ['password' => 'admin123', 'name' => 'Admin User',    'role' => 'Librarian'],
    'jdelacruz'=> ['password' => 'library1', 'name' => 'Juan Dela Cruz','role' => 'Student'],
];

function login(string $username, string $password, array $users): array {
    if (empty(trim($username)) || empty(trim($password))) {
        return ['success' => false, 'error' => 'All fields are required.'];
    }

    if (!isset($users[$username])) {
        return ['success' => false, 'error' => 'Invalid username or password.'];
    }

    if ($users[$username]['password'] !== $password) {
        return ['success' => false, 'error' => 'Invalid username or password.'];
    }

    return ['success' => true, 'user' => array_merge(['username' => $username], $users[$username])];
}

function requireLogin(): void {
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
}