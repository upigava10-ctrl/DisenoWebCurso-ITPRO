<?php
// $conn=new mysqli("localhost","root","","it-pro");

// $query="SELECT * FROM users";

// $result=$conn-> query($query);


// while ($row=$result->fetch_assoc()) {
//     echo $row['email']."<br>";
    
// }
?>
<?php
try {
    $pdo=new PDO("mysql: host=localhost; dbname=it-pro",
     "root","");
    echo "<p>conexion exitosa</p>";
} catch (PDOException $error) {
    echo "$error->getMessage()";
}
?>
