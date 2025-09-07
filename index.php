<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Website</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
    <div class="wrapper">
        <header class="container">
        <span class="logo">Mosquito</span>
            <nav>
                <ul>
                    <li class="active"><a href="/">Home</a></li>
                    <li><a href="/about.php">About us</a></li>
                    <li><a href="/portfolia.php">Portfolio</a></li>
                    <li><a href="/reg.php">Register</a></li>
                    <li><a href="/auth.php">Login</a></li>
                    <li class="btn"><a href="/contacts.php">Contacts</a></li>
                    <li class="btn"><a href="/buy.php">Buy games</a></li> 
                </ul>
            </nav>
        </header>

        <!-- Оригинальная секция Hero -->
        <div class="hero container">
            <div class="hero--info">
                <h2>3D game Dev</h2>
                <h1>Добро пожаловать!</h1>
                <p>Mosquito - Это игровой сайт. Играйте для удовольствия. </p>
                <button class="btn">Узнать больше о детальях</button>
            </div>
            <img src="/img/Joystick.svg" alt="">
        </div>

        <!-- Трендовые игры -->
        <div class="container trending">
            <a href="/trending.php" class="see-all">Посмотреть все</a>
            <h3>В Трэнде</h3>
            <div class="games">
                <?php
                require_once "lib/db.php";
                $sql = 'SELECT * FROM trending ORDER BY id LIMIT 4';
                $query = $pdo->prepare($sql);
                $query->execute();
                $games = $query->fetchAll(PDO::FETCH_OBJ);
                foreach($games as $el)
                    echo '
                <div class="block">
                    <img src="/img/'.$el->image.'" alt="">
                    <span><img src="/img/fire.png" alt=""> '.$el->followers.' Followers</span>
                </div>';    
                ?>
            </div>
        </div>

        <!-- Раздел "Новости" -->
        <section class="news container">
            <h3>Последние Новости</h3>
            <a href="/news.php" class="see-all">Посмотреть все</a>
            <div class="news-items">
                <article class="news-item">
                    <img src="/img/news1.jpeg" alt="News 1">
                    <h4>Релизы</h4>
                    <p>Dying lite2 выпустил свой релиз. Успей купить и наслаждаться игрой. Попробуйте выжить в зомби апокалипсе</p>
                    <span class="date">Февраль 20, 2025</span>
                </article>
                <article class="news-item">
                    <img src="/img/news2.jpg" alt="News 2">
                    <h4>Обновление 1.3 Прямо сейчас</h4>
                    <p>Squad - вышел новый Обновление. Улучшение графики, оптимизация,новая фракция</p>
                    <span class="date">Февраль 15, 2025</span>
                </article>
                <article class="news-item">
                    <img src="/img/news3.png" alt="News 3">
                    <h4>Navi выйграл турнир!</h4>
                    <p>Navi снова выйграл турнир в CS:GO!</p>
                    <span class="date">Февраль 10, 2025</span>
                </article>
            </div>
        </section>

        <div class="container big-text">
            <p>Mosquito показал новую игровую индустрию.</p>
        </div>
         
        <div class="container banner">
            <h3>Mosquito</h3>
            <p>Веб-сайт Mosquito был создан в 2024 году чтобы пользователей смогли играть в свои любимые игры без проблем. Мы желаем вам хорошего игрового ностроения. </p>
            <img src="/img/banner.png" alt="">
        </div>
    </div> 

    <div class="features">
        <div class="container">
            <h3>Воспользуйтесь нашим удобным сайтом.</h3>
            <div class="info">
                <div class="block">
                    <img src="/img/feature1.png" alt="">
                    <p>Разработка мобильных игр</p>
                    <img src="/img/Vector.png" alt="">
                </div>
                <div class="block">
                    <img src="/img/feauter2.png" alt="">
                    <p>Разработка компьютерных игр</p>
                    <img src="/img/Vector.png" alt="">
                </div>
                <div class="block">
                    <img src="/img/feauter3.png" alt="">
                    <p>Разработка игр для PS4</p>
                    <img src="/img/Vector.png" alt="">
                </div>
                <div class="block">
                    <img src="/img/feauter4.png" alt="">
                    <p>Решения для R/VR</p>
                    <img src="/img/Vector.png" alt="">
                </div>
                <div class="block">
                    <img src="/img/feauter5.png" alt="">
                    <p>AR/VR Дезайн</p>
                    <img src="/img/Vector.png" alt="">
                </div>
                <div class="block">
                    <img src="/img/feauter6.png" alt="">
                    <p>3D Модель</p>
                    <img src="/img/Vector.png" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper">
        <div class="container projects">
            <h3>Другие проэкты</h3>
            <div class="images">
                <img src="/img/photo1.png" alt="">
                <img src="/img/photo2.png" alt="">
                <img src="/img/photo3.png" alt="">
            </div>
            <div class="images">
                <img src="/img/photo4.png" alt="">
                <img src="/img/photo5.png" alt="">
                <img src="/img/photo6.png" alt="">
            </div>
            <a href="#" class="see-all">Посмотреть все</a>
        </div>

        <div class="container email">
            <h3>Mosquito</h3>
            <p>Mosquito испольнить вашу детскую мечту.</p>
            <div class="block">
                <div>
                    <h4>Оставайтесь в нашем канале</h4>
                    <p>Подписка