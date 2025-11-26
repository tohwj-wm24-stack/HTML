<?php
session_start();
require_once 'config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if order ID is provided
if (!isset($_GET['id'])) {
    header('Location: order-history.php');
    exit();
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get order details with flower information
$query = "SELECT o.*, f.name as flower_name, f.image_path, f.price as flower_price, f.description as flower_description
          FROM orders o 
          JOIN flowers f ON o.flower_id = f.id 
          WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: order-history.php');
    exit();
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order Details</h2>
            <a href="order-history.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back to Order History
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img src="<?php echo htmlspecialchars($order['image_path']); ?>" 
                             class="img-fluid rounded" 
                             alt="<?php echo htmlspecialchars($order['flower_name']); ?>"
                             style="max-height: 300px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <h3 class="card-title"><?php echo htmlspecialchars($order['flower_name']); ?></h3>
                        <div class="mb-4">
                            <span class="badge <?php 
                                echo $order['status'] === 'completed' ? 'bg-success' : 
                                    ($order['status'] === 'pending' ? 'bg-warning' : 'bg-danger'); 
                            ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
                                <p><strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
                                <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Unit Price:</strong> $<?php echo number_format($order['flower_price'], 2); ?></p>
                                <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h5>Flower Description</h5>
                            <p><?php echo htmlspecialchars($order['flower_description']); ?></p>
                        </div>

                        <?php if ($order['status'] === 'pending'): ?>
                            <div class="mt-3">
                                <a href="cancel-order.php?id=<?php echo $order['id']; ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Are you sure you want to cancel this order?')">
                                    <i class="fas fa-times"></i> Cancel Order
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 