<?php
session_start();
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = "Email and password are required.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "SELECT id, name, email, password
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                header("Location: restaurants.php");
                exit;

            } else {
                $message = "Invalid email or password.";
            }

        } catch (PDOException $e) {
            error_log("Login failed: " . $e->getMessage());
            $message = "Unable to log in. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Swiggy Food Delivery</title>
</head>
<body>

    <h1>Login to Your Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="login.php">

        <input type="email" name="email"
               placeholder="Email Address" required>

        <br><br>

        <input type="password" name="password"
               placeholder="Password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>New user? <a href="register.php">Create an account</a></p>

</body>
</html>