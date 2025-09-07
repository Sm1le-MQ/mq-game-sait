<?php
session_start();

$games = [
    1 => ['title' => 'Action Hero', 'price' => 19.99],
    2 => ['title' => 'VR Adventure', 'price' => 24.99],
    3 => ['title' => 'Fantasy Quest', 'price' => 14.99]
];

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    header("Location: /buy.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    foreach ($cart as $id => $game) {
        $_SESSION['purchased'][] = $id;
    }
    unset($_SESSION['cart']);
    header("Location: /library.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Game Website</title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
    <div class="wrapper">
        <header class="container">
            <span class="logo">Mosquito</span>
            <nav>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/about.php">About us</a></li>
                    <li><a href="/portfolia.php">Portfolio</a></li>
                    <li><a href="/reg.php">Register</a></li>
                    <li><a href="/auth.php">Login</a></li>
                    <li class="btn"><a href="/contacts.php">Contacts</a></li>
                    <li class="btn"><a href="/buy.php">Buy Games</a></li> 
                </ul>
            </nav>
        </header>

        <section class="store container">
            <h1>Checkout</h1>
            <div class="purchase-details">
                <?php foreach ($cart as $id => $game): ?>
                    <div class="game-item">
                        <h3><?php echo $game['title']; ?></h3>
                        <p>Price: $<?php echo number_format($game['price'], 2); ?></p>
                    </div>
                <?php endforeach; ?>
                <form method="POST">
                    <button type="submit" name="confirm" class="buy-btn">Confirm Purchase</button>
                </form>
            </div>
        </section>
    </div>

    <footer>
        <div class="blocks container">
            <div>
                <span class="logo">Mosquito</span>
                
            </div>
            <div>
                <h4>About us</h4>
                <ul>
                    <li>Zeux</li>
                    <li>Portfolio</li>
                    <li>Careers</li>
                    <li>Contact us</li>
                </ul>
            </div>
            <div>
                <h4>Contact us</h4>
                
                <p>+7057264872</p>
            </div>
        </div>
        <hr>
        <p>Copyright ® 2024 Mosquito All rights Reserved</p>
    </footer>
</body>
</html>