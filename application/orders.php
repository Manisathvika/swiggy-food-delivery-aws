<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, total_amount, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Swiggy Food Delivery</title>
</head>
<body>

    <h1>My Orders</h1>

    <?php if (isset($_GET['success'])): ?>
        <p>Your order was placed successfully!</p>
    <?php endif; ?>

    <?php if (empty($orders)): ?>

        <p>You haven't placed any orders yet.</p>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <div>
                <h3>Order #<?php echo (int)$order['id']; ?></h3>

                <p>Total: ₹<?php echo number_format((float)$order['total_amount'], 2); ?></p>

                <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>

                <p>Date: <?php echo htmlspecialchars($order['created_at']); ?></p>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="restaurants.php">Back to Restaurants</a> |
    <a href="logout.php">Logout</a>

</body>
</html>