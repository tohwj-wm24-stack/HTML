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
    <title>Order Receipt #<?=$order_id?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 20px;
            }
        }
        .receipt-header {
            background-color: #ff69b4;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        .receipt-content {
            padding: 20px;
        }
        .receipt-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .receipt-total {
            font-weight: bold;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ff69b4;
        }
        .receipt-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="receipt-header">
                            <h1>Flower Shop</h1>
                            <h2>Order Receipt</h2>
                        </div>
                        
                        <div class="receipt-content">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4>Order Details</h4>
                                    <p><strong>Order ID:</strong> #<?=$order_id?></p>
                                    <p><strong>Date:</strong> <?=date('F j, Y', strtotime($order['created_at']))?></p>
                                    <p><strong>Status:</strong> <span class="badge bg-warning"><?=ucfirst($order['status'])?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <h4>Shipping Information</h4>
                                    <p><strong>Name:</strong> <?=$order['fname']?></p>
                                    <p><strong>Address:</strong> <?=nl2br(htmlspecialchars($order['shipping_address']))?></p>
                                    <p><strong>Payment Method:</strong> <?=ucwords(str_replace('_', ' ', $order['payment_method']))?></p>
                                </div>
                            </div>

                            <h4>Order Items</h4>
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
                            <div class="receipt-item">
                                <div class="row">
                                    <div class="col-md-2">
                                        <img src="upload/flowers/<?=$item['image']?>" 
                                             class="img-thumbnail" 
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-6">
                                        <h5><?=$item['name']?></h5>
                                        <p>Quantity: <?=$item['quantity']?></p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <p>Price: RM <?=number_format($item['price'], 2)?></p>
                                        <p>Total: RM <?=number_format($item['price'] * $item['quantity'], 2)?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <div class="receipt-total text-end">
                                <h4>Total Amount: RM <?=number_format($order['total_amount'], 2)?></h4>
                            </div>
                        </div>
                        
                        <div class="receipt-footer">
                            <p>Thank you for shopping with us!</p>
                            <p>If you have any questions, please contact our customer service.</p>
                        </div>
                        
                        <div class="text-center mt-4 no-print">
                            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
                            <a href="order-success.php?order_id=<?=$order_id?>" class="btn btn-secondary">Back to Order</a>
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