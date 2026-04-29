<?php
require_once 'auth_functions.php';

function flashSet($key, $message) {
    ensureSessionStarted();
    $_SESSION['flash'][$key] = $message;
}

function flashGet($key) {
    ensureSessionStarted();
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}
?>
