<?php
require_once '../config.php';

// Check if admin
if (!isAdmin()) {
    setFlashMessage('error', 'Access denied');
    redirect('../index.php');
}

$orderId = $_GET['id'] ?? 0;

if (!$orderId) {
    redirect('orders.php');
}

// Get order
$stmt = $pdo->prepare("
    SELECT o.*, u.email, u.first_name, u.last_name, u.phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    setFlashMessage('error', 'Order not found');
    redirect('orders.php');
}

// Get order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

$statusClass = match($order['status']) {
    'pending' => 'status-pending',
    'processing' => 'status-processing',
    'shipped' => 'status-shipped',
    'delivered' => 'status-delivered',
    'cancelled' => 'status-cancelled',
    default => 'status-pending'
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - NeuroBit Labs Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="../index.php" class="logo">
                <i class="fas fa-microchip"></i> NeuroBit Labs
            </a>
            
            <ul class="admin-nav">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                <li><a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Site</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-file-invoice"></i> Order Details</h1>
                <a href="orders.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Order Info -->
                <div>
                    <div class="checkout-form" style="margin-bottom: 30px;">
                        <div class="form-section">
                            <h3>Order Information</h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Order Number</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($order['order_number']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Order Date</p>
                                    <p style="font-weight: 600;"><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Status</p>
                                    <span class="order-status <?php echo $statusClass; ?>"><?php echo ucfirst($order['status']); ?></span>
                                </div>
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Payment Method</p>
                                    <p style="font-weight: 600;"><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h3>Customer Information</h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Name</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? '')); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Email</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($order['email']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 4px;">Phone</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h3>Shipping Address</h3>
                            <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                            <p style="margin-top: 10px;">
                                <strong><?php echo htmlspecialchars($order['shipping_city']); ?></strong>, 
                                <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                            </p>
                        </div>
                        
                        <?php if ($order['notes']): ?>
                        <div class="form-section">
                            <h3>Customer Notes</h3>
                            <p style="color: var(--text-muted);"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div>
                    <div class="checkout-summary">
                        <h3>Order Items</h3>
                        
                        <div class="checkout-items">
                            <?php foreach ($items as $item): ?>
                            <div class="checkout-item" style="padding: 15px 0;">
                                <div style="width: 50px; height: 50px; background: var(--dark-light); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-microchip"></i>
                                </div>
                                <div class="checkout-item-info" style="flex: 1;">
                                    <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                    <p><?php echo $item['quantity']; ?> x <?php echo formatCurrency($item['product_price']); ?></p>
                                </div>
                                <div style="font-weight: 600;">
                                    <?php echo formatCurrency($item['subtotal']); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-row total" style="font-size: 24px; margin-top: 20px; padding-top: 20px; border-top: 2px solid var(--dark-lighter);">
                            <span>Total</span>
                            <span><?php echo formatCurrency($order['total_amount']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
