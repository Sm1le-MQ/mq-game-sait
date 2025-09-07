<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Кабинет пользователья</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
    <header class="container">
        <span class="logo">Mosquito</span>
        <nav>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/about.php">About us</a></li>
                <li><a href="/portfolia.php">Portfolio</a></li>

                <?php
                    if(isset($_COOKIE['login']))
                        echo '<li class="active"><a href="/user.php">Кабинет пользователя</a></li>';
                    else
                        echo '<li><a href="/reg.php">Register</a></li>
                        <li><a href="/auth.php">Авторизация</a></li>b';
                ?>    
                
                <li class="btn"><a href="/contacts.php">Contacts</a></li>
            </ul>
        </nav>
    </header>

   

    <div class="feedback">
        <div class="container">
            <h2>Кабинет пользователья</h2>
            <p>Привет: <b><?= $_COOKIE['login']; ?></b>.</p>

           
                 
        </div>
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
        <p>Copyright ® 2024 Mosquito All rights Rcerved</p>
    </footer>
</body>
</html>
