<?php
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

       
    


    <h2>
        <?php
        $nombre= "Santiagoooo";
        echo "Hola ".$nombre;
        $nombre= "Auraaa";
        echo "Hola $nombre ackascmnpasc";
        
        ?>
        
    </h2>
    
    <?php
    if (!empty($_GET)) {
        if ($_SERVER['REQUEST_METHOD']==='GET') {
            if (isset($_GET["user"])) {
                $user= $_GET["user"];
                $pass=$_GET["pass"];
                echo "<div>$user</div>";
                echo "<div>$pass</div>";
            }
        }
                
    }
                
    ?>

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