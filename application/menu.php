<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$restaurantId || $restaurantId < 1) {
    http_response_code(400);
    exit("Invalid restaurant.");
}

$stmt = $pdo->prepare(
    "SELECT id, name, description
     FROM restaurants
     WHERE id = ?"
);
$stmt->execute([$restaurantId]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    http_response_code(404);
    exit("Restaurant not found.");
}

$stmt = $pdo->prepare(
    "SELECT id, name, description, price
     FROM menu_items
     WHERE restaurant_id = ?
     ORDER BY id"
);
$stmt->execute([$restaurantId]);
$menuItems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Swiggy Food Delivery</title>
</head>
<body>

    <h1><?php echo htmlspecialchars($restaurant['name']); ?></h1>

    <p><?php echo htmlspecialchars($restaurant['description'] ?? ''); ?></p>

    <h2>Food Menu</h2>

    <?php foreach ($menuItems as $item): ?>
        <div>
            <h3><?php echo htmlspecialchars($item['name']); ?></h3>

            <p><?php echo htmlspecialchars($item['description'] ?? ''); ?></p>

            <p>Price: ₹<?php echo number_format((float)$item['price'], 2); ?></p>

            <form method="POST" action="cart.php">
                <input type="hidden" name="item_id"
                       value="<?php echo (int)$item['id']; ?>">

                <input type="number" name="quantity"
                       value="1" min="1" max="20" required>

                <button type="submit" name="add_to_cart">
                    Add to Cart
                </button>
            </form>
        </div>
        <hr>
    <?php endforeach; ?>

    <a href="restaurants.php">Back to Restaurants</a> |
    <a href="cart.php">View Cart</a>

</body>
</html>