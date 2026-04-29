<?php
// upload.php

function uploadProfilePicture($file) {
    // Check if file exists
    if ($file['error'] === 4) {
        return ['error' => 'No file selected'];
    }

    // Check for upload error
    if ($file['error'] !== 0) {
        return ['error' => 'Upload failed. Error code: ' . $file['error']];
    }

    // Check file size (max 2MB)
    $maxSize = 2 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return ['error' => 'File too big! Max 2MB only.'];
    }

    // Check file type (only images)
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes, true)) {
        return ['error' => 'Only JPG, PNG, GIF allowed!'];
    }

    // Create folder if not exists
    if (!is_dir('uploads/profiles')) {
        mkdir('uploads/profiles', 0755, true);
    }

    // Generate safe filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'profile_' . uniqid() . '.' . $extension;

    // Move file to uploads folder
    $destination = 'uploads/profiles/' . $newName;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $newName];
    }

    return ['error' => 'Failed to save file'];
}
?>
