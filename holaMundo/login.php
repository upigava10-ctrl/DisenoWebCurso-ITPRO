<?php
    $sitios2=[
            "Inicio"=> "./index.php",
            "SobreNosotros"=>"./SobreNosotros",
            "Contacto"=>"./Contacto.php",
            "Organigrama"=>"./Organigrama.php"
            ];
        
    function menu($sitios2,$class){
        foreach ($sitios2 as $sitio=>$valor) {
            
            echo "<div class='$class' id='$sitio-id'><a href='$valor'> $sitio </a></div>";
            }
    };

    function ingresar() {
        
        echo "
        <form action='' method='POST'>
        <label for='user'>
            <span>Usuario</span>
            <input type='text' name='user'>

        </label>

        <label for=pass'>
            <span>Contraseña</span>
            <input type='text' name='pass' >

        </label>

        <button id='btn-send' type='submit'>Enviar</button>
    </form>
        ";
    };
    
 ?>
<?php
    $credenciales=[
        "user"=>"Santi",
        "pass"=>"aura",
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
    
    </nav>
            <?php
                menu($sitios2,"header");
            ?>
    </nav>

    </header>


    <?php
        ingresar();
    if (!empty($_POST)) {
        $user = $_POST["user"];
        $pass = $_POST["pass"];        
        if ($user===$credenciales["user"]&&$pass===$credenciales["pass"]) {
            echo "Bienvenido $user con contraseña $pass";
        }else {
            echo "Credenciales incorrectas";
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