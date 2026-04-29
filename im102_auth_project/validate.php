<?php
// validate.php

function validateRegistration($data) {
    $errors = [];

    // Check username
    if (empty($data['username'])) {
        $errors[] = "Username is required";
    } elseif (strlen($data['username']) < 3) {
        $errors[] = "Username must be at least 3 characters";
    } elseif (strlen($data['username']) > 20) {
        $errors[] = "Username must be less than 20 characters";
    } elseif (!ctype_alnum($data['username'])) {
        $errors[] = "Username must be alphanumeric only";
    }

    // Check email
    if (empty($data['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid";
    }

    // Check password
    if (empty($data['password'])) {
        $errors[] = "Password is required";
    } elseif (strlen($data['password']) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    // Check full name
    if (empty($data['full_name'])) {
        $errors[] = "Full name is required";
    } else {
        $len = mb_strlen(trim($data['full_name']));
        if ($len < 2) {
            $errors[] = "Full name must be at least 2 characters";
        } elseif ($len > 50) {
            $errors[] = "Full name must be less than 50 characters";
        }
    }

    return $errors;
}

function validateLogin($data) {
    $errors = [];

    if (empty($data['username'])) {
        $errors[] = "Username is required";
    }

    if (empty($data['password'])) {
        $errors[] = "Password is required";
    }

    return $errors;
}

function logError($message) {
    $date = date('Y-m-d H:i:s');
    $logMessage = "[$date] $message\n";
    @file_put_contents('error.txt', $logMessage, FILE_APPEND);
}

function validatePasswordMatch($password, $confirmPassword) {
    if ($password !== $confirmPassword) {
        return "Passwords do not match!";
    }
    return null;
}

function validatePost($data) {
    $errors = [];
    $content = trim($data['content'] ?? '');

    if ($content === '') {
        $errors[] = "Post content is required";
    } elseif (mb_strlen($content) > 500) {
        $errors[] = "Post must be less than 500 characters";
    }

    return $errors;
}

function validateComment($data) {
    $errors = [];
    $content = trim($data['content'] ?? '');

    if ($content === '') {
        $errors[] = "Comment is required";
    } elseif (mb_strlen($content) > 200) {
        $errors[] = "Comment must be less than 200 characters";
    }

    return $errors;
}

function validateProfile($data) {
    $errors = [];
    $fullName = trim($data['full_name'] ?? '');

    if ($fullName === '') {
        $errors[] = "Full name is required";
    } else {
        $len = mb_strlen($fullName);
        if ($len < 2) {
            $errors[] = "Full name must be at least 2 characters";
        } elseif ($len > 50) {
            $errors[] = "Full name must be less than 50 characters";
        }
    }

    return $errors;
}
?>
