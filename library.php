<?php
session_start();

$games = [
    1 => ['title' => 'Action Hero', 'image' => '/img/game1.png'],
    2 => ['title' => 'VR Adventure', 'image' => '/img/game2.png'],
    3 => ['title' => 'Fantasy Quest', 'image' => '/img/game3.png']
];

$purchased = isset($_SESSION['purchased']) ? $_SESSION['purchased'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Library - Game Website</title>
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
                    <li><a href="/auth.php">Авторизация</a></li>
                    <li class="btn"><a href="/contacts.php">Contacts</a></li>
                    <li class="btn"><a href="/buy.php">Buy Games</a></li> 
                </ul>
            </nav>
        </header>

        <section class="store container">
            <h1>Your Library</h1>
            <?php if (empty($purchased)): ?>
                <p>You haven't purchased any games yet. Visit the <a href="/buy.php">store</a> to get started!</p>
            <?php else: ?>
                <div class="games-catalog">
                    <?php foreach ($purchased as $game_id): ?>
                        <?php if (isset($games[$game_id])): ?>
                            <div class="game-item">
                                <img src="<?php echo $games[$game_id]['image']; ?>" alt="<?php echo $games[$game_id]['title']; ?>">
                                <h3><?php echo $games[$game_id]['title']; ?></h3>
                                <button class="buy-btn" onclick="alert('Download not implemented yet!')">Play</button>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
                <p>Mosquito game industry.</p>
                <p>+7057264872</p>
            </div>
        </div>
        <hr>
        <p>Copyright ® 2024 Mosquito All rights Reserved</p>
    </footer>
</body>
</html>