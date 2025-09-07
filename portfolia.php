<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Логистические Услуги</title>
    <link rel="stylesheet" href="/css/main.css">
    <style>
        .projects {
            display: flex;
            flex-direction: column;
            gap: 40px;
            max-width: 1200px;
            margin: auto;
        }
        .project {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .project:nth-child(even) {
            flex-direction: row-reverse;
        }
        .project img {
            width: 50%;
            border-radius: 10px;
        }
        .project .info {
            width: 50%;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            align-items: center;
            background-color: #111;
            color: white;
            padding: 50px 0;
            text-align: center;
}

        .stat-item {
            font-size: 24px;
            font-weight: bold;
        }


        .stat-item span {
            display: block;
            font-size: 40px;
            color: #ff9900;
        }

        .stat-item img {
            width: 60px; /* Размер иконки */
            height: 60px;
            margin-bottom: 10px;
        }

        .stat-item h2 {
            font-size: 40px;
            color: #ff9900;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <header class="container">
            <div class="logo">Mosquito</div>
            <nav>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/about.php">About us</a></li>
                    <li class="active"><a href="/portfolio.php">Portfolio</a></li>
                    <li><a href="/reg.php">Register</a></li>
                    <li><a href="/auth.php">Login</a></li>
                    <li class="btn"><a href="/contacts.php">Contacts</a></li>
                </ul>
            </nav>
        </header>

       

        <section class="stats container">
            <div class="stat-item">
                <img src="/img/user.png" alt="Clients">
                <h2>90+</h2>
                <p>Clients</p>
            </div>
            <div class="stat-item">
                <img src="/img/location.png" alt="Projects">
                <h2>30+</h2>
                <p>Countries</p>
            </div>
            <div class="stat-item">
                <img src="/img/Server.png" alt="Experience">
                <h2>50+</h2>
                <p>Projects</p>
            </div>
        </section>


        <section class="projects container">
            <div class="project">
                <img src="/img/Hero Video.png" alt="Project 1">
                <div class="info">
                    <h3>Улучшение портфолья</h3>
                    <p>Теперь доступно ваши игровые достижения! Посмотрите каких высот вы достигли.</p>
                </div>
            </div>
            <div class="project">
                <img src="/img/portfolio2.png" alt="Project 2">
                <div class="info">
                    <h3>Современный аватарка</h3>
                    <p>Мы создали для вас новые аватаркы. Выберите свою аватарку!</p>
                </div>
            </div>
            <div class="project">
                <img src="/img/portfolio3.png" alt="Project 3">
                <div class="info">
                    <h3>Бесплатные игры</h3>
                    <p>В нашем магазинеесть для вас бесплатные игры. Скачайте и играйте быстрее!</p>
                </div>
            </div>
            <div class="project">
                <img src="/img/portfolio4.png" alt="Project 4">
                <div class="info">
                    <h3>Современный гемплей </h3>
                    <p>Заходите в игру и наслаждайтесь современным гемплеем!</p>
                </div>
            </div>
        </section>


        <section class="email container">
            <div class="block">
                <div>
                    <h4>Оставайтесь в нашем сайте</h4>
                    <p>Подпишитесь на получение новостей и обновлений.</p>
                </div>
                <div>
                    <input type="email" placeholder="Enter your email">
                    <button>Подписка</button>
                </div>
            </div>
        </section>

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
            <p>Copyright ® 2024 Mosquito All rights Rcerved</p>
        </footer>
    </div>

    
</body>
</html>
