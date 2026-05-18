<?php

     $file = fopen('an.txt','r');
     while(!feof($file)){
        echo fgets($file) . "<br>";
     }
     fclose($file);

?>