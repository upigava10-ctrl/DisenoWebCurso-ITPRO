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
    <title>Registro</title>
    <link rel="stylesheet" href="./styles/styles.css">

</head>
<body>
    <header>
    
        <?php

        require "./components/header.php";
        ?>
    
        </header>

        <?php
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            require ("./db/conexionDB.php");
            $nombre=$_POST['nombre'];
            $apellido=$_POST['apellido'];
            $email=$_POST['email'];
            $password=$_POST['password'];

            // foreach ($_POST as $key => $value) {
            //     echo $key;
            //     echo $value;
                
            // }

            if(!empty($nombre)&&!empty($apellido)&&!empty($email)&&!empty($password)){
                $sql="INSERT INTO users(nombre , apellido , email  , password ) VALUES(:nombre,:apellido,:email, :password)";
                $stmt=$pdo->prepare($sql);
                if ($stmt->execute([':nombre'=>$nombre, ':email'=>$email, ':password'=>$password, ':apellido'=>$apellido])) {
                    echo "Registrado";
                }else {
                    echo "NO registrado";
                };
            }else {
                echo "Campos Vacios";             
                
            }

        }
        ?>
        
    <form action="" method="POST">
        <input type="text" name="nombre" placeholder="Nombre de usuario">
        <input type="text" name="apellido" placeholder="Apellido usuario">
        <input type="text" name="email" placeholder="Correo electronico">
        <input type="text" name="password" placeholder="Contraseña">

        <button type="submit">Registrar</button>
    </form>

    <?php
        require "./components/footer.php"
    ?>
</body>
</html>