<?php
session_start();
require_once 'config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header('Location: admin-flowers-list.php');
    exit();
}

$id = (int)$_GET['id'];

// Get flower data to delete image file
$stmt = $conn->prepare("SELECT image_path FROM flowers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$flower = $result->fetch_assoc();

// Delete the flower record
$stmt = $conn->prepare("DELETE FROM flowers WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Delete the image file if it exists
    if ($flower && file_exists($flower['image_path'])) {
        unlink($flower['image_path']);
    }
    header('Location: admin-flowers-list.php?success=2');
} else {
    header('Location: admin-flowers-list.php?error=1');
}
exit(); 