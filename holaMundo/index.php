<?php
$sitios2=[
            "Inicio"=> "./index.php",
            "SobreNosotros"=>"./SobreNosotros.php",
            "Contacto"=>"./Contacto.php",
            "Organigrama"=>"./Organigrama.php"
            ];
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
    
        <?php
        require "./components/header.php"
        ?>
        
    <button id="btn"><a id="btn-ref" href="./login2.php">Iniciar Sesion</a></button>
    <button id="btn"><a id="btn-ref" href="./registro.php">Registro</a></button>
    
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
    
        <?php
        require "./components/footer.php"
        ?>

    


</body>
</html>