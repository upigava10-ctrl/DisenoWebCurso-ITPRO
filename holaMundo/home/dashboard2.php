<?php

    $credenciales=[
        "santi"=>"aura",
        "Dante"=>"sebas",
        "Durazno"=>"dante",
        "Rios"=>"Monte",
        "santi.rios@gmail.com"=>"aura"
    ]; 
     $sitios2=[
            "Inicio"=> "../index.php",
            "SobreNosotros"=>"../SobreNosotros.php",
            "Contacto"=>"../Contacto.php",
            "Organigrama"=>"../Organigrama.php"
        ];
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
    
        <?php

        require "../components/header.php";
        ?>
        
        <form action="../login2.php" method="POST">
            <button id="btn-2" type="submit">Cerrar Sesión</button>
        </form>
        

    </header>

        
    <?php
        if (!empty($_SESSION)) {
        $user = $_SESSION["user"];
        echo "<h1>Bienvenido $user</h1>";}
    ?>

    
   <?php
   if ($_SERVER['REQUEST_METHOD']==='POST' ) {
    $user = $_POST["user"];
    $pass = $_POST["pass"]; 
    // $userChecker=false;     

    require "../db/conexionDB.php";

        $query="SELECT * FROM users WHERE email=? AND password=?";
        $stmt=$pdo->prepare($query);
        $stmt->execute([$user,$pass]);
        $result=$stmt->fetch();
            

        // $resultado=$conn-> multi_query($query);
       

        if ($result) {
            echo $result['email']."se ha iniciado sesion";
            
            }
        else{
            $empty="campos vacios";
            header("Location:../login2.php?empty=$empty");
            exit; 
        }


    //     $query="SELECT * FROM users WHERE email='$user' AND password='$pass'";
        // $resultado=$conn-> multi_query($query);
        // $result=$resultado->fetch_assoc();
        
    //     if ($resultado) {
    //         // echo $resultado['email']."se ha iniciado sesion";
            
    //     }else{
    //         header("Location:../login2.php?empty=$empty");
    //         exit; 
    //     }


        // if ($user==$result['email'] && $pass==$result['password']) {
        //     echo $result['email'];
        // }
        
        
        
    // if(empty($user)||empty($pass)){
    //     $empty="Campos Vacios";
    //     header("Location:../login2.php?empty=$empty");
    //     exit;        
    //     }
        
    //     foreach ($credenciales as $user_cred => $pass_cred) {
    //         if ($user_cred===$user) {
    //             if ($pass_cred===$pass) {
    //                 $userChecker=true;
    //                 $_SESSION['user']=$user;
    //                 $_SESSION['pass']=$pass;
    //                 echo "<h1>Bienvenido $user</h1>";
                    

    //                 }
    //                 }
    //                 }
    //                 if (!$userCheck) {
    //                     $error="Credenciales incorrectas";
    //                     header("Location:../login2.php?error=$error");        
    //                     exit;
    //                     }
                        }
                        
   ?> 


    <?php
        require "../components/footer.php"
    ?>


</body>
</html>