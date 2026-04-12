<?php
    session_start();
    $sitios2=[
            "Inicio"=> "./index.php",
            "SobreNosotros"=>"./SobreNosotros.php",
            "Contacto"=>"./Contacto.php",
            "Organigrama"=>"./Organigrama.php"
            ];
        
    function menu($sitios2,$class){
        foreach ($sitios2 as $sitio=>$valor) {
            
            echo "<div class='$class' id='$sitio-id'><a id='menu' href='$valor'> $sitio </a></div>";
            }
    };
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./styles/styles.css">
</head>

<body>
    <header>
    
    </nav>
            <?php
                menu($sitios2,'header');
            ?>
    </nav>
    
    <button id="btn"><a id="btn-ref" href="./login2.php">Iniciar Sesion</a></button>
    
    </header>
        <?php
            if (!empty($_SESSION)) {
    
                if (isset($_SESSION)) {
                    $user=$_SESSION['user'];
                    $pass=$_SESSION['pass'];
                    echo "<div>Sesión de $user</div>";
                }
            }
                    
        ?>

    <h2>
        <?php
        $nombre= "Santiagoooo";
        echo "<h1>Hola ".$nombre."</h1>";
        $nombre= "Auraaa";
        echo "<h1>Hola $nombre</h1>";
        
        ?>
        
    </h2>
    

    <footer id="footer">
        
        <div>
            <img src="https://www.whiskas.com.mx/cdn-cgi/image/format=auto,q=90/sites/g/files/fnmzdf8961/files/2022-11/eduquer-son-Chaton-comment-bien-eduquer-son-Chaton.jpg" alt="">
        </div>
        <div>
            <?php
                menu($sitios2,'foot');
            ?>
        </div>

    </footer>


</body>
</html>