<?php
$total = 0;            

for ($i = 1; $i <= 5; $i++) {  

    if ($i % 2 == 0) {         
        $total += $i;          
    } else {                   
        $total += ($i * 2);    
    }

    if ($total > 10) {         
        echo $total . " ";     
    }
    

}                              
?>