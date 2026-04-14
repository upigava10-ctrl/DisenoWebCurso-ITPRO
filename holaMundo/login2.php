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

        <?php // IMPRIMIR MENSAJES GET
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
    <?php //CERRAR SESIÓN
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
            header("Location:./home/dashboard2.php");
            exit; 
        }
                
    ?>



     <?php
        require "./components/footer.php"
    ?>

</body>
</html>