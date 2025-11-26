<?php
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "db_conn.php";

// Get all orders with user information
$sql = "SELECT o.*, u.fname, u.username, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Orders</title>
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
                        <h4 class="mb-0">Order List</h4>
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

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Email</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Order Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($orders) > 0): ?>
                                        <?php foreach($orders as $order): ?>
                                            <tr>
                                                <td><?=htmlspecialchars($order['id'])?></td>
                                                <td><?=htmlspecialchars($order['fname'])?> (<?=htmlspecialchars($order['username'])?>)</td>
                                                <td><?=htmlspecialchars($order['email'])?></td>
                                                <td>RM <?=number_format($order['total_amount'], 2)?></td>
                                                <td>
                                                    <span class="badge bg-<?=$order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'danger')?>">
                                                        <?=ucfirst(htmlspecialchars($order['status']))?>
                                                    </span>
                                                </td>
                                                <td><?=date('d M Y H:i', strtotime($order['created_at']))?></td>
                                                <td>
                                                    <a href="admin-order-details.php?id=<?=$order['id']?>" class="btn btn-sm btn-info">View Details</a>
                                                    <?php if($order['status'] === 'pending'): ?>
                                                        <a href="php/update-order-status.php?id=<?=$order['id']?>&status=completed" class="btn btn-sm btn-success">Complete</a>
                                                        <a href="php/update-order-status.php?id=<?=$order['id']?>&status=cancelled" class="btn btn-sm btn-danger">Cancel</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No orders found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 