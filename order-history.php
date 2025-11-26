<?php
session_start();
include "db_conn.php";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Get user's orders
$sql = "SELECT o.*, f.name as flower_name, f.image as flower_image 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        JOIN flowers f ON oi.flower_id = f.id 
        WHERE o.user_id = ? 
        ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Flower Shop</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .btn-icon {
            margin-right: 5px;
        }
        .order-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .order-card:hover {
            transform: translateY(-5px);
        }
        .flower-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.9em;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-history"></i> Order History</h2>
            <a href="shop.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left btn-icon"></i> Back to Home
            </a>
        </div>
        
        <?php if (count($orders) === 0): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> You haven't made any orders yet.
                <a href="flowers.php" class="alert-link ms-2">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($orders as $order): ?>
                    <div class="col-md-6">
                        <div class="card order-card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="upload/flowers/<?=htmlspecialchars($order['flower_image'])?>" 
                                             class="flower-image" 
                                             alt="<?=htmlspecialchars($order['flower_name'])?>">
                                    </div>
                                    <div class="col-md-8">
                                        <h5 class="card-title"><?=htmlspecialchars($order['flower_name'])?></h5>
                                        <p class="card-text">
                                            <strong>Order Date:</strong> <?=date('d M Y', strtotime($order['created_at']))?><br>
                                            <strong>Total Amount:</strong> RM <?=number_format($order['total_amount'], 2)?><br>
                                            <strong>Shipping Address:</strong> <?=htmlspecialchars($order['shipping_address'])?><br>
                                            <strong>Payment Method:</strong> <?=htmlspecialchars($order['payment_method'])?>
                                        </p>
                                        <span class="status-badge status-<?=strtolower($order['status'])?>">
                                            <?=htmlspecialchars($order['status'])?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 