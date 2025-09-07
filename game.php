<?php
session_start(); // Для отслеживания пользователя

$games = [
    1 => [
        'title' => 'Action Hero',
        'price' => 19.99, // Цена в долларах как число для обработки
        'image' => '/img/game1.png',
        'description' => 'Unleash your inner hero in this action-packed adventure. Battle enemies, explore vast worlds, and save the day!',
        'requirements' => ['OS: Windows 10', 'Processor: Intel i5 or equivalent', 'Memory: 8 GB RAM', 'Graphics: NVIDIA GTX 970'],
        'screenshots' => ['/img/game1-screenshot1.png', '/img/game1-screenshot2.png'],
        'video' => '/video/game1-trailer.mp4'
    ],
    2 => [
        'title' => 'VR Adventure',
        'price' => 24.99,
        'image' => '/img/game2.png',
        'description' => 'Step into a virtual reality world full of mystery and exploration.',
        'requirements' => ['OS: Windows 11', 'Processor: Intel i7', 'Memory: 16 GB RAM', 'Graphics: NVIDIA RTX 2080'],
        'screenshots' => ['/img/game2-screenshot1.png', '/img/game2-screenshot2.png'],
        'video' => '/video/game2-trailer.mp4'
    ],
    3 => [
        'title' => 'Fantasy Quest',
        'price' => 14.99,
        'image' => '/img/game3.png',
        'description' => 'Embark on a magical journey through a fantasy realm.',
        'requirements' => ['OS: Windows 10', 'Processor: Intel i3', 'Memory: 4 GB RAM', 'Graphics: NVIDIA GTX 960'],
        'screenshots' => ['/img/game3-screenshot1.png', '/img/game3-screenshot2.png'],
        'video' => '/video/game3-trailer.mp4'
    ]
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$game = isset($games[$id]) ? $games[$id] : $games[1];

// Проверка покупки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
    // Здесь будет логика оплаты (например, интеграция с платёжной системой)
    $_SESSION['purchased'][] = $id; // Добавляем игру в "библиотеку" пользователя
    header("Location: /library.php"); // Перенаправляем в библиотеку
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $game['title']; ?> - Game Website</title>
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

        <section class="store container game-details">
            <h1><?php echo $game['title']; ?></h1>
            <div class="game-content">
                <div class="game-media">
                    <img src="<?php echo $game['image']; ?>" alt="<?php echo $game['title']; ?>" class="main-image">
                    <div class="media-gallery">
                        <img src="<?php echo $game['screenshots'][0]; ?>" alt="Screenshot 1">
                        <img src="<?php echo $game['screenshots'][1]; ?>" alt="Screenshot 2">
                        <video controls>
                            <source src="<?php echo $game['video']; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                <div class="game-info">
                    <h3>About This Game</h3>
                    <p><?php echo $game['description']; ?></p>
                    <h3>System Requirements</h3>
                    <ul>
                        <?php foreach ($game['requirements'] as $req) { echo "<li>$req</li>"; } ?>
                    </ul>
                    <p class="price">Price: $<?php echo number_format($game['price'], 2); ?></p>
                    <form method="POST">
                        <button type="submit" name="buy" class="buy-btn">Buy Now</button>
                    </form>
                </div>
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