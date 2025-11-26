<?php 
session_start();

if (isset($_SESSION['id']) && isset($_GET['order_id'])) {
    include "db_conn.php";
    
    $order_id = $_GET['order_id'];
    $user_id = $_SESSION['id'];
    
    // Get order details
    $sql = "SELECT o.*, u.fname, u.username 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.id = ? AND o.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        header("Location: shop.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="shop.php">Flower Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Shop</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Order Confirmation</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h5>Thank you for your order!</h5>
                            <p>Your order has been successfully placed.</p>
                            <?php if(isset($_GET['receipt'])): ?>
                                <?php if($_GET['receipt'] == 'sent'): ?>
                                    <p>An e-receipt has been sent to your email address.</p>
                                <?php else: ?>
                                    <p class="text-warning">There was an error sending your e-receipt. Please contact customer service.</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Order Details</h5>
                                <p><strong>Order ID:</strong> #<?=$order['id']?></p>
                                <p><strong>Date:</strong> <?=date('F j, Y', strtotime($order['created_at']))?></p>
                                <p><strong>Status:</strong> <span class="badge bg-warning"><?=ucfirst($order['status'])?></span></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Shipping Information</h5>
                                <p><strong>Name:</strong> <?=$order['fname']?></p>
                                <p><strong>Address:</strong> <?=$order['shipping_address']?></p>
                                <p><strong>Payment Method:</strong> <?=ucwords(str_replace('_', ' ', $order['payment_method']))?></p>
                            </div>
                        </div>

                        <h5>Order Items</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT oi.*, f.name, f.image 
                                            FROM order_items oi 
                                            JOIN flowers f ON oi.flower_id = f.id 
                                            WHERE oi.order_id = ?";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute([$order_id]);
                                    $items = $stmt->fetchAll();
                                    
                                    foreach ($items as $item):
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="upload/flowers/<?=$item['image']?>" 
                                                 class="img-thumbnail" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td><?=$item['name']?></td>
                                        <td>RM <?=number_format($item['price'], 2)?></td>
                                        <td><?=$item['quantity']?></td>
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
                        
                        <div class="text-center mt-4">
                            <a href="receipt.php?order_id=<?=$order_id?>" class="btn btn-primary">View Receipt</a>
                            <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } else {
    header("Location: login.php");
    exit;
} ?> 