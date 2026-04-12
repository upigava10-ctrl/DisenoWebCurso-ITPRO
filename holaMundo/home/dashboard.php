<?php
    session_start();

    $credenciales=[
        "user"=>"Santi",
        "pass"=>"aura",
    ];     
     $sitios2=[
            "Inicio"=> "../index.php",
            "SobreNosotros"=>"../SobreNosotros.php",
            "Contacto"=>"../Contacto.php",
            "Organigrama"=>"../Organigrama.php"
        ];
        
    function menu($sitios2,$class){
        foreach ($sitios2 as $sitio=>$valor) {
            echo "<div class='$class' id='$sitio-id'><a id='menu' href='$valor'>$sitio</a></div>";
            }
    };

    function cerrarSesion() {
            
    }
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <header>
    
        </nav>
            <?php
                menu($sitios2,"header");
            ?>
        </nav>
        <form action="../login2.php" method="POST">
            <button id="btn-2" type="submit">Cerrar Sesión</button>
        </form>
        

    </header>

     <?php
        if (!empty($_SESSION)) {
            $user = $_SESSION["user"];
            echo "<h1>Bienvenido $user</h1>";
        }
  
                
    ?>

    
   <?php
   if ($_SERVER['REQUEST_METHOD']==='POST' ) {
    $user = $_POST["user"];
    $pass = $_POST["pass"]; 

    if(empty($user)||empty($pass)){
        $empty="Campos Vacios";
        header("Location:../login2.php?empty=$empty");
        exit;        
    }
    if ($user===$credenciales["user"]&&$pass===$credenciales["pass"]) {
        $_SESSION['user']=$user;
        $_SESSION['pass']=$pass;
        echo "<h1>Bienvenido $user</h1>";

    }else{
        $error="Credenciales incorrectas";
        header("Location:../login2.php?error=$error");        
        exit;
    }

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