<?php
    session_start();
        
    function menu($sitios2,$class){
        foreach ($sitios2 as $sitio=>$valor) {
            
            echo "<div class='$class' id='$sitio-id'><a id='menu' href='$valor'> $sitio </a></div>";
            }
    };
 ?>

 </nav>
            <?php
                menu($sitios2,'header');
            ?>
</nav>