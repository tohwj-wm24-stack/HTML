<?php
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin-orders.php");
    exit;
}

include "db_conn.php";

$order_id = $_GET['id'];

// Get order details with user information
$sql = "SELECT o.*, u.fname, u.username, u.email, u.phone, u.address 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: admin-orders.php?error=Order not found");
    exit;
}

// Get order items
$sql = "SELECT oi.*, f.name, f.image 
        FROM order_items oi 
        JOIN flowers f ON oi.flower_id = f.id 
        WHERE oi.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="admin-dashboard.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin-dashboard.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-list.php">Admins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="php\add-flower.php">Flowers</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Order Details #<?=htmlspecialchars($order['id'])?></h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                <?=htmlspecialchars($_GET['success'])?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?=htmlspecialchars($_GET['error'])?>
                            </div>
                        <?php endif; ?>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Customer Information</h5>
                                <p><strong>Name:</strong> <?=htmlspecialchars($order['fname'])?> (<?=htmlspecialchars($order['username'])?>)</p>
                                <p><strong>Email:</strong> <?=htmlspecialchars($order['email'])?></p>
                                <p><strong>Phone:</strong> <?=htmlspecialchars($order['phone'])?></p>
                                <p><strong>Address:</strong> <?=htmlspecialchars($order['address'])?></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Order Information</h5>
                                <p><strong>Order Date:</strong> <?=date('d M Y H:i', strtotime($order['created_at']))?></p>
                                <p><strong>Status:</strong> 
                                    <span class="badge bg-<?=$order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'danger')?>">
                                        <?=ucfirst(htmlspecialchars($order['status']))?>
                                    </span>
                                </p>
                                <p><strong>Total Amount:</strong> RM <?=number_format($order['total_amount'], 2)?></p>
                            </div>
                        </div>

                        <h5>Order Items</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($items as $item): ?>
                                        <tr>
                                            <td>
                                                <img src="../upload/<?=htmlspecialchars($item['image'])?>" 
                                                     alt="<?=htmlspecialchars($item['name'])?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            </td>
                                            <td><?=htmlspecialchars($item['name'])?></td>
                                            <td>RM <?=number_format($item['price'], 2)?></td>
                                            <td><?=htmlspecialchars($item['quantity'])?></td>
                                            <td>RM <?=number_format($item['price'] * $item['quantity'], 2)?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                        <td><strong>RM <?=number_format($order['total_amount'], 2)?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mt-4">
                            <a href="admin-orders.php" class="btn btn-secondary">Back to Orders</a>
                            <?php if($order['status'] === 'pending'): ?>
                                <a href="php/update-order-status.php?id=<?=$order['id']?>&status=completed" class="btn btn-success">Complete Order</a>
                                <a href="php/update-order-status.php?id=<?=$order['id']?>&status=cancelled" class="btn btn-danger">Cancel Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 