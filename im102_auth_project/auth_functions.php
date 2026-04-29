<?php
// auth_functions.php

function getDbConnection() {
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'im102_db';

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}

// Alias from Week 4 example naming.
function dbConnect() {
    return getDbConnection();
}

function ensureSessionStarted() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function requireLogin() {
    ensureSessionStarted();

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

function requireAdmin() {
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        die('Access Denied. Administrators only.');
    }
}

function isLoggedIn() {
    ensureSessionStarted();
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    ensureSessionStarted();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function hasRole($role) {
    ensureSessionStarted();
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function hasAnyRole($roles) {
    ensureSessionStarted();

    if (!isset($_SESSION['role'])) {
        return false;
    }

    return in_array($_SESSION['role'], $roles, true);
}

function requireRole($role) {
    requireLogin();

    if (!hasRole($role)) {
        die('Access Denied! You need to be ' . $role);
    }
}

function hasColumn($conn, $table, $column) {
    $safeTable = $conn->real_escape_string($table);
    $safeColumn = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `{$safeTable}` LIKE '{$safeColumn}'");
    return $result && $result->num_rows > 0;
}
?>
