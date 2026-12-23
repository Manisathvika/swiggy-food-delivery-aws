<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$itemId || $itemId < 1 || !$quantity || $quantity < 1 || $quantity > 20) {
        $message = "Invalid food item or quantity.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM menu_items WHERE id = ?");
        $stmt->execute([$itemId]);

        if ($stmt->fetch()) {
            $_SESSION['cart'][$itemId] =
                ($_SESSION['cart'][$itemId] ?? 0) + $quantity;

            $message = "Item added to cart successfully.";
        } else {
            $message = "Food item not found.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {

    $itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

    if ($itemId && $itemId > 0) {
        unset($_SESSION['cart'][$itemId]);
        $message = "Item removed from cart.";
    }
}

$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT id, name, price
         FROM menu_items
         WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);
    $cartItems = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Swiggy Food Delivery</title>
</head>
<body>

    <h1>Your Shopping Cart</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php foreach ($cartItems as $item): ?>

        <?php
        $quantity = $_SESSION['cart'][$item['id']];
        $subtotal = $item['price'] * $quantity;
        $total += $subtotal;
        ?>

        <div>
            <h3><?php echo htmlspecialchars($item['name']); ?></h3>

            <p>Quantity: <?php echo (int)$quantity; ?></p>

            <p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>

            <form method="POST" action="cart.php">
                <input type="hidden" name="item_id"
                       value="<?php echo (int)$item['id']; ?>">

                <button type="submit" name="remove_item">
                    Remove
                </button>
            </form>
        </div>

        <hr>

    <?php endforeach; ?>

    <h2>Total: ₹<?php echo number_format($total, 2); ?></h2>

    <?php if (!empty($cartItems)): ?>
        <a href="checkout.php">Proceed to Checkout</a>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>

    <br><br>

    <a href="restaurants.php">Continue Shopping</a>

</body>
</html>