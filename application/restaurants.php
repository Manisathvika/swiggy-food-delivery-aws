<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

try {
    $stmt = $pdo->query(
        "SELECT id, name, description, image
         FROM restaurants
         ORDER BY id"
    );

    $restaurants = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Restaurant loading failed: " . $e->getMessage());
    http_response_code(500);
    exit("Unable to load restaurants. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants - Swiggy Food Delivery</title>
</head>
<body>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>

    <h2>Available Restaurants</h2>

    <a href="orders.php">My Orders</a> |
    <a href="logout.php">Logout</a>

    <hr>

    <?php foreach ($restaurants as $restaurant): ?>

        <div>
            <h3><?php echo htmlspecialchars($restaurant['name']); ?></h3>

            <p><?php echo htmlspecialchars($restaurant['description'] ?? ''); ?></p>

            <a href="menu.php?id=<?php echo (int)$restaurant['id']; ?>">
                View Menu
            </a>
        </div>

        <hr>

    <?php endforeach; ?>

</body>
</html>