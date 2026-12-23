<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $pdo->beginTransaction();

        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $pdo->prepare(
            "SELECT id, price FROM menu_items
             WHERE id IN ($placeholders)"
        );

        $stmt->execute($ids);
        $items = $stmt->fetchAll();

        if (count($items) !== count($ids)) {
            throw new Exception("One or more cart items are unavailable.");
        }

        $total = 0;

        foreach ($items as $item) {
            $quantity = (int)$_SESSION['cart'][$item['id']];

            if ($quantity < 1 || $quantity > 20) {
                throw new Exception("Invalid item quantity.");
            }

            $total += $item['price'] * $quantity;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, total_amount, status)
             VALUES (?, ?, 'PLACED')"
        );

        $stmt->execute([$_SESSION['user_id'], $total]);

        $orderId = $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            "INSERT INTO order_items
             (order_id, menu_item_id, quantity, price)
             VALUES (?, ?, ?, ?)"
        );

        foreach ($items as $item) {
            $itemStmt->execute([
                $orderId,
                $item['id'],
                $_SESSION['cart'][$item['id']],
                $item['price']
            ]);
        }

        $pdo->commit();

        $_SESSION['cart'] = [];

        header("Location: orders.php?success=1");
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log("Checkout failed: " . $e->getMessage());

        $message = "Unable to place your order. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Swiggy Food Delivery</title>
</head>
<body>

    <h1>Confirm Your Order</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <p>Ready to place your order?</p>

    <form method="POST" action="checkout.php">
        <button type="submit">Place Order</button>
    </form>

    <br>

    <a href="cart.php">Back to Cart</a>

</body>
</html>