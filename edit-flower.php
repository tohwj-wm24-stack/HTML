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

$error_message = '';
$success_message = '';

// Get flower data if editing
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM flowers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $flower = $result->fetch_assoc();
    
    if (!$flower) {
        header('Location: admin-flowers-list.php');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    // Handle image upload if new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/flowers/";
        if (!file_exists($target_dir)) {
            if (!mkdir($target_dir, 0777, true)) {
                $error_message = "Failed to create upload directory.";
            }
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Check if file is an image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Update with new image
                $stmt = $conn->prepare("UPDATE flowers SET name = ?, description = ?, price = ?, category = ?, image_path = ? WHERE id = ?");
                $stmt->bind_param("ssdssi", $name, $description, $price, $category, $target_file, $id);
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error_message = "File is not an image.";
        }
    } else {
        // Update without changing image
        $stmt = $conn->prepare("UPDATE flowers SET name = ?, description = ?, price = ?, category = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $category, $id);
    }
    
    if (empty($error_message)) {
        if ($stmt->execute()) {
            header("Location: admin-flowers-list.php?success=1");
            exit();
        } else {
            $error_message = "Error updating flower: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flower</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Flower</h2>
            <a href="admin-flowers-list.php" class="btn btn-secondary">Back to List</a>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="mt-4">
            <input type="hidden" name="id" value="<?php echo $flower['id']; ?>">
            
            <div class="mb-3">
                <label for="name" class="form-label">Flower Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?php echo htmlspecialchars($flower['name']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" 
                          rows="3" required><?php echo htmlspecialchars($flower['description']); ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" 
                       step="0.01" value="<?php echo $flower['price']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-control" id="category" name="category" required>
                    <option value="bouquet" <?php echo $flower['category'] === 'bouquet' ? 'selected' : ''; ?>>Bouquet</option>
                    <option value="single" <?php echo $flower['category'] === 'single' ? 'selected' : ''; ?>>Single Flower</option>
                    <option value="arrangement" <?php echo $flower['category'] === 'arrangement' ? 'selected' : ''; ?>>Arrangement</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Current Image</label>
                <div>
                    <img src="<?php echo $flower['image_path']; ?>" 
                         alt="<?php echo htmlspecialchars($flower['name']); ?>" 
                         style="width: 200px; height: 200px; object-fit: cover;">
                </div>
                <label for="image" class="form-label mt-2">New Image (optional)</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Update Flower</button>
                <a href="admin-flowers-list.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 