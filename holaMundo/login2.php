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
                menu($sitios2,"header");
            ?>
        </nav>
        


    </header>

    <form action="./home/dashboard2.php" method="POST">
        <label for="user">
            <span>Usuario</span>
            <input type="text" name="user">

        </label>

        <label for="pass">
            <span>Contraseña</span>
            <input type="text" name="pass" >

        </label>

        <button id="btn-send" type="submit">Enviar</button>
        <?php
        
        if (!empty($_GET)) {
        if ($_SERVER['REQUEST_METHOD']==='GET') {
            if (isset($_GET["empty"])) {
                $empty= $_GET["empty"];
                echo "<div>$empty</div>";
                    }
                        
            if (isset($_GET["error"])) {
                $error = $_GET["error"];
                echo " <div>$error</div>";
                }            
        }
        
        }
        ?>
    </form>
    <?php
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            session_destroy();
            header("Location:./login2.php");
            exit; 

            }
    ?>

    <?php
        if (!empty($_SESSION)) {
            $user = $_SESSION["user"];
            $pass = $_SESSION["pass"];
            header("Location:./home/dashboard.php");
            exit; 
        }
                
    ?>



     <footer id="footer">
        
        <div>
            <img src="https://www.whiskas.com.mx/cdn-cgi/image/format=auto,q=90/sites/g/files/fnmzdf8961/files/2022-11/eduquer-son-Chaton-comment-bien-eduquer-son-Chaton.jpg" alt="">
        </div>
        <div>
            <?php
                menu($sitios2,"foot");
            ?>
        </div>

    </footer>

</body>
</html>