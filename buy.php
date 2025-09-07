<?php
$games = [
    1 => [
        'title' => 'Action Hero',
        'price' => '$19.99',
        'image' => '/img/game1.png'
    ],
    2 => [
        'title' => 'VR Adventure',
        'price' => '$24.99',
        'image' => '/img/game2.png'
    ],
    3 => [
        'title' => 'Fantasy Quest',
        'price' => '$14.99',
        'image' => '/img/game3.png'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Games - Game Website</title>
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
            <h1>Покупайте наши Игры</h1>
            <p>Познакомьтесь с нашей коллекцией и окунитесь в эпические приключения!</p>
            <div class="games-catalog">
                <?php foreach ($games as $game_id => $game): ?>
                    <a href="/game.php?id=<?php echo $game_id; ?>" class="game-item">
                        <img src="<?php echo $game['image']; ?>" alt="<?php echo $game['title']; ?>">
                        <h3><?php echo $game['title']; ?></h3>
                        <p>Price: <?php echo $game['price']; ?></p>
                    </a>
                <?php endforeach; ?>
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