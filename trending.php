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
                </ul>
            </nav>
        </header>

        

         <div class="container trending">
            <h3>Currently Trending Games</h3>
           

            <div class="games">
                <?php
                // DB
                require_once "lib/db.php";
                        
                // SQL
                $sql = 'SELECT * FROM trending ORDER BY id DESC';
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
